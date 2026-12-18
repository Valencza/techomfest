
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

model = tf.keras.models.load_model(
    MODEL_PATH,
    compile=False
)

images = []

with open(CSV_PATH, newline="", encoding="utf-8") as file:
    reader = csv.DictReader(file)

    for row in reader:
        if row["Usage"] != "PublicTest":
            continue

        if int(row["emotion"]) != 3:
            continue

        pixels = np.fromstring(
            row["pixels"],
            sep=" ",
            dtype=np.uint8
        )

        image = pixels.reshape(48, 48, 1)
        images.append(image)

images = np.asarray(images)
images = np.repeat(images, 3, axis=3).astype(np.float32)

predictions = model.predict(
    images,
    batch_size=32,
    verbose=1
)

predicted_labels = np.argmax(predictions, axis=1)

correct = np.sum(predicted_labels == 3)
total = len(images)

print("\n========== EVALUASI HAPPY ==========")
print(f"Total sampel happy : {total}")
print(f"Prediksi benar     : {correct}")
print(f"Prediksi salah     : {total - correct}")
print(f"Recall happy       : {correct / total * 100:.2f}%")

print("\nDistribusi hasil prediksi:")
for index, label in enumerate(LABELS):
    count = np.sum(predicted_labels == index)
    percentage = count / total * 100

    print(
        f"{label:10s}: {count:4d} "
        f"({percentage:5.2f}%)"
    )

print("\n====================================")
