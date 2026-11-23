import FaceLoader from "./core/FaceLoader.js";
import FaceCamera from "./core/FaceCamera.js";
import FaceExpressionDetector from "./core/FaceExpressionDetector.js";

export default class FaceExpressionManager {
    constructor(config) {
        this.video = config.videoElement;
        this.modelPath = config.modelPath ?? "/models";
        this.expressionModelPath = config.expressionModelPath ?? "/models/vgg/model.json";

        this.onResult = config.onResult ?? (() => {});
        this.onError = config.onError ?? ((err) => console.error(err));

        this.intervalMs = config.intervalMs ?? 700;
        this._timer = null;
        this._busy = false;

        this.loader = new FaceLoader(this.modelPath);
        this.camera = new FaceCamera(this.video, config.cameraConstraints);
        this.detector = new FaceExpressionDetector({
            ...config.detectorOptions,
            modelPath: this.expressionModelPath,
        });
    }

    async init() {
        await this.loader.load();
        await this.detector.loadModel();
        await this.camera.start();
    }

    start() {
        if (this._timer) return;

        this._timer = setInterval(async () => {
            if (this._busy) return;

            this._busy = true;

            try {
                const res = await this.detector.detect(this.video);
                this.onResult(res);
            } catch (err) {
                this.onError(err);
            } finally {
                this._busy = false;
            }
        }, this.intervalMs);
    }

    stop() {
        if (this._timer) {
            clearInterval(this._timer);
            this._timer = null;
        }

        this.camera.stop();
    }
}