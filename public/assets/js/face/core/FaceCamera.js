export default class FaceCamera {
    constructor(videoElement, constraints = { video: { facingMode: "user" }, audio: false }) {
        if (!videoElement) throw new Error("videoElement wajib diisi.");

        this.video = videoElement;
        this.constraints = constraints;
        this.stream = null;
    }

    async start() {
        if (!navigator.mediaDevices?.getUserMedia) {
            throw new Error("Browser tidak support getUserMedia.");
        }

        this.stream = await navigator.mediaDevices.getUserMedia(this.constraints);

        this.video.srcObject = this.stream;
        this.video.setAttribute("playsinline", "true");
        this.video.muted = true;

        await new Promise((resolve) => {
            this.video.onloadedmetadata = resolve;
        });

        await this.video.play();

        console.log("[FaceCamera] Video ready:", {
            width: this.video.videoWidth,
            height: this.video.videoHeight
        });
    }

    stop() {
        if (this.stream) {
            this.stream.getTracks().forEach((track) => track.stop());
            this.stream = null;
        }

        this.video.srcObject = null;
    }
}