
const modelCache = new Map();

export default class MobileNetV2ExpressionDetector {
    constructor(options = {}) {
        this.detectorOptions = new faceapi.TinyFaceDetectorOptions({
            inputSize: options.inputSize ?? 416,
            scoreThreshold: options.scoreThreshold ?? 0.3,
        });

        this.minConfidenceToAccept =
            options.minConfidenceToAccept ?? 0.3;

        this.modelPath =
            options.modelPath ??
            "/models/mobilenetv2_exp08_graph/model.json";

        // Urutan harus sama dengan output training Exp08.
        this.labels = [
            "angry",
            "disgust",
            "fear",
            "happy",
            "sad",
            "surprise",
            "neutral",
        ];

        this._model = null;
    }

    async loadModel() {
        if (this._model) return this._model;

        const tfjs = window.tf;

        if (typeof tfjs?.loadGraphModel !== "function") {
            throw new Error("TensorFlow.js GraphModel belum tersedia.");
        }

        if (!modelCache.has(this.modelPath)) {
            const loadPromise = (async () => {
                console.log("[MobileNetV2] Loading GraphModel:", this.modelPath);

                const model = await tfjs.loadGraphModel(this.modelPath, {
                    onProgress: progress => {
                        console.log(
                            `[MobileNetV2] Download: ${(progress * 100).toFixed(1)}%`
                        );
                    },
                });

                console.log("[MobileNetV2] Model loaded.");
                console.log("[MobileNetV2] Inputs:", model.inputs);
                console.log("[MobileNetV2] Outputs:", model.outputs);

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

    async warmup() {
        if (!this._model) {
            throw new Error("MobileNetV2 belum dimuat.");
        }

        const tfjs = window.tf;
        const input = tfjs.zeros([1, 48, 48, 3]);

        let output = null;

        try {
            output = this._model.predict(input);
            await output.data();

            console.log("[MobileNetV2] Warm-up completed.");
        } finally {
            input.dispose();
            output?.dispose();
        }
    }

    async detect(videoElement) {
        if (!this._model) {
            throw new Error("MobileNetV2 belum dimuat.");
        }

        if (
            !videoElement ||
            videoElement.videoWidth === 0 ||
            videoElement.videoHeight === 0
        ) {
            return null;
        }

        const startTime = performance.now();

        const result = await faceapi.detectSingleFace(
            videoElement,
            this.detectorOptions
        );

        if (!result) {
            return null;
        }

        const canvas = this._cropFace(videoElement, result.box);

        // Debug: tampilkan crop wajah yang masuk ke MobileNetV2.
        if (!window.__mobileNetCropLogged) {
            window.__mobileNetCropLogged = true;

            const preview = document.createElement("canvas");
            preview.width = 480;
            preview.height = 480;

            const ctx = preview.getContext("2d");
            ctx.imageSmoothingEnabled = false;

            ctx.drawImage(canvas, 0, 0, 480, 480);

            console.log("[MobileNetV2] Crop preview:", preview);

            // Tampilkan preview sementara di pojok halaman.
            preview.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                width: 240px;
                height: 240px;
                image-rendering: pixelated;
                border: 3px solid red;
                background: white;
                z-index: 999999;
            `;

            preview.id = "mobilenetCropDebug";
            document.body.appendChild(preview);
        }

        const expressions = await this._classify(canvas);
        console.table(expressions);

        const {
            name: dominant,
            confidence,
        } = this.getDominantExpression(expressions);

        const rejected = confidence < this.minConfidenceToAccept;

        console.log("[MobileNetV2] Detection:", {
            dominant: rejected ? null : dominant,
            confidence,
            duration: `${(performance.now() - startTime).toFixed(2)} ms`,
        });

        return {
            expressions,
            dominant: rejected ? null : dominant,
            confidence,
            rejected,
            reason: rejected ? "low-confidence" : null,
            box: result.box,
            faceCanvas: canvas,
        };
    }

    _cropFace(videoElement, box) {
        const canvas = document.createElement("canvas");

        canvas.width = 48;
        canvas.height = 48;

        const ctx = canvas.getContext("2d", {
            willReadFrequently: true,
        });

        const videoWidth = videoElement.videoWidth;
        const videoHeight = videoElement.videoHeight;

        // Tambahkan padding 20% pada bounding box.
        const padding = 0.2;

        const padX = box.width * padding;
        const padY = box.height * padding;

        const x = Math.max(0, box.x - padX);
        const y = Math.max(0, box.y - padY);

        const right = Math.min(
            videoWidth,
            box.x + box.width + padX
        );

        const bottom = Math.min(
            videoHeight,
            box.y + box.height + padY
        );

        const width = right - x;
        const height = bottom - y;

        if (width <= 0 || height <= 0) {
            return canvas;
        }

        // Pertahankan rasio persegi dengan crop terpusat.
        const size = Math.max(width, height);

        const centerX = x + width / 2;
        const centerY = y + height / 2;

        const sourceX = Math.max(0, centerX - size / 2);
        const sourceY = Math.max(0, centerY - size / 2);

        const sourceSize = Math.min(
            size,
            videoWidth - sourceX,
            videoHeight - sourceY
        );

        ctx.drawImage(
            videoElement,
            sourceX,
            sourceY,
            sourceSize,
            sourceSize,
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

        let input = null;
        let output = null;

        try {
            input = tfjs.tidy(() => {
                const rgb = tfjs.browser
                    .fromPixels(canvas)
                    .toFloat();

                // Konversi RGB menjadi grayscale menggunakan luminance.
                const weights = tfjs.tensor1d([0.299, 0.587, 0.114]);

                const grayscale = tfjs.sum(
                    rgb.mul(weights),
                    2
                );

                // Replikasi grayscale menjadi tiga channel RGB.
                const grayscaleRgb = tfjs.stack(
                    [grayscale, grayscale, grayscale],
                    2
                );

                // Normalisasi sesuai preprocessing MobileNetV2 Exp08.
                // Rentang pixel 0-255 menjadi -1 sampai 1.
                const normalized = grayscaleRgb
                    .div(127.5)
                    .sub(1);

                // Bentuk [1, 48, 48, 3].
                return normalized.expandDims(0);
            });

            output = this._model.predict(input);

            const predictions = await output.data();

            const expressions = {};

            this.labels.forEach((label, index) => {
                expressions[label] = predictions[index] ?? 0;
            });

            return expressions;
        } finally {
            input?.dispose();
            output?.dispose();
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
