import tensorflow as tf
import numpy as np
from pathlib import Path

# ==========================================
# PATH
# ==========================================

SOURCE = Path(
    "training/experiments/exp08/mobilenetv2_fer2013_best.keras"
)

OUTPUT = Path(
    "training/exports/exp08/mobilenetv2_exp08_inference.h5"
)

# ==========================================
# LOAD ORIGINAL MODEL
# ==========================================

print("Loading Exp08 model...")

original_model = tf.keras.models.load_model(
    SOURCE,
    compile=False
)

# ==========================================
# REMOVE TRAINING AUGMENTATION
# ==========================================

augmentation_layer = original_model.get_layer("augmentation")

inference_model = tf.keras.Model(
    inputs=augmentation_layer.output,
    outputs=original_model.output,
    name="MobileNetV2_Exp08_Inference"
)

# ==========================================
# VERIFY MODEL
# ==========================================

print("\n=== INFERENCE MODEL ===")
inference_model.summary()

# ==========================================
# COMPARE PREDICTIONS
# ==========================================

dummy_input = np.random.default_rng(42).uniform(
    0, 255, size=(4, 48, 48, 3)
).astype("float32")

original_predictions = original_model(
    dummy_input,
    training=False
).numpy()

inference_predictions = inference_model(
    dummy_input,
    training=False
).numpy()

max_difference = np.max(
    np.abs(original_predictions - inference_predictions)
)

print("\n=== PREDICTION COMPARISON ===")
print("Maximum difference:", max_difference)

if not np.allclose(
    original_predictions,
    inference_predictions,
    atol=1e-6
):
    raise ValueError(
        "Prediksi model inference tidak sama dengan model asli!"
    )

print("Prediction equivalence: PASSED")

# ==========================================
# SAVE INFERENCE MODEL
# ==========================================

OUTPUT.parent.mkdir(parents=True, exist_ok=True)

inference_model.save(OUTPUT)

print("Inference model saved:", OUTPUT)
print("Input:", inference_model.input_shape)
print("Output:", inference_model.output_shape)
print("Parameters:", inference_model.count_params())

# ==========================================
# EXPORT SAVEDMODEL
# ==========================================

SAVED_MODEL_OUTPUT = Path(
    "training/exports/exp08/saved_model"
)

inference_model.export(SAVED_MODEL_OUTPUT)

print("\nSavedModel exported:", SAVED_MODEL_OUTPUT)
