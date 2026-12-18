const modelCache = new Map();
const MODEL_CACHE_KEY = "indexeddb://vgg19-fer2013-fp16-v1";

export default class FaceExpressionDetector {
    constructor(options = {}) {
        this.detectorOptions = new faceapi.TinyFaceDetectorOptions({
            inputSize: options.inputSize ?? 416,
            scoreThreshold: options.scoreThreshold ?? 0.3,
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

        async warmup() {
            if (!this._model) {
                throw new Error("Model belum dimuat.");
            }

            const tfjs = window.tf;

            const input = tfjs.zeros([1, 48, 48, 3]);

            let prediction = null;

            try {
                prediction = this._model.predict(input);

                await prediction.data();

                console.log("[VGG19] Warm-up completed.");
            } finally {
                input.dispose();
                prediction?.dispose();
            }
        }
    
        async loadModel() {
            if (this._model) return this._model;

            const tfjs = window.tf;

            if (typeof tfjs?.loadLayersModel !== "function") {
                throw new Error("TensorFlow.js Layers belum tersedia.");
            }

            if (!modelCache.has(this.modelPath)) {
                const loadPromise = (async () => {
                    let model = null;

                    // 1. Coba mengambil model dari IndexedDB.
                    try {
                        console.log("[VGG19] Checking IndexedDB cache...");

                        model = await tfjs.loadLayersModel(MODEL_CACHE_KEY);

                        console.log("[VGG19] Loaded from IndexedDB.");
                    } catch (error) {
                        console.warn(
                            "[VGG19] IndexedDB cache unavailable. Loading from server.",
                            error.message
                        );
                    }

                    // 2. Jika cache tidak tersedia, ambil dari server.
                    if (!model) {
                        console.log("[VGG19] Loading from server:", this.modelPath);

                        model = await tfjs.loadLayersModel(
                            this.modelPath,
                            {
                                onProgress: progress => {
                                    console.log(
                                        `[VGG19] Download progress: ${(progress * 100).toFixed(1)}%`
                                    );
                                }
                            }
                        );

                        // 3. Simpan model ke IndexedDB untuk penggunaan berikutnya.
                        try {
                            await model.save(MODEL_CACHE_KEY);

                            console.log("[VGG19] Saved to IndexedDB.");
                        } catch (error) {
                            console.warn(
                                "[VGG19] Could not save cache:",
                                error.message
                            );
                        }
                    }

                    // 4. Periksa bentuk input dan output.
                    console.log("[VGG19] Successfully loaded.");
                    console.log("[VGG19] Input:", model.inputs[0].shape);
                    console.log("[VGG19] Output:", model.outputs[0].shape);

                    return model;
                })();

                modelCache.set(this.modelPath, loadPromise);

                loadPromise.catch(() => {
                    modelCache.delete(this.modelPath);
                });
            }

            this._model = await modelCache.get(this.modelPath);
            await this.warmup();

            return this._model;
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

        console.log("[FaceDetector] Starting detection...");

        const result = await faceapi.detectSingleFace(
            videoElement,
            this.detectorOptions
        );

        if (!result) {
            console.log("[FaceDetector] No face detected.");
            return null;
        }

        console.log("[FaceDetector] Face detected:", {
            score: result.score,
            box: result.box
        });

        const canvas = this._cropFace(videoElement, result.box);
        const expressions = await this._classify(canvas);

        const {
            name: dominant,
            confidence,
        } = this.getDominantExpression(expressions);

        console.log("[VGG19] Dominant:", dominant, confidence);

        console.log(
            "[VGG19] Detection duration:",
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

        const width = Math.min(videoWidth - x, box.width);
        const height = Math.min(videoHeight - y, box.height);

        if (width <= 0 || height <= 0) return canvas;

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
                // Ambil pixel RGB dari canvas.
                const rgb = tfjs.browser
                    .fromPixels(canvas)
                    .toFloat();

                // Konversi RGB menjadi BGR.
                const bgr = tfjs.reverse(rgb, [2]);

                // Normalisasi pixel.
                const normalized = bgr.div(255.0);

                // Bentuk tensor menjadi [1, 48, 48, 3].
                return normalized.expandDims(0);
            });

            // Prediksi menggunakan VGG19.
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
            return { name: null, confidence: 0 };
        }

        entries.sort((a, b) => b[1] - a[1]);

        return {
            name: entries[0][0],
            confidence: entries[0][1],
        };
    }
}
