
import csv
import numpy as np
import tensorflow as tf

from pathlib import Path
from sklearn.metrics import accuracy_score, f1_score, classification_report

ROOT = Path(__file__).resolve().parent.parent
CSV_PATH = ROOT / "datasets" / "fer2013.csv"

CLASS_NAMES = [
    "angry", "disgust", "fear", "happy",
    "sad", "surprise", "neutral"
]

EXPERIMENTS = {
    "Exp06": ROOT / "training/experiments/exp06/mobilenetv2_fer2013_best.keras",
    "Exp07": ROOT / "training/experiments/exp07/mobilenetv2_fer2013_best.keras",
    "Exp08": ROOT / "training/experiments/exp08/mobilenetv2_fer2013_best.keras",
}

def load_private_test():
    images, labels = [], []

    with open(CSV_PATH, newline="", encoding="utf-8") as file:
        for row in csv.DictReader(file):
            if row["Usage"] != "PrivateTest":
                continue

            pixels = np.fromstring(row["pixels"], sep=" ", dtype=np.uint8)
            images.append(pixels.reshape(48, 48, 1))
            labels.append(int(row["emotion"]))

    images = tf.convert_to_tensor(np.asarray(images))
    images = tf.image.grayscale_to_rgb(images)
    images = tf.cast(images, tf.float32)

    return images, np.asarray(labels, dtype=np.int32)


def main():
    images, labels = load_private_test()
    print(f"PrivateTest: {len(labels)} gambar")

    for name, path in EXPERIMENTS.items():
        print(f"\n{'=' * 50}\n{name}")

        model = tf.keras.models.load_model(path, compile=False)

        # Exp06 memakai Rescaling internal.
        # Exp07 dan Exp08 memakai preprocess_input eksternal.
        if name == "Exp06":
            model_images = images
        else:
            model_images = tf.keras.applications.mobilenet_v2.preprocess_input(images)

        probabilities = model.predict(
            model_images,
            batch_size=16,
            verbose=1,
        )

        predictions = np.argmax(probabilities, axis=1)

        accuracy = accuracy_score(labels, predictions)
        macro_f1 = f1_score(labels, predictions, average="macro")

        print(f"Accuracy : {accuracy * 100:.2f}%")
        print(f"Macro F1 : {macro_f1 * 100:.2f}%")
        print(classification_report(
            labels,
            predictions,
            labels=list(range(7)),
            target_names=CLASS_NAMES,
            zero_division=0,
        ))

        del model, probabilities, predictions

if __name__ == "__main__":
    main()
