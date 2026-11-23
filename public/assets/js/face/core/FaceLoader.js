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

        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(this.modelPath),
            faceapi.nets.faceLandmark68Net.loadFromUri(this.modelPath),
            // faceExpressionNet → DIHAPUS, diganti VGG19
        ]);

        this._loaded = true;
    }
}
