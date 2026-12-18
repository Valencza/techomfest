import tensorflow as tf
from pathlib import Path

SOURCE = Path(
    "training/exports/exp06/mobilenetv2_exp06_inference.h5"
)

OUTPUT = Path(
    "training/exports/exp06/saved_model"
)

print("Loading inference model...")

model = tf.keras.models.load_model(
    SOURCE,
    compile=False
)

print("Input:", model.input_shape)
print("Output:", model.output_shape)

print("\nExporting SavedModel...")

model.export(OUTPUT)

print("\nSavedModel berhasil diekspor!")
print("Lokasi:", OUTPUT)
