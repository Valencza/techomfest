const DEFAULT_FACE_CONFIG = {
    intervalMs: 1000,
    scoreThreshold: 0.5,
    minConfidence: 0.3,
    saveIntervalMs: 1000,
    saveOnChangeOnly: true,
    maxRetry: 3,
    modelPath: "/models",
    expressionModelPath: "/models/vgg/model.json",
    inputSize: 320,
    wasmCdnBase: "https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-backend-wasm@",
};

function toNumber(val, def) {
    if (val === undefined || val === null || val === "") return def;
    if (typeof val === "string") val = val.replace(",", ".");
    const num = Number(val);
    return isNaN(num) ? def : num;
}

// normalize format config ($cameraConfig) krn kdg camelCase/snake_case
export function normalizeFaceConfig(rawConfig = {}, overrides = {}) {
    return {
        intervalMs: toNumber(
            rawConfig.interval_ms ?? rawConfig.intervalMs,
            DEFAULT_FACE_CONFIG.intervalMs,
        ),
        scoreThreshold: toNumber(
            rawConfig.score_threshold ?? rawConfig.scoreThreshold,
            DEFAULT_FACE_CONFIG.scoreThreshold,
        ),
        minConfidence: toNumber(
            rawConfig.min_confidence ?? rawConfig.minConfidence,
            DEFAULT_FACE_CONFIG.minConfidence,
        ),
        saveIntervalMs: toNumber(
            rawConfig.save_interval_ms ?? rawConfig.saveIntervalMs,
            DEFAULT_FACE_CONFIG.saveIntervalMs,
        ),
        saveOnChangeOnly:
            rawConfig.save_on_change_only ??
            rawConfig.saveOnChangeOnly ??
            DEFAULT_FACE_CONFIG.saveOnChangeOnly,
        maxRetry: toNumber(
            rawConfig.max_retry ?? rawConfig.maxRetry,
            DEFAULT_FACE_CONFIG.maxRetry,
        ),
        modelPath:
            rawConfig.model_path ??
            rawConfig.modelPath ??
            DEFAULT_FACE_CONFIG.modelPath,
        expressionModelPath:
            rawConfig.expression_model_path ??
            rawConfig.expressionModelPath ??
            DEFAULT_FACE_CONFIG.expressionModelPath,
        inputSize: toNumber(
            rawConfig.input_size ?? rawConfig.inputSize,
            DEFAULT_FACE_CONFIG.inputSize,
        ),
        ...overrides,
    };
}

export function waitForFaceApi() {
    return new Promise((resolve) => {
        const check = () =>
            window.faceapi ? resolve() : setTimeout(check, 50);
        check();
    });
}

let backendPromise = null;
export function ensureFaceBackend() {
    if (backendPromise) return backendPromise;

    backendPromise = (async () => {
        await waitForFaceApi();
        const tf = window.faceapi.tf;
        window.tf = tf;

        const v = tf.version || {};
        const wasmVer = v["tfjs-backend-wasm"] || v.tfjs || "4.22.0";
        const wasmPath = `${DEFAULT_FACE_CONFIG.wasmCdnBase}${wasmVer}/dist/`;

        const setPaths =
            tf.setWasmPaths ||
            tf.wasm?.setWasmPaths ||
            window.tf?.wasm?.setWasmPaths;
        if (setPaths) {
            setPaths(wasmPath);
        }

        for (const backend of ["webgl", "wasm", "cpu"]) {
            try {
                if (await tf.setBackend(backend)) {
                    await tf.ready();
                    console.log("Backend aktif:", tf.getBackend());
                    return backend;
                }
            } catch (e) {
                console.warn(`Backend ${backend} gagal, coba berikutnya`, e);
            }
        }
        throw new Error(
            "Tidak ada backend TensorFlow.js yang dapat digunakan.",
        );
    })();

    backendPromise.catch(() => {
        backendPromise = null;
    });

    return backendPromise;
}

export function applySavedCameraZoom(
    videoEl,
    zoomControlEl = null,
    extraTransform = "",
) {
    if (!videoEl) return;
    const savedZoom = localStorage.getItem("cameraZoom") || "1";
    videoEl.style.transform =
        `scaleX(-1) scale(${savedZoom}) ${extraTransform}`.trim();
    if (zoomControlEl) {
        zoomControlEl.value = savedZoom;
    }
}

/**
 * Controller utama untuk halaman Ujian & Reading Session
 */
export class ExamFaceController {
    constructor(options) {
        this.config = normalizeFaceConfig(
            options.cameraConfig,
            options.overrides,
        );
        this.videoEl = document.getElementById(options.videoId || "faceVideo");
        this.loaderEl = document.getElementById(
            options.loaderId || "globalLoader",
        );
        this.alertEl = document.getElementById(options.alertId || "faceAlert");
        this.toggleEl = document.getElementById(
            options.toggleId || "cameraToggle",
        );
        this.zoomEl = document.getElementById(options.zoomId || "zoomControl");

        this.onValidExpression = options.onValidExpression || (() => {});
        this.onFaceStatusChange = options.onFaceStatusChange || null;
        this.extraVideoTransform =
            options.extraVideoTransform ?? "translateY(-10%)";
        this.defaultEnabled = options.defaultEnabled ?? true;

        this.manager = null;
        this.state = {
            isReady: false,
            isStarting: false,
            lastFaceState: null,
            lastExpression: null,
            lastSaveTime: 0,
            retryCount: 0,
        };
    }

