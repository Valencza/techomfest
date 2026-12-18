import os
import json

# Batasi penggunaan CPU agar laptop tetap responsif.
os.environ["TF_CPP_MIN_LOG_LEVEL"] = "2"

import csv
import numpy as np
import tensorflow as tf

from pathlib import Path
from sklearn.model_selection import train_test_split
from sklearn.utils.class_weight import compute_class_weight
from sklearn.metrics import (
    classification_report,
    confusion_matrix,
    accuracy_score,
    f1_score,
)

# ============================================================
# 1. CONFIGURATION
# ============================================================

ROOT_DIR = Path(__file__).resolve().parent.parent

CSV_PATH = ROOT_DIR / "datasets" / "fer2013.csv"
OUTPUT_DIR = ROOT_DIR / "training" / "experiments" / "exp03"

OUTPUT_DIR.mkdir(parents=True, exist_ok=True)

BATCH_SIZE = 16
FINE_TUNE_EPOCHS = 10

INITIAL_MODEL = (
    ROOT_DIR
    / "training"
    / "experiments"
    / "exp02"
    / "mobilenetv2_fer2013_best.keras"
)

IMAGE_SIZE = 48
NUM_CLASSES = 7
SEED = 42

# Urutan mengikuti label numerik asli FER2013.
CLASS_NAMES = [
    "angry",
    "disgust",
    "fear",
    "happy",
    "sad",
    "surprise",
    "neutral",
]

USAGE_NAMES = [
    "Training",
    "PublicTest",
    "PrivateTest",
]

tf.keras.utils.set_random_seed(SEED)

# Batasi thread CPU.
tf.config.threading.set_intra_op_parallelism_threads(4)
tf.config.threading.set_inter_op_parallelism_threads(2)


# ============================================================
# 2. LOAD FER2013 DATASET
# ============================================================

def load_dataset():
    print("\n[1/7] Membaca dataset FER2013...")

    images = {name: [] for name in USAGE_NAMES}
    labels = {name: [] for name in USAGE_NAMES}

    with open(CSV_PATH, "r", encoding="utf-8", newline="") as file:
        reader = csv.DictReader(file)

        expected_columns = {"emotion", "pixels", "Usage"}

        if not expected_columns.issubset(reader.fieldnames or []):
            raise ValueError(
                f"Kolom CSV tidak sesuai: {reader.fieldnames}"
            )

        for index, row in enumerate(reader, start=1):
            label = int(row["emotion"])
            usage = row["Usage"]

            if usage not in images:
                raise ValueError(f"Usage tidak dikenal: {usage}")

            if not 0 <= label < NUM_CLASSES:
                raise ValueError(f"Label tidak valid: {label}")

            pixels = np.fromstring(row["pixels"], sep=" ", dtype=np.uint8)

            if pixels.size != IMAGE_SIZE * IMAGE_SIZE:
                raise ValueError(
                    f"Jumlah pixel tidak valid pada baris {index}: "
                    f"{pixels.size}"
                )

            image = pixels.reshape(IMAGE_SIZE, IMAGE_SIZE, 1)

            images[usage].append(image)
            labels[usage].append(label)

            if index % 5000 == 0:
                print(f"  Terbaca: {index:,} baris")

    result = {}

    for usage in USAGE_NAMES:
        result[usage] = (
            np.asarray(images[usage], dtype=np.uint8),
            np.asarray(labels[usage], dtype=np.int32),
        )

        print(
            f"  {usage}: {len(result[usage][0]):,} gambar"
        )

    return result


# ============================================================
# 3. CREATE TF.DATA PIPELINE
# ============================================================

def prepare_dataset(images, labels, training=False):
    dataset = tf.data.Dataset.from_tensor_slices(
        (images, labels)
    )

    if training:
        dataset = dataset.shuffle(
            buffer_size=min(len(images), 10000),
            seed=SEED,
            reshuffle_each_iteration=True,
        )

    def preprocess(image, label):
        image = tf.image.grayscale_to_rgb(image)

        image = tf.cast(image, tf.float32)

        image = tf.keras.applications.mobilenet_v2.preprocess_input(
            image
        )

        return image, label

    dataset = dataset.map(
        preprocess,
        num_parallel_calls=2,
    )

    dataset = dataset.batch(BATCH_SIZE)

    dataset = dataset.prefetch(1)

    return dataset


# ============================================================
# 4. BUILD MOBILENETV2
# ============================================================

