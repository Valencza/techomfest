
import csv
import numpy as np
import tensorflow as tf
from pathlib import Path

MODEL_PATH = Path(
    "training/exports/exp06/mobilenetv2_exp06_inference.h5"
)
CSV_PATH = Path("datasets/fer2013.csv")

LABELS = [
    "angry", "disgust", "fear", "happy",
    "sad", "surprise", "neutral"
]

NUM_CLASSES = len(LABELS)

model = tf.keras.models.load_model(
    MODEL_PATH,
    compile=False
)

images = []
true_labels = []

print("Membaca dataset PublicTest...")

with open(CSV_PATH, newline="", encoding="utf-8") as file:
    reader = csv.DictReader(file)

    for row in reader:
        if row["Usage"] != "PublicTest":
            continue

        label = int(row["emotion"])

        pixels = np.fromstring(
            row["pixels"],
            sep=" ",
            dtype=np.uint8
        )

        image = pixels.reshape(48, 48, 1)

        images.append(image)
        true_labels.append(label)

images = np.asarray(images)
images = np.repeat(images, 3, axis=3).astype(np.float32)
true_labels = np.asarray(true_labels)

print(f"Total sampel: {len(images)}")

print("\nMelakukan prediksi...")

predictions = model.predict(
    images,
    batch_size=32,
    verbose=1
)

predicted_labels = np.argmax(predictions, axis=1)

# Confusion Matrix: baris = label sebenarnya,
# kolom = hasil prediksi model.
cm = np.zeros(
    (NUM_CLASSES, NUM_CLASSES),
    dtype=np.int64
)

for actual, predicted in zip(true_labels, predicted_labels):
    cm[actual, predicted] += 1

# Metrik keseluruhan
accuracy = np.trace(cm) / np.sum(cm)

print("\n========== CONFUSION MATRIX ==========")
print("Baris = Aktual | Kolom = Prediksi\n")

print(f"{'Aktual':12s}", end="")
for label in LABELS:
    print(f"{label[:8]:>10s}", end="")
print()

for i, label in enumerate(LABELS):
    print(f"{label:12s}", end="")
    for j in range(NUM_CLASSES):
        print(f"{cm[i, j]:10d}", end="")
    print()

print("\n========== METRIK PER KELAS ==========")
print(
    f"{'Kelas':12s}"
    f"{'Precision':>12s}"
    f"{'Recall':>12s}"
    f"{'F1-Score':>12s}"
    f"{'Support':>10s}"
)

f1_scores = []

for i, label in enumerate(LABELS):
    tp = cm[i, i]
    fp = np.sum(cm[:, i]) - tp
    fn = np.sum(cm[i, :]) - tp

    precision = tp / (tp + fp) if tp + fp else 0
    recall = tp / (tp + fn) if tp + fn else 0

    f1 = (
        2 * precision * recall / (precision + recall)
        if precision + recall else 0
    )

    support = np.sum(cm[i, :])
    f1_scores.append(f1)

    print(
        f"{label:12s}"
        f"{precision * 100:11.2f}%"
        f"{recall * 100:11.2f}%"
        f"{f1 * 100:11.2f}%"
        f"{support:10d}"
    )

macro_f1 = np.mean(f1_scores)

print("\n========== HASIL KESELURUHAN ==========")
print(f"Accuracy : {accuracy * 100:.2f}%")
print(f"Macro F1 : {macro_f1 * 100:.2f}%")
print("=======================================")
