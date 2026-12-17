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

        await faceapi.nets.tinyFaceDetector.loadFromUri(
            this.modelPath
        );

        this._loaded = true;

        console.log("[FaceLoader] TinyFaceDetector loaded");
    }
}