def build_model():
    print("\n[2/7] Membuat arsitektur MobileNetV2...")

    inputs = tf.keras.Input(
        shape=(IMAGE_SIZE, IMAGE_SIZE, 3),
        name="image",
    )

    augmentation = tf.keras.Sequential(
        [
            tf.keras.layers.RandomFlip("horizontal"),
            tf.keras.layers.RandomRotation(0.05),
        ],
        name="augmentation",
    )

    augmented = augmentation(inputs)

    base_model = tf.keras.applications.MobileNetV2(
        input_shape=(IMAGE_SIZE, IMAGE_SIZE, 3),
        include_top=False,
        weights="imagenet",
        name="mobilenetv2_backbone",
    )

    base_model.trainable = False

    features = base_model(
        augmented,
        training=False,
    )

    features = tf.keras.layers.GlobalAveragePooling2D()(features)

    features = tf.keras.layers.Dropout(0.3)(features)

    outputs = tf.keras.layers.Dense(
        NUM_CLASSES,
        activation="softmax",
        name="predictions",
    )(features)

    model = tf.keras.Model(
        inputs=inputs,
        outputs=outputs,
        name="FER2013_MobileNetV2",
    )

    return model, base_model


# ============================================================
# 5. CALLBACKS
# ============================================================

def create_callbacks(checkpoint_path):
    return [
        tf.keras.callbacks.ModelCheckpoint(
            filepath=str(checkpoint_path),
            monitor="val_loss",
            save_best_only=True,
            verbose=1,
        ),

        tf.keras.callbacks.EarlyStopping(
            monitor="val_loss",
            patience=4,
            restore_best_weights=True,
            verbose=1,
        ),

        tf.keras.callbacks.ReduceLROnPlateau(
            monitor="val_loss",
            factor=0.2,
            patience=2,
            min_lr=1e-7,
            verbose=1,
        ),
    ]


# ============================================================
# 6. TRAINING
# ============================================================