    showLoader() {
        this.loaderEl?.classList.remove("d-none");
    }

    hideLoader() {
        this.loaderEl?.classList.add("d-none");
    }

    showAlert(message, type = "success") {
        if (this.onFaceStatusChange) {
            this.onFaceStatusChange(message, type);
        }
        if (!this.alertEl) return;
        this.alertEl.className = `alert alert-${type}`;
        this.alertEl.textContent = message;
        this.alertEl.classList.remove("d-none");
    }

    shouldSave(expression) {
        const now = Date.now();
        const isChanged = expression !== this.state.lastExpression;
        const isIntervalPassed =
            now - this.state.lastSaveTime >= this.config.saveIntervalMs;
        return this.config.saveOnChangeOnly
            ? isChanged && isIntervalPassed
            : isIntervalPassed;
    }

    async start() {
        if (this.state.isStarting || this.state.isReady) return true;
        if (this.state.retryCount >= this.config.maxRetry) {
            this.showAlert("Camera failed after maximum retry", "danger");
            return false;
        }

        try {
            this.state.isStarting = true;
            this.state.retryCount++;
            this.showLoader();

            if (this.manager) {
                this.manager.stop();
                this.manager = null;
            }

            const { default: FaceExpressionManager } =
                await import("/assets/js/face/FaceExpressionManager.js");
            await waitForFaceApi();
            applySavedCameraZoom(
                this.videoEl,
                this.zoomEl,
                this.extraVideoTransform,
            );

            this.manager = new FaceExpressionManager({
                videoElement: this.videoEl,
                modelPath: this.config.modelPath,
                expressionModelPath: this.config.expressionModelPath,
                intervalMs: this.config.intervalMs,
                saveIntervalMs: this.config.saveIntervalMs,
                saveOnChangeOnly: this.config.saveOnChangeOnly,
                maxRetry: this.config.maxRetry,
                detectorOptions: {
                    inputSize: this.config.inputSize,
                    scoreThreshold: this.config.scoreThreshold,
                    minConfidenceToAccept: this.config.minConfidence,
                },
                onResult: (res) => this.#handleResult(res),
                onError: (err) => {
                    console.error("[FaceCamera Error]", err);
                    this.showAlert("Camera error", "danger");
                },
            });

            await ensureFaceBackend();
            await this.manager.init();

            this.state.isReady = true;
            this.state.isStarting = false;
            this.state.retryCount = 0;

            this.hideLoader();
            this.manager.start();
            this.showAlert("Camera enabled", "success");
            return true;
        } catch (err) {
            console.error("[FaceCamera Init Failed]", err);
            this.state.isReady = false;
            this.state.isStarting = false;
            this.hideLoader();
            this.showAlert("Failed to start camera", "danger");

            if (window.Swal) {
                Swal.fire({
                    icon: "warning",
                    title: "Camera Access Needed",
                    html: "Please allow camera access to continue.<br>",
                    cancelButtonText: "Close",
                    confirmButtonText: "Refresh",
                    showCancelButton: true,
                    allowOutsideClick: false,
                    reverseButtons: true,
                }).then((res) => {
                    if (res.isConfirmed) location.reload();
                });
            }
            return false;
        }
    }

    stop() {
        if (this.manager) {
            this.manager.stop();
            this.manager = null;
        }
        this.state.isReady = false;
        this.state.isStarting = false;
        this.state.lastFaceState = null;
        this.state.lastExpression = null;
        this.showAlert("Camera disabled", "warning");
    }

    #handleResult(res) {
        if (!this.state.isReady) return;

        if (!res) {
            if (this.state.lastFaceState !== "no-face") {
                this.showAlert("No face detected", "danger");
                this.state.lastFaceState = "no-face";
            }
            return;
        }

        if (this.state.lastFaceState !== "face") {
            this.showAlert("Face detected", "success");
            this.state.lastFaceState = "face";
        }

        if (!res.dominant || res.rejected) return;
        if (!this.shouldSave(res.dominant)) return;

        this.state.lastExpression = res.dominant;
        this.state.lastSaveTime = Date.now();

        this.onValidExpression(res, this.config);
    }

    bindToggleAndLifecycle({ waitForEvent = null } = {}) {
        const saved = localStorage.getItem("useCamera");
        const isOn = saved === null ? this.defaultEnabled : saved === "1";

        if (this.toggleEl) {
            this.toggleEl.checked = isOn;
            this.toggleEl.addEventListener("change", (e) => {
                const newState = e.target.checked;
                const prevState = !newState;

                Swal.fire({
                    icon: "question",
                    title: newState ? "Enable Camera?" : "Disable Camera?",
                    text: newState
                        ? "Are you sure want to enable camera?"
                        : "Are you sure want to disable camera?",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true,
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.setItem("useCamera", newState ? "1" : "0");
                        newState ? this.start() : this.stop();
                    } else {
                        this.toggleEl.checked = prevState;
                    }
                });
            });
        }

        if (isOn) {
            if (waitForEvent) {
                document.addEventListener(waitForEvent, () => this.start(), {
                    once: true,
                });
            } else {
                this.start();
            }
        }

        window.addEventListener("beforeunload", () => this.stop());
    }
}
