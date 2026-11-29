@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .rd-root {
            font-family: 'Inter', sans-serif;
        }

        .rd-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .rd-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        /* Card */
        .rd-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        }

        .rd-card-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
        }

        .rd-card-title {
            font-size: 15px;
            font-weight: 700;
            color: #16143a;
        }

        .rd-card-body {
            padding: 28px;
        }

        /* Timer */
        .rd-timer-wrap {
            text-align: center;
            margin-bottom: 28px;
        }

        .rd-timer-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            margin-bottom: 6px;
        }

        .rd-timer {
            font-size: 52px;
            font-weight: 800;
            color: #534ab7;
            letter-spacing: -2px;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .rd-timer-hint {
            font-size: 12px;
            color: #9d99c4;
            margin-top: 6px;
        }

        /* Reading content */
        .rd-reading-content p {
            font-size: 16px;
            line-height: 1.9;
            color: #374151;
            text-align: justify;
            margin-bottom: 16px;
            font-family: 'Inter', sans-serif;
        }

        /* Not found state */
        .rd-not-found {
            text-align: center;
            padding: 60px 24px;
        }

        .rd-not-found-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            background: #fef2f2;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
        }

        .rd-not-found h3 {
            font-size: 20px;
            font-weight: 700;
            color: #16143a;
            margin-bottom: 8px;
        }

        .rd-not-found p {
            font-size: 14px;
            color: #9d99c4;
            margin-bottom: 24px;
        }

        /* Finish button */
        .rd-finish-wrap {
            text-align: center;
            margin-top: 32px;
        }

        #tombolSelesai {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px 36px;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
        }

        #tombolSelesai:hover {
            background: #3f36a0;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(83, 74, 183, .28);
        }

        .rd-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }

        .rd-btn-back:hover {
            background: #3f36a0;
        }

        /* Loader */
        .loader-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .25);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loader-box {
            background: #fff;
            padding: 28px 36px;
            border-radius: 14px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .15);
            text-align: center;
            min-width: 260px;
            animation: fadeInScale .25s ease;
        }

        .loader-box .spinner-border {
            width: 32px;
            height: 32px;
            border-width: 3px;
            color: #534ab7 !important;
        }

        .loader-text {
            font-size: 13px;
            color: #6b7280;
            margin-top: 12px;
            font-family: 'Inter', sans-serif;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .rd-face-indicator {
            display: none;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid #ebe8f8;
            border-radius: 999px;
            padding: 8px 16px;
            box-shadow: 0 2px 10px rgba(83, 74, 183, .12);
            font-size: 12px;
            font-weight: 600;
            color: #6b6890;
            width: fit-content;
        }

        #faceIndicator {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #d1d5db;
            flex-shrink: 0;
            transition: background .2s;
        }

        #faceIndicator.pulse {
            animation: facePulse 1s ease-in-out infinite;
        }

        @keyframes facePulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, .5);
            }

            50% {
                box-shadow: 0 0 0 6px rgba(239, 68, 68, 0);
            }
        }
    </style>

    <div class="rd-root">
        <div class="rd-header">
            <div class="rd-title">Reading Session</div>
            @if (!$isNotFound)
                <div class="rd-face-indicator" id="faceIndicatorWrap">
                    <span id="faceIndicator"></span>
                    <span id="statusText"></span>
                </div>
            @endif
        </div>
        @if (!$isNotFound)
            <div id="globalLoader" class="loader-toast d-none">
                <div class="dot-pulse">
                    <span></span><span></span><span></span>
                </div>
                Initializing camera & face detection
            </div>
        @endif
        <div class="rd-card">
            <div class="rd-card-body">
                @if (!$isNotFound)
                    <div class="rd-timer-wrap">
                        <div class="rd-timer-label">Timer</div>
                        <div class="rd-timer" id="timer">00:00</div>
                        <div class="rd-timer-hint">Max {{ $bacaan->duration ?? 7 }} minutes</div>
                    </div>
                    <div id="emotionSection" class="d-none">
                        <video id="faceVideo" autoplay muted playsinline
                            style="position:absolute; width:1px; height:1px; opacity:0; pointer-events:none;"></video>
                    </div>
                @endif

                @if ($isNotFound)
                    <div class="rd-not-found">
                        <div class="rd-not-found-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                        </div>
                        <h3>Material Not Found</h3>
                        <p>The requested reading material is unavailable or has been removed.</p>
                        <button type="button" class="rd-btn-back"
                            onclick="window.location.href='{{ url('peserta/ujian') }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <line x1="19" y1="12" x2="5" y2="12" />
                                <polyline points="12 19 5 12 12 5" />
                            </svg>
                            Back to Exams
                        </button>
                    </div>
                @else
                    @php
                        $text = str_replace('/', "\n", $bacaan->soal_bacaan);
                        $paragraphs = preg_split("/\r\n|\r|\n/", trim($text));
                    @endphp
                    <div class="rd-reading-content">
                        @foreach ($paragraphs as $p)
                            @if (trim($p) != '')
                                <p>{{ trim($p) }}</p>
                            @endif
                        @endforeach
                    </div>
                    <div class="rd-finish-wrap">
                        <button type="button" id="tombolSelesai">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            Finish Reading
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .loader-toast {
                position: fixed;
                top: 24px;
                left: calc(50% + 130px);
                transform: translateX(-50%);
                display: inline-flex !important;
                align-items: center;
                gap: 10px;
                background: var(--color-background-primary, white);
                border: 0.5px solid #ccc;
                border-radius: 999px;
                padding: 9px 18px 9px 14px;
                font-size: 13px;
                color: #666;
                white-space: nowrap;
                z-index: 9999;
            }

            .loader-toast.d-none {
                display: none !important;
            }

            .dot-pulse {
                display: flex;
                gap: 4px;
                align-items: center;
            }

            .dot-pulse span {
                width: 5px;
                height: 5px;
                border-radius: 50%;
                background: #378ADD;
                animation: dotPulse 1.2s ease-in-out infinite;
                box-shadow: 0 0 4px #378ADD;
            }

            .dot-pulse span:nth-child(2) {
                animation-delay: 0.2s;
            }

            .dot-pulse span:nth-child(3) {
                animation-delay: 0.4s;
            }

            @keyframes dotPulse {

                0%,
                80%,
                100% {
                    opacity: 0.25;
                    transform: scale(0.75);
                }

                40% {
                    opacity: 1;
                    transform: scale(1.2);
                }
            }
        </style>
    @endpush

    @if (!$isNotFound)
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
            <script>
                const base_url = "{{ url('/') }}/";
                const idSiswa = {{ $idSiswa }};
                const ujianId = {{ $ujianId ?? 'null' }};
                const ujianPesertaId = {{ $ujianPesertaId ?? 'null' }};
                const idBacaan = {{ $idBacaan ?? 'null' }};
                const idMaterial = {{ $idMaterial ?? 'null' }};
                const session = {{ $session }};
                const attempt = {{ $attempt }};
                const cameraConfig = @json($cameraConfig);

                const ExpressionLogger = {
                    lastSavedAt: 0,
                    lastExpression: null,

                    async save({
                        baseUrl,
                        ujianId,
                        ujianPesertaId,
                        idBacaan,
                        idMaterial,
                        session,
                        attempt,
                        expression,
                        confidence,
                        canvas,
                        timer,
                        argumen = 0,
                        saveIntervalMs = 1000,
                        saveOnChangeOnly = true,
                    }) {
                        if (!expression) return;

                        const now = Date.now();
                        const sameExpression = this.lastExpression === expression;
                        const intervalPassed = (now - this.lastSavedAt) >= saveIntervalMs;

                        if (saveOnChangeOnly && sameExpression) return;
                        if (!intervalPassed) return;

                        this.lastSavedAt = now;
                        this.lastExpression = expression;

                        try {
                            const formData = new FormData();

                            formData.append('ujian_id', ujianId);
                            formData.append('ujian_peserta_id', ujianPesertaId);
                            formData.append('id_bacaan', idBacaan);
                            formData.append('id_material', idMaterial);
                            formData.append('session', session);
                            formData.append('attempt', attempt);
                            formData.append('expression', expression);
                            formData.append('confidence', confidence);
                            formData.append('timer', timer);
                            formData.append('argumen', argumen);

                            if (canvas) {
                                const blob = await new Promise(resolve =>
                                    canvas.toBlob(resolve, 'image/jpeg', 0.9)
                                );

                                formData.append('image', blob, 'face.jpg');
                            }

                            const response = await fetch(`${baseUrl}peserta/reading/saveLogExpression`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: formData
                            });
                        } catch (error) {}
                    }
                };
            </script>
            <script type="module">
                function waitForFaceApi() {
                    return new Promise((resolve) => {
                        const check = () => window.faceapi ? resolve() : setTimeout(check, 50);
                        check();
                    });
                }

                let backendPromise = null;

                function ensureBackend() {
                    if (backendPromise) return backendPromise;

                    backendPromise = (async () => {
                        const tf = faceapi.tf;
                        window.tf = tf;
                        const v = tf.version || {};
                        console.log('tf.version:', v);

                        const wasmVer = v['tfjs-backend-wasm'] || v.tfjs || '4.22.0';
                        const wasmPath =
                            `https://cdn.jsdelivr.net/npm/@tensorflow/tfjs-backend-wasm@${wasmVer}/dist/`;

                        const setPaths =
                            tf.setWasmPaths ||
                            tf.wasm?.setWasmPaths ||
                            window.tf?.wasm?.setWasmPaths;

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

                let totalSeconds = 0;
                const maxSeconds = {{ $bacaan->duration ?? 7 }} * 60;
                let timerInterval = null;

                let isCameraRunning = false;
                let isCameraStarting = false;
                let cameraWatcherInterval = null;
                let hasInitFailed = false;
                let retryCount = 0;
                const maxRetry = cameraConfig.max_retry ?? 3;

                const loader = document.getElementById("globalLoader");

                function hideLoader() {
                    loader.classList.add("d-none");
                }

                function showLoader() {
                    loader.classList.remove("d-none");
                }

                function isCameraEnabled() {
                    return localStorage.getItem('useCamera') === '1';
                }

                function setCameraDisabledState() {
                    const s = document.getElementById("statusText");
                    const fi = document.getElementById("faceIndicator");
                    const wrap = document.getElementById("faceIndicatorWrap");
                    if (s) s.textContent = "Camera disabled";
                    if (fi) {
                        fi.style.background = "#d1d5db";
                        fi.classList.remove("pulse");
                    }
                    if (wrap) wrap.style.display = "none";
                }

                function stopFaceManager() {
                    if (window.faceManagerInstance) window.faceManagerInstance.stop();
                    window.faceManagerInstance = null;
                    window.isFaceReady = false;
                    isCameraRunning = false;
                }

                function formatTime(seconds) {
                    return `${String(Math.floor(seconds / 60)).padStart(2,'0')}:${String(seconds % 60).padStart(2,'0')}`;
                }

                function startTimer() {
                    const timerEl = document.getElementById('timer');
                    timerInterval = setInterval(() => {
                        totalSeconds++;
                        timerEl.textContent = formatTime(totalSeconds);
                        if (totalSeconds >= maxSeconds) {
                            clearInterval(timerInterval);
                            stopFaceManager();
                            const statusEl = document.getElementById('statusText');
                            if (statusEl) statusEl.textContent = 'Finished';
                            Swal.fire({
                                    title: "Time's Up!",
                                    text: 'Your reading session has ended.',
                                    icon: 'warning',
                                    confirmButtonText: 'OK',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false
                                })
                                .then(() => {
                                    window.location.href = base_url + "peserta/ujian";
                                });
                        }
                    }, 1000);
                }

                async function initCameraFeatures() {
                    await waitForFaceApi();
                    const video = document.getElementById("faceVideo");

                    const statusEl = document.getElementById("statusText");
                    const faceIndicator = document.getElementById("faceIndicator");
                    const wrap = document.getElementById("faceIndicatorWrap");
                    if (wrap) wrap.style.display = "flex";

                    const {
                        default: FaceExpressionManager
                    } = await import("/assets/js/face/FaceExpressionManager.js");

                    const toNumber = (val, def) => {
                        if (typeof val === "string") {
                            val = val.replace(",", ".");
                        }
                        const num = Number(val);
                        return isNaN(num) ? def : num;
                    };

                    window.isFaceReady = false;
                    window.faceManagerInstance = new FaceExpressionManager({
                        videoElement: video,
                        modelPath: "/models",
                        expressionModelPath: "/models/vgg/model.json",
                        intervalMs: cameraConfig.interval_ms,
                        saveIntervalMs: cameraConfig.save_interval_ms,
                        saveOnChangeOnly: cameraConfig.save_on_change_only,
                        maxRetry: cameraConfig.max_retry,
                        detectorOptions: {
                            inputSize: toNumber(cameraConfig.inputSize, 320),
                            scoreThreshold: toNumber(cameraConfig.scoreThreshold, 0.5),
                            minConfidenceToAccept: toNumber(cameraConfig.minConfidence, 0.3),
                        },
                        onResult: (res) => {
                            if (!window.isFaceReady) return;
                            if (!faceIndicator || !statusEl) return;

                            if (!res) {
                                statusEl.textContent = "No face detected";
                                faceIndicator.style.background = "#ef4444";
                                faceIndicator.classList.add("pulse");
                                return;
                            }

                            statusEl.textContent = "Face detected";
                            faceIndicator.style.background = "#22c55e";
                            faceIndicator.classList.remove("pulse");

                            ExpressionLogger.save({
                                baseUrl: base_url,
                                ujianId: ujianId,
                                ujianPesertaId: ujianPesertaId,
                                idBacaan: idBacaan,
                                idMaterial: idMaterial,
                                session: session,
                                attempt: attempt,
                                expression: res.dominant,
                                confidence: res.confidence,
                                canvas: res.faceCanvas,
                                timer: document.getElementById('timer').textContent || '00:00',
                                argumen: 0,
                                saveIntervalMs: cameraConfig.save_interval_ms,
                                saveOnChangeOnly: cameraConfig.save_on_change_only,
                            });
                        },
                        onError: (err) => {
                            console.error("[ERROR]", err);
                            if (statusEl) statusEl.textContent = "Camera error";
                            if (faceIndicator) {
                                faceIndicator.style.background = "#ef4444";
                                faceIndicator.classList.add("pulse");
                            }
                        }
                    });
                    try {
                        showLoader();
                        await ensureBackend(); 
                        await window.faceManagerInstance.init();
                        window.isFaceReady = true;
                        window.faceManagerInstance.start();
                        hideLoader();
                        return true;
                    } catch (err) {
                        console.error("[ERROR] Init failed:", err);
                        hasInitFailed = true;
                        if (statusEl) statusEl.textContent = "Failed to initialize camera";
                        hideLoader();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Camera Access Needed',
                            html: `Please allow camera access to continue.<br>`,
                            cancelButtonText: 'Close',
                            confirmButtonText: 'Refresh',
                            showCancelButton: true,
                            allowOutsideClick: false,
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) location.reload();
                        });
                        return false;
                    }
                }

                async function syncCameraState() {
                    if (hasInitFailed) return;
                    if (isCameraEnabled()) {
                        if (isCameraRunning || isCameraStarting) return;
                        if (retryCount >= maxRetry) {
                            console.warn("Max retry reached.");
                            hasInitFailed = true;
                            setCameraDisabledState();
                            return;
                        }
                        isCameraStarting = true;
                        retryCount++;
                        const initialized = await initCameraFeatures();
                        isCameraStarting = false;

                        if (initialized) {
                            isCameraRunning = true;
                            retryCount = 0;
                            if (!isCameraEnabled()) {
                                stopFaceManager();
                                setCameraDisabledState();
                            }
                        }
                        return;
                    }

                    if (isCameraRunning) stopFaceManager();
                    setCameraDisabledState();
                }

                document.addEventListener('DOMContentLoaded', async function() {
                    const tombolSelesai = document.getElementById("tombolSelesai");
                    if (!isCameraEnabled()) {
                        startTimer();
                    } else {
                        await syncCameraState();
                        const waitLoader = setInterval(() => {
                            if (loader.classList.contains("d-none")) {
                                clearInterval(waitLoader);
                                startTimer();
                            }
                        }, 100);
                    }
                    cameraWatcherInterval = setInterval(syncCameraState, 5000);
                    window.addEventListener("storage", syncCameraState);
                    tombolSelesai.addEventListener("click", () => {
                        Swal.fire({
                            title: 'Finish?',
                            text: 'Are you sure you want to end the reading session?',
                            icon: 'question',
                            showCancelButton: true,
                            cancelButtonText: 'Cancel',
                            confirmButtonText: 'Finish',
                            allowOutsideClick: false,
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                clearInterval(timerInterval);
                                clearInterval(cameraWatcherInterval);
                                stopFaceManager();

                                const statusEl = document.getElementById("statusText");
                                if (statusEl) statusEl.textContent = "Finished";

                                Swal.fire({
                                    title: 'Success!',
                                    text: 'The reading session has been completed',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                setTimeout(() => {
                                    window.location.href = base_url + "peserta/ujian";
                                }, 1500);
                            }
                        });
                    });
                    window.addEventListener("beforeunload", () => {
                        clearInterval(timerInterval);
                        clearInterval(cameraWatcherInterval);
                        stopFaceManager();
                    });
                });
            </script>
        @endpush
    @endif
@endsection