def train():
    # --------------------------------------------------------
    # 1. LOAD DATASET DAN STRATIFIED SPLIT
    # --------------------------------------------------------

    data = load_dataset()

    x_all, y_all = data["Training"]

    x_train, x_val, y_train, y_val = train_test_split(
        x_all,
        y_all,
        test_size=0.10,
        random_state=SEED,
        stratify=y_all,
    )

    x_public, y_public = data["PublicTest"]

    train_ds = prepare_dataset(
        x_train,
        y_train,
        training=True,
    )

    val_ds = prepare_dataset(
        x_val,
        y_val,
    )

    public_ds = prepare_dataset(
        x_public,
        y_public,
    )

    print("\nDistribusi dataset eksperimen 03:")
    print(f"Training internal  : {len(x_train):,}")
    print(f"Validation internal: {len(x_val):,}")
    print(f"PublicTest         : {len(x_public):,}")

    # --------------------------------------------------------
    # 2. CLASS WEIGHTS
    # --------------------------------------------------------

    classes = np.unique(y_train)

    class_weights = compute_class_weight(
        class_weight="balanced",
        classes=classes,
        y=y_train,
    )

    class_weight_dict = {
        int(class_id): float(weight)
        for class_id, weight in zip(classes, class_weights)
    }

    print("\nDistribusi bobot kelas:")

    for index, name in enumerate(CLASS_NAMES):
        print(f"  {name}: {class_weight_dict[index]:.4f}")

    # --------------------------------------------------------
    # 3. LOAD CHECKPOINT EXP 02
    # --------------------------------------------------------

    if not INITIAL_MODEL.exists():
        raise FileNotFoundError(
            f"Checkpoint Exp 02 tidak ditemukan: {INITIAL_MODEL}"
        )

    print("\n[2/7] Memuat checkpoint Exp 02...")

    model = tf.keras.models.load_model(INITIAL_MODEL)

    print("Checkpoint:", INITIAL_MODEL)

    # Evaluasi model sebelum fine-tuning lanjutan.
    initial_loss, initial_accuracy = model.evaluate(
        val_ds,
        verbose=1,
    )

    print("\n=== INITIAL MODEL ===")
    print(f"Validation loss     : {initial_loss:.5f}")
    print(f"Validation accuracy : {initial_accuracy:.5f}")

    # Simpan salinan model awal untuk menjaga kandidat terbaik.
    initial_path = OUTPUT_DIR / "mobilenetv2_initial_exp02.keras"

    model.save(initial_path)

    # --------------------------------------------------------
    # 4. EXTENDED FINE-TUNING
    # --------------------------------------------------------

    print("\n[3/7] Extended fine-tuning...")

    base_model = model.get_layer("mobilenetv2_backbone")

    base_model.trainable = True

    # Hanya 30 layer terakhir yang dapat dilatih.
    for layer in base_model.layers[:-30]:
        layer.trainable = False

    # BatchNormalization tetap frozen.
    for layer in base_model.layers:
        if isinstance(
            layer,
            tf.keras.layers.BatchNormalization,
        ):
            layer.trainable = False

    # Compile ulang setelah mengubah trainable layers.
    model.compile(
        optimizer=tf.keras.optimizers.Adam(
            learning_rate=5e-6
        ),
        loss="sparse_categorical_crossentropy",
        metrics=["accuracy"],
    )

    fine_path = OUTPUT_DIR / "mobilenetv2_extended_finetune_best.keras"

    history_fine = model.fit(
        train_ds,
        validation_data=val_ds,
        epochs=FINE_TUNE_EPOCHS,
        class_weight=class_weight_dict,
        callbacks=create_callbacks(fine_path),
    )

    # Simpan riwayat training.
    with open(
        OUTPUT_DIR / "history_extended_finetune.json",
        "w",
        encoding="utf-8",
    ) as file:
        json.dump(history_fine.history, file, indent=2)

    # --------------------------------------------------------
    # 5. COMPARE INITIAL VS FINE-TUNED MODEL
    # --------------------------------------------------------

    print("\n[4/7] Membandingkan model...")

    initial_model = tf.keras.models.load_model(initial_path)

    fine_model = tf.keras.models.load_model(fine_path)

    initial_loss = initial_model.evaluate(
        val_ds,
        verbose=0,
    )[0]

    fine_loss = fine_model.evaluate(
        val_ds,
        verbose=0,
    )[0]

    print(f"\nInitial validation loss : {initial_loss:.5f}")
    print(f"Fine-tuned validation loss: {fine_loss:.5f}")

    if fine_loss < initial_loss:
        best_model = fine_model
        selected_model = "Extended fine-tuned MobileNetV2"
    else:
        best_model = initial_model
        selected_model = "Original Exp 02 checkpoint"

    print("\nModel terpilih:", selected_model)

    final_path = OUTPUT_DIR / "mobilenetv2_fer2013_best.keras"

    best_model.save(final_path)

    # --------------------------------------------------------
    # 6. EVALUATION: PUBLICTEST
    # --------------------------------------------------------

    print("\n[5/7] Evaluasi pada PublicTest...")

    probabilities = best_model.predict(
        public_ds,
        verbose=1,
    )

    predictions = np.argmax(
        probabilities,
        axis=1,
    )

    accuracy = accuracy_score(
        y_public,
        predictions,
    )

    macro_f1 = f1_score(
        y_public,
        predictions,
        average="macro",
    )

    report = classification_report(
        y_public,
        predictions,
        labels=list(range(NUM_CLASSES)),
        target_names=CLASS_NAMES,
        zero_division=0,
    )

    matrix = confusion_matrix(
        y_public,
        predictions,
        labels=list(range(NUM_CLASSES)),
    )

    print("\n=== PUBLIC TEST RESULTS ===")
    print("Selected model:", selected_model)
    print(f"Accuracy : {accuracy:.4f}")
    print(f"Macro F1 : {macro_f1:.4f}")

    print("\nClassification Report:")
    print(report)

    print("Confusion Matrix:")
    print(matrix)

    # --------------------------------------------------------
    # 7. SAVE EVALUATION REPORT
    # --------------------------------------------------------

    report_path = OUTPUT_DIR / "evaluation_public.txt"

    with open(
        report_path,
        "w",
        encoding="utf-8",
    ) as file:
        file.write("MobileNetV2 FER2013 - Experiment 03\n")
        file.write("Evaluation: PublicTest\n")
        file.write(f"Selected model: {selected_model}\n")
        file.write(f"Initial validation loss: {initial_loss:.6f}\n")
        file.write(f"Fine-tuned validation loss: {fine_loss:.6f}\n")
        file.write(f"Accuracy: {accuracy:.6f}\n")
        file.write(f"Macro F1: {macro_f1:.6f}\n\n")

        file.write(report)
        file.write("\nConfusion Matrix:\n")
        file.write(str(matrix))

    print("\n[7/7] Eksperimen 03 selesai.")
    print("Model:", final_path)
    print("Report:", report_path)


if __name__ == "__main__":
    train()
