
import csv
import numpy as np
import tensorflow as tf

from pathlib import Path
from sklearn.metrics import (
    accuracy_score,
    f1_score,
    classification_report,
)

ROOT = Path(__file__).resolve().parent.parent
CSV_PATH = ROOT / "datasets" / "fer2013.csv"
CHECKPOINT_DIR = ROOT / "training" / "experiments" / "exp02"

CLASS_NAMES = [
    "angry", "disgust", "fear", "happy",
    "sad", "surprise", "neutral"
]

CHECKPOINTS = [
    "mobilenetv2_head_best.keras",
    "mobilenetv2_finetune_best.keras",
]

# Load PublicTest.
images = []
labels = []

with open(CSV_PATH, newline="", encoding="utf-8") as file:
    reader = csv.DictReader(file)

    for row in reader:
        if row["Usage"] != "PublicTest":
            continue

        pixels = np.fromstring(
            row["pixels"],
            sep=" ",
            dtype=np.uint8,
        )

        images.append(pixels.reshape(48, 48, 1))
        labels.append(int(row["emotion"]))

images = np.asarray(images, dtype=np.uint8)
labels = np.asarray(labels, dtype=np.int32)

print(f"PublicTest: {len(images)}")

# Grayscale -> RGB.
images = tf.convert_to_tensor(images)
images = tf.image.grayscale_to_rgb(images)
images = tf.cast(images, tf.float32)

# Preprocessing sesuai Exp02.
images = tf.keras.applications.mobilenet_v2.preprocess_input(
    images
)

for filename in CHECKPOINTS:
    path = CHECKPOINT_DIR / filename

    print("\n" + "=" * 60)
    print("MODEL:", filename)

    if not path.exists():
        print("Checkpoint tidak ditemukan:", path)
        continue

    model = tf.keras.models.load_model(
        path,
        compile=False,
    )

    probabilities = model.predict(
        images,
        batch_size=16,
        verbose=1,
    )

    predictions = np.argmax(probabilities, axis=1)

    accuracy = accuracy_score(labels, predictions)

    macro_f1 = f1_score(
        labels,
        predictions,
        average="macro",
    )

    print(f"\nAccuracy : {accuracy * 100:.2f}%")
    print(f"Macro F1 : {macro_f1 * 100:.2f}%")

    print("\nClassification Report:")

    print(
        classification_report(
            labels,
            predictions,
            labels=list(range(7)),
            target_names=CLASS_NAMES,
            zero_division=0,
        )
    )

    del model, probabilities, predictions
