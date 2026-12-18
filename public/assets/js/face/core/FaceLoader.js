const detectorCache = new Map();

export default class FaceLoader {
    constructor(modelPath = "/models") {
        this.modelPath = modelPath;
        this._loaded = false;
    }

    async load() {
        if (this._loaded) return;

        if (!window.faceapi) {
            throw new Error("face-api.js belum ter-load.");
        }

        if (!detectorCache.has(this.modelPath)) {
            const loadPromise = faceapi.nets.tinyFaceDetector
                .loadFromUri(this.modelPath);

            detectorCache.set(this.modelPath, loadPromise);

            loadPromise.catch(() => {
                detectorCache.delete(this.modelPath);
            });
        }

        await detectorCache.get(this.modelPath);

        this._loaded = true;

        console.log("[FaceLoader] TinyFaceDetector loaded");
    }
}
