@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .cs-root {
            font-family: 'Inter', sans-serif;
        }

        .cs-header {
            margin-bottom: 24px;
        }

        .cs-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .cs-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .cs-card-body {
            padding: 32px 28px;
        }

        /* Progress section */
        .cs-progress-wrap {
            margin-bottom: 24px;
        }

        .cs-step-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .cs-step-text {
            font-size: 13px;
            font-weight: 600;
            color: #9d99c4;
        }

        .cs-emotion-label {
            font-size: 15px;
            font-weight: 600;
            color: #16143a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cs-emotion-label span {
            color: #534ab7;
            font-weight: 800;
            background: #f0edfb;
            border-radius: 7px;
            padding: 3px 12px;
        }

        .cs-progress-bar-bg {
            width: 100%;
            height: 8px;
            background: #f0edfb;
            border-radius: 100px;
            overflow: hidden;
        }

        .cs-progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #534ab7, #7c3aed);
            border-radius: 100px;
            transition: width .4s ease;
        }

        /* Main content area */
        .cs-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        /* Example image */
        .cs-example-wrap {
            text-align: center;
        }

        .cs-example-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            margin-bottom: 10px;
        }

        .cs-emotion-img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid #ebe8f8;
            box-shadow: 0 4px 16px rgba(83, 74, 183, .08);
        }

        .cs-zoom-wrap {
            margin-top: 14px;
        }

        .cs-zoom-label {
            font-size: 12px;
            font-weight: 600;
            color: #9d99c4;
            display: block;
            margin-bottom: 6px;
            text-align: center;
        }

        input[type="range"]#zoomControl {
            width: 100%;
            accent-color: #534ab7;
        }

        /* Arrow */
        .cs-arrow {
            font-size: 28px;
            color: #c4c0e8;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }

        /* Video */
        .cs-video-wrap {
            position: relative;
            display: block;
            max-width: 380px;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #000;
            border-radius: 14px;
            border: 2px solid #ebe8f8;
            box-shadow: 0 4px 16px rgba(83, 74, 183, .10);
        }

        #faceVideo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 30%; 
            background: #000;
            border-radius: 0;
            display: block;
            transform: scaleX(-1) scale(1);
            transform-origin: center center;
        }

        /* Status badge */
        .cs-status-wrap {
            text-align: center;
            margin-bottom: 16px;
        }

        #cameraStatus {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 16px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        #cameraStatus.badge.bg-warning {
            background: #fef9c3 !important;
            color: #a16207;
            border: 1.5px solid #fde68a;
        }

        #cameraStatus.badge.bg-success {
            background: #dcfce7 !important;
            color: #15803d;
            border: 1.5px solid #bbf7d0;
        }

        #cameraStatus.badge.bg-danger {
            background: #fef2f2 !important;
            color: #dc2626;
            border: 1.5px solid #fecaca;
        }

        /* Continue button */
        .cs-next-wrap {
            text-align: center;
            margin-bottom: 20px;
        }

        #btnNext {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px 32px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: .02em;
        }

        #btnNext:hover {
            background: #3f36a0;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(83, 74, 183, .28);
        }

        /* Result box */
        .cs-result-box {
            background: #faf9ff;
            border: 1px solid #f0edfb;
            border-radius: 12px;
            padding: 14px 20px;
        }

        .cs-result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #f0edfb;
        }

        .cs-result-item:last-child {
            border-bottom: none;
        }

        .cs-result-label {
            font-size: 13px;
            font-weight: 600;
            color: #9d99c4;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .cs-result-value {
            font-size: 14px;
            font-weight: 700;
        }

        #detectedEmotion {
            color: #534ab7;
        }

        #confidenceText {
            color: #0ea5e9;
        }
    </style>

    <div class="cs-root">
        <div class="cs-header">
            <div class="cs-title">{{ __('Camera Setup') }}</div>
        </div>

        <div class="cs-card">
            <div class="cs-card-body">

                {{-- Progress --}}
                <div class="cs-progress-wrap">
                    <div class="cs-step-row">
                        <div class="cs-step-text" id="stepText">{{ __('step') }} 1 / 2</div>
                        <div class="cs-emotion-label">
                            {{ __('Show Expression') }}:
                            <span id="targetEmotion">neutral</span>
                        </div>
                    </div>
                    <div class="cs-progress-bar-bg">
                        <div id="progressBar" class="cs-progress-bar-fill" style="width:0%"></div>
                    </div>
                </div>

                {{-- Main content --}}
                <div class="cs-content">
                    {{-- Example --}}
                    <div class="cs-example-wrap">
                        <div class="cs-example-label">Example</div>
                        <img id="emotionExample" src="" class="cs-emotion-img" alt="emotion example">
                        <div class="cs-zoom-wrap">
                            <span class="cs-zoom-label">Zoom Camera</span>
                            <input type="range" id="zoomControl" min="1" max="2" step="0.1"
                                value="1">
                        </div>
                    </div>

                    {{-- Arrow --}}
                    <div class="cs-arrow">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </div>

                    {{-- Video --}}
                    <div class="cs-video-wrap">
                        <video id="faceVideo" autoplay muted playsinline></video>
                    </div>
                </div>

                {{-- Status --}}
                <div class="cs-status-wrap">
                    <span id="cameraStatus" class="badge bg-warning">
                        {{ __('Initializing camera...') }}
                    </span>
                </div>

                {{-- Continue button --}}
                <div class="cs-next-wrap" id="nextSection" style="display:none">
                    <button id="btnNext">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                        LET'S CONTINUE TO THE NEXT STEP
                    </button>
                </div>

                {{-- Result --}}
                <div class="cs-result-box">
                    <div class="cs-result-item">
                        <span class="cs-result-label">{{ __('Detected') }}</span>
                        <span id="detectedEmotion" class="cs-result-value">-</span>
                    </div>
                    <div class="cs-result-item">
                        <span class="cs-result-label">{{ __('Confidence') }}</span>
                        <span id="confidenceText" class="cs-result-value">-</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('styles')
