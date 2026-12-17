export default class FaceExpressionDetector {
    constructor(options = {}) {
        this.detectorOptions = new faceapi.TinyFaceDetectorOptions({
            inputSize: options.inputSize ?? 320,
            scoreThreshold: options.scoreThreshold ?? 0.5,
        });

        this.minConfidenceToAccept =
            options.minConfidenceToAccept ?? 0.3;

        this.modelPath =
            options.modelPath ?? "/models/vgg/model.json";

        this.labels = options.labels ?? [
            "angry",
            "disgust",
            "fear",
            "happy",
            "neutral",
            "sad",
            "surprise",
        ];

        this._model = null;
    }

    async loadModel() {
        if (this._model) return;

        const tfjs = window.tf;

        if (typeof tfjs?.loadLayersModel !== "function") {
            throw new Error(
                "TensorFlow.js Layers belum tersedia pada face-api.js."
            );
        }

        try {
            console.log("[VGG19] Loading:", this.modelPath);

            // Gunakan backend CPU untuk TensorFlow.js VGG19.

            this._model = await tfjs.loadLayersModel(
                this.modelPath
            );

            console.log("[VGG19] Successfully loaded");
            console.log(
                "[VGG19] Input:",
                this._model.inputs[0].shape
            );
            console.log(
                "[VGG19] Output:",
                this._model.outputs[0].shape
            );

        } catch (error) {
            console.error("[VGG19] Loading failed:", error);
            throw error;
        }
    }

    async detect(videoElement) {
        if (!this._model) {
            throw new Error("Model ekspresi belum dimuat.");
        }

        if (
            !videoElement ||
            videoElement.videoWidth === 0 ||
            videoElement.videoHeight === 0
        ) {
            return null;
        }

        const startTime = performance.now();

        // Landmark tidak digunakan dalam crop atau klasifikasi.
        const result = await faceapi.detectSingleFace(
            videoElement,
            this.detectorOptions
        );

        if (!result) {
            console.log("[Detection] No face detected");
            return null;
        }

        const canvas = this._cropFace(
            videoElement,
            result.box
        );

        const expressions = await this._classify(canvas);

        const {
            name: dominant,
            confidence,
        } = this.getDominantExpression(expressions);

        console.table(
            Object.entries(expressions).map(([label, value]) => ({
                expression: label,
                confidence: (value * 100).toFixed(2) + "%",
            }))
        );

        console.log("[Detection] Dominant:", dominant, confidence);

        console.log(
            "[Detection] Total duration:",
            (performance.now() - startTime).toFixed(2),
            "ms"
        );

        if (confidence < this.minConfidenceToAccept) {
            return {
                expressions,
                dominant: null,
                confidence,
                rejected: true,
                reason: "low-confidence",
                box: result.box,
            };
        }

        return {
            expressions,
            dominant,
            confidence,
            rejected: false,
            box: result.box,
            faceCanvas: canvas,
        };
    }

    _cropFace(videoElement, box) {
        const canvas = document.createElement("canvas");

        canvas.width = 48;
        canvas.height = 48;

        const ctx = canvas.getContext("2d");

        const videoWidth = videoElement.videoWidth;
        const videoHeight = videoElement.videoHeight;

        const x = Math.max(0, box.x);
        const y = Math.max(0, box.y);

        const width = Math.min(
            videoWidth - x,
            box.width
        );

        const height = Math.min(
            videoHeight - y,
            box.height
        );

        if (width <= 0 || height <= 0) {
            return canvas;
        }

        ctx.drawImage(
            videoElement,
            x,
            y,
            width,
            height,
            0,
            0,
            48,
            48
        );

        return canvas;
    }

    async _classify(canvas) {
        const tfjs = window.tf;

        if (!tfjs) {
            throw new Error("TensorFlow.js belum tersedia.");
        }

        let tensor = null;
        let predTensor = null;

        try {
            tensor = tfjs.tidy(() => {
                const rgb = tfjs.browser
                    .fromPixels(canvas)
                    .toFloat();

                const bgr = rgb.reverse(-1);
                const normalized = bgr.div(255.0);

                return normalized.expandDims(0);
            });

            predTensor = this._model.predict(tensor);

            const predictions = await predTensor.data();

            const result = {};

            this.labels.forEach((label, index) => {
                result[label] = predictions[index] ?? 0;
            });

            return result;

        } finally {
            tensor?.dispose();
            predTensor?.dispose();
        }
    }

    getDominantExpression(expressions) {
        const entries = Object.entries(expressions);

        if (!entries.length) {
            return {
                name: null,
                confidence: 0,
            };
        }

        entries.sort((a, b) => b[1] - a[1]);

        return {
            name: entries[0][0],
            confidence: entries[0][1],
        };
    }
}
