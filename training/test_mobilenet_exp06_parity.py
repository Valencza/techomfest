import numpy as np
import tensorflow as tf
from pathlib import Path

MODEL_PATH = Path(
    "training/exports/exp06/mobilenetv2_exp06_inference.h5"
)

model = tf.keras.models.load_model(
    MODEL_PATH,
    compile=False
)

# Input deterministik: 48x48x3, rentang 0-255
input_data = (
    np.arange(48 * 48 * 3, dtype=np.float32) % 256
).reshape(1, 48, 48, 3)

prediction = model.predict(input_data, verbose=0)

print("Input shape:", input_data.shape)
print("Output shape:", prediction.shape)
print("Python prediction:")

for i, value in enumerate(prediction[0]):
    print(f"Class {i}: {value:.10f}")

print("Probability sum:", prediction.sum())