@endpush

@push('scripts')
    {{-- Hanya face-api (sudah membawa tfjs + backend wasm). tf.min.js dihapus agar tidak ada 2 instance tf --}}
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script src="{{ asset('assets/js/get_translation.js') }}"></script>

    <script type="module">
        import FaceExpressionManager from "/assets/js/face/FaceExpressionManager.js";

        let locale = "{{ session()->get('locale', config('app.locale')) }}";
        initialize(locale);
        let backendPromise = null;

        function ensureBackend() {
            if (backendPromise) return backendPromise;

            backendPromise = (async () => {
                const tf = faceapi.tf;
                window.tf = tf;
                const v = tf.version || {};
                const wasmVer = v['tfjs-backend-wasm'] || v.tfjs || '4.22.0';
                const wasmPath =
                    `https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-backend-wasm@${wasmVer}/dist/`;
                    const setPaths = tf.setWasmPaths || tf.wasm?.setWasmPaths;

                if (setPaths) {
                    setPaths(wasmPath);
                    console.log('WASM path diset ke:', wasmPath);
                } else {
                    console.warn('setWasmPaths tidak ditemukan di bundle ini');
                }

                for (const b of ['webgl', 'wasm', 'cpu']) {
                    try {
                        if (await tf.setBackend(b)) {
                            await tf.ready();
                            console.log('Backend aktif:', tf.getBackend());
                            return b;
                        }
                    } catch (e) {
                        console.warn(`Backend ${b} gagal, coba berikutnya`, e);
                    }
                }
                throw new Error('Tidak ada backend TensorFlow.js yang bisa dipakai');
            })();

            backendPromise.catch(() => {
                backendPromise = null;
            });
            return backendPromise;
        }

        document.getElementById("btnNext").addEventListener("click", () => {
            window.location.href = url;
        });

        const emotions = ["neutral", "happy", "sad", "angry", "surprise", "disgust", "fear"];

        const emotionImages = {
            neutral: "/img/emotions/neutral.jpg",
            happy: "/img/emotions/happy.png",
            sad: "/img/emotions/sad.jpg",
            angry: "/img/emotions/angry.jpg",
            surprise: "/img/emotions/surprise.jpg",
            disgust: "/img/emotions/disgust.jpg",
            fear: "/img/emotions/fear.jpg"
        };

        let currentStep = 0;
        let stepCompleted = false;
        let isSaving = false;
        let isFinished = false;

        const url = "{{ url('peserta/ujian') }}";
        const video = document.getElementById("faceVideo");
        const targetEmotion = document.getElementById("targetEmotion");
        const detectedEmotion = document.getElementById("detectedEmotion");
        const confidenceText = document.getElementById("confidenceText");
        const stepText = document.getElementById("stepText");
        const progressBar = document.getElementById("progressBar");
        const cameraStatus = document.getElementById("cameraStatus");
        const zoomControl = document.getElementById("zoomControl");

        let faceManager;

        function applyZoom(zoom) {
            video.style.transform = `scaleX(-1) scale(${zoom})`;
        }

        let savedZoom = "1";
        try {
            savedZoom = localStorage.getItem("cameraZoom") || "1";
        } catch (e) {}
        zoomControl.value = savedZoom;
        applyZoom(savedZoom);

        zoomControl.addEventListener("input", () => {
            const zoom = zoomControl.value;
            applyZoom(zoom);
            try {
                localStorage.setItem("cameraZoom", zoom);
            } catch (e) {}
        });

        function updateUI() {
            if (currentStep >= emotions.length) {
                stepText.innerText = `Step ${emotions.length} / ${emotions.length}`;
                targetEmotion.innerText = "Finished";
                progressBar.style.width = "100%";
                return;
            }
            const emotion = emotions[currentStep];
            targetEmotion.innerText = emotion;
            document.getElementById("emotionExample").src = emotionImages[emotion];
            stepText.innerText = `Step ${currentStep + 1} of ${emotions.length}`;
            progressBar.style.width = `${(currentStep / emotions.length) * 100}%`;
            stepCompleted = false;
        }

        async function startCamera() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: "user"
                    },
                    audio: false
                });
                video.srcObject = stream;
                await new Promise(resolve => {
                    video.onloadedmetadata = () => resolve();
                });
                await video.play();
            } catch (err) {
                alert("Kamera tidak bisa diakses: " + err.message);
                console.error(err);
            }
        }

        async function initFace() {
            // Backend harus siap SEBELUM FaceExpressionManager dibuat / model dimuat
            try {
                await ensureBackend();
            } catch (err) {
                console.error(err);
                cameraStatus.innerText = "Perangkat ini tidak mendukung deteksi wajah";
                cameraStatus.className = "badge bg-danger";
                return;
            }

            faceManager = new FaceExpressionManager({
                videoElement: video,
                modelPath: "/models",
                expressionModelPath: "/models/vgg/model.json",
                intervalMs: 900,
                detectorOptions: {
                    inputSize: 320,
                    scoreThreshold: 0.5,
                    minConfidenceToAccept: 0.0,
                },

                onResult: async (res) => {
                    if (isFinished) return;
                    if (!res) {
                        detectedEmotion.innerText = "No Face";
                        confidenceText.innerText = "Invalid";
                        cameraStatus.innerText = "Face not detected";
                        cameraStatus.className = "badge bg-danger";
                        return;
                    }
                    const dominant = res.dominant;
                    const confidence = res.confidence;

                    detectedEmotion.innerText = dominant ?? "-";
                    confidenceText.innerText = (confidence * 100).toFixed(1) + "%";

                    if (!dominant) {
                        cameraStatus.innerText = "Face detected, but expression confidence is too low";
                        cameraStatus.className = "badge bg-warning";
                        return;
                    }

                    if (dominant !== emotions[currentStep]) {
                        cameraStatus.innerText = "Face Detected - Please follow the required expression";
                        cameraStatus.className = "badge bg-warning";
                    } else {
                        cameraStatus.innerText = "Great! Expression matched successfully.";
                        cameraStatus.className = "badge bg-success";
                    }

                    if (
                        !stepCompleted &&
                        !isSaving &&
                        currentStep < emotions.length &&
                        dominant === emotions[currentStep]
                    ) {
                        isSaving = true;
                        stepCompleted = true;

                        await saveCameraExpression(dominant);

                        isSaving = false;

                        setTimeout(() => {
                            currentStep++;
                            if (currentStep >= emotions.length) {
                                finishCalibration();
                            } else {
                                updateUI();
                            }
                        }, 1200);
                    }
                },

                onError: (err) => {
                    console.error(err);
                    cameraStatus.innerText = "Camera Error";
                    cameraStatus.className = "badge bg-danger";
                }
            });
            await faceManager.init();
            faceManager.start();
        }

        async function saveCameraExpression(expression) {
            const canvas = document.createElement("canvas");
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext("2d");
            ctx.drawImage(video, 0, 0);
            return new Promise((resolve) => {
                canvas.toBlob(async (blob) => {
                    const formData = new FormData();
                    formData.append("image", blob, expression + ".jpg");
                    formData.append("expression", expression);

                    try {
                        await fetch("{{ route('peserta.camera.save') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content
                            },
                            body: formData
                        });
                    } catch (e) {
                        console.error(e);
                    }

                    resolve();
                }, "image/jpeg", 0.9);
            });
        }

        function finishCalibration() {
            isFinished = true;
            if (faceManager) {
                faceManager.stop();
            }
            progressBar.style.width = "100%";
            stepText.innerText = `Step ${emotions.length} / ${emotions.length}`;
            targetEmotion.innerText = window.translations['finished'] ?? 'Finished';
            document.getElementById("nextSection").style.display = "block";
            cameraStatus.innerText = "Calibration Completed";
            cameraStatus.className = "badge bg-success";
            Swal.fire({
                title: `${window.translations['success'] ?? 'Success'}!`,
                text: `${window.translations['calibration finished'] ?? 'Calibration completed'}`,
                icon: 'success',
                showCancelButton: true,
                confirmButtonText: `${window.translations['start reading'] ?? 'Start Reading'}`,
                cancelButtonText: `${window.translations['cancel'] ?? 'Cancel'}`,
                customClass: {
                    popup: 'large-notification',
                    title: 'custom-title-alert'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }

        document.addEventListener("DOMContentLoaded", async () => {
            updateUI();
            await initFace();
        });
    </script>
@endpush