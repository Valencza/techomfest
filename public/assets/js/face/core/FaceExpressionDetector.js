export default class FaceExpressionDetector {
    constructor(options = {}) {
        this.detectorOptions = new faceapi.TinyFaceDetectorOptions({
            inputSize: options.inputSize ?? 320,
            scoreThreshold: options.scoreThreshold ?? 0.5,
        });

        this.minConfidenceToAccept = options.minConfidenceToAccept ?? 0.3;

        this.modelPath = options.modelPath ?? "/models/vgg/model.json";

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

        try {
            this._model = await tf.loadLayersModel(this.modelPath);
            console.log(
                "[FaceExpressionDetector] VGG model loaded:",
                this.modelPath,
            );
        } catch (e) {
            console.error("[FaceExpressionDetector] loadModel error:", e);
            throw new Error(
                "Model ekspresi gagal dimuat. Cek path model.json dan file .bin.",
            );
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

        const result = await faceapi
            .detectSingleFace(videoElement, this.detectorOptions)
            .withFaceLandmarks();

        if (!result) return null;

        const canvas = this._cropFace(videoElement, result.detection.box);
        const expressions = await this._classify(canvas);

        const { name: dominant, confidence } =
            this.getDominantExpression(expressions);

        console.log("[FaceExpressionDetector] dominant:", dominant, confidence);

        if (confidence < this.minConfidenceToAccept) {
            return {
                expressions,
                dominant: null,
                confidence,
                rejected: true,
                reason: "low-confidence",
                box: result.detection.box,
            };
        }

        return {
            expressions,
            dominant,
            confidence,
            rejected: false,
            box: result.detection.box,
            // edit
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
        const width = Math.min(videoWidth - x, box.width);
        const height = Math.min(videoHeight - y, box.height);

        if (width <= 0 || height <= 0) {
            return canvas;
        }

        ctx.drawImage(videoElement, x, y, width, height, 0, 0, 48, 48);

        return canvas;
    }

    async _classify(canvas) {
        const tensor = tf.tidy(() => {
            const rgb = tf.browser.fromPixels(canvas).toFloat();
            const bgr = rgb.reverse(-1);
            const normalized = bgr.div(255.0);
            return normalized.expandDims(0);
        });

        // disini menggunakan model VGG untuk memprediksi ekspresi wajah
        const predTensor = this._model.predict(tensor);
        const predictions = await predTensor.data();

        tensor.dispose();
        predTensor.dispose();

        const result = {};
        this.labels.forEach((label, i) => {
            result[label] = predictions[i] ?? 0;
        });

        console.log(
            "[FaceExpressionDetector] Raw predictions:",
            Array.from(predictions),
        );
        console.log("[FaceExpressionDetector] Mapped result:", result);

        return result;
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
