import FaceLoader from "./core/FaceLoader.js";
import FaceCamera from "./core/FaceCamera.js";
import FaceExpressionDetector from "./core/FaceExpressionDetector.js";
import MobileNetV2ExpressionDetector from "./core/MobileNetV2ExpressionDetector.js";

export default class FaceExpressionManager {
    constructor(config) {
        this.video = config.videoElement;
        this.modelPath = config.modelPath ?? "/models";
        this.expressionModelPath =
            config.expressionModelPath ?? "/models/vgg/model.json";

        this.onResult = config.onResult ?? (() => {});
        this.onError = config.onError ?? ((err) => console.error(err));

        this.intervalMs = config.intervalMs ?? 700;

        this._timer = null;
        this._busy = false;
        this._running = false;

        this.loader = new FaceLoader(this.modelPath);
        this.camera = new FaceCamera(
            this.video,
            config.cameraConstraints
        );

        const detectorType = config.detectorType ?? "vgg19";

        const DetectorClass =
            detectorType === "mobilenetv2"
                ? MobileNetV2ExpressionDetector
                : FaceExpressionDetector;

        this.detector = new DetectorClass({
            ...config.detectorOptions,
            modelPath: this.expressionModelPath,
        });

        console.log(`[FaceExpressionManager] Detector: ${detectorType}`);

        this._modelPromise = null;
    }

    async startCamera() {
        await this.camera.start();
    }

    async loadModels() {
        await Promise.all([
            this.loader.load(),
            this.detector.loadModel(),
        ]);
    }

    async init() {
        // Kamera dinyalakan lebih dahulu.
        await this.startCamera();

        // Model dimuat setelah kamera aktif.
        await this.loadModels();
    }

    async _detect() {
        if (!this._running || this._busy) return;

        this._busy = true;

        try {
            const result = await this.detector.detect(this.video);

            if (this._running) {
                this.onResult(result);
            }
        } catch (error) {
            if (this._running) {
                this.onError(error);
            }
        } finally {
            this._busy = false;

            // Jadwalkan pemeriksaan berikutnya setelah proses selesai.
            if (this._running) {
                this._timer = setTimeout(
                    () => this._detect(),
                    this.intervalMs
                );
            }
        }
    }

    start() {
        if (this._running) return;

        this._running = true;

        // Deteksi pertama langsung dijalankan.
        this._detect();
    }

    stop() {
        this._running = false;

        if (this._timer) {
            clearTimeout(this._timer);
            this._timer = null;
        }

        this.camera.stop();
    }
}
