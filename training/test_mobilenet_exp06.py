import time
import numpy as np
import csv
import tensorflow as tf

MODEL_PATH = (
    "training/experiments/exp06/"
    "mobilenetv2_fer2013_best.keras"
)

CSV_PATH = "datasets/fer2013.csv"

CLASS_NAMES = [
    "angry",
    "disgust",
    "fear",
    "happy",
    "sad",
    "surprise",
    "neutral",
]

# Load model
model = tf.keras.models.load_model(
    MODEL_PATH,
    compile=False,
)

# Ambil 20 sampel PublicTest
with open(CSV_PATH, "r", encoding="utf-8") as file:
    reader = csv.DictReader(file)

    public_rows = [
        row for row in reader
        if row["Usage"] == "PublicTest"
    ]

rng = np.random.default_rng(42)

selected_indices = rng.choice(
    len(public_rows),
    size=20,
    replace=False,
)

samples = [
    public_rows[i]
    for i in selected_indices
]

images = []

for row in samples:
    pixels = row["pixels"]
    image = np.fromstring(
        pixels,
        dtype=np.float32,
        sep=" ",
    ).reshape(48, 48)

    # Grayscale menjadi RGB
    image = np.stack(
        [image, image, image],
        axis=-1,
    )

    images.append(image)

images = np.asarray(images, dtype=np.float32)

# Warm-up
model.predict(images[:1], verbose=0)

# Benchmark inferensi batch
start = time.perf_counter()

predictions = model.predict(
    images,
    verbose=0,
)

elapsed = time.perf_counter() - start

predicted_classes = np.argmax(
    predictions,
    axis=1,
)

true_classes = np.array(
    [int(row["emotion"]) for row in samples]
)

correct = predicted_classes == true_classes
accuracy = np.mean(correct)

print("\n=== PUBLIC TEST SAMPLE ===")

for i in range(len(images)):
    true_label = CLASS_NAMES[true_classes[i]]
    predicted_label = CLASS_NAMES[predicted_classes[i]]
    confidence = predictions[i][predicted_classes[i]]

    status = "BENAR" if correct[i] else "SALAH"

    print(
        f"{i + 1:02d}. "
        f"Actual: {true_label:10s} | "
        f"Predicted: {predicted_label:10s} | "
        f"Confidence: {confidence:.4f} | "
        f"{status}"
    )

print("\n=== SUMMARY ===")
print("Jumlah sampel:", len(images))
print("Prediksi benar:", np.sum(correct))
print("Prediksi salah:", np.sum(~correct))
print("Accuracy sampel:", f"{accuracy:.2%}")
print("Total inference:", f"{elapsed * 1000:.2f} ms")
print("Rata-rata per gambar:", f"{elapsed / len(images) * 1000:.2f} ms")