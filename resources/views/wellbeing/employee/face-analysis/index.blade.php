@extends('wellbeing.layouts.employee')

@section('title', 'Face Analysis')
@section('page-title', 'Wellbeing Check-in')

@section('content')

    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-700"></span>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-800">
                Refleksi Opsional
            </p>
        </div>

        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#263B32]">
            Tambahkan informasi lebih lanjut jika Anda berkenan.
        </h1>

        <p class="text-sm text-[#89948B] mt-3 leading-relaxed max-w-2xl">
            You can optionally use facial expression analysis as an additional
            input for your wellbeing reflection.
        </p>
    </section>


    {{-- PROGRESS --}}
    <section class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-6 mb-6 shadow-sm">

        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <p class="text-sm font-semibold text-[#263B32]">
                    Progres pemeriksaan kondisi Anda
                </p>
                <p class="text-xs text-[#929B93] mt-1.5">
                    Langkah 3 dari 4 · Analisis Wajah
                </p>
            </div>

            <div class="flex flex-col items-end">
                <span class="text-lg font-semibold text-emerald-800">75%</span>
                <span class="text-[10px] text-[#929B93]">Selesai</span>
            </div>
        </div>

        <div class="w-full h-2 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-3/4 h-full bg-emerald-800 rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 gap-2 mt-5">
            <div class="min-w-0 text-[10px] sm:text-xs text-emerald-800">Suasana Hati Harian</div>
            <div class="min-w-0 text-[10px] sm:text-xs text-emerald-800">Penilaian</div>
            <div class="min-w-0 text-[10px] sm:text-xs font-semibold text-emerald-800">Analisis Wajah</div>
            <div class="min-w-0 text-[10px] sm:text-xs text-[#A0A9A1] text-right">Hasil</div>
        </div>
    </section>


    {{-- FACE ANALYSIS CARD --}}
    <section class="bg-white border border-[#E5EBE4] rounded-2xl p-5 sm:p-8 shadow-sm">

        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg sm:text-xl font-semibold text-[#263B32]">
                    Analisis Ekspresi Wajah
                </h2>

                <p class="text-xs sm:text-sm text-[#929B93] mt-2 leading-relaxed">
                    This optional feature can provide additional expression
                    information during your wellbeing check-in.
                </p>
            </div>

            <span
                class="shrink-0 shrink-0 rounded-full bg-[#EAF1E9] border border-[#DDE8DB] px-3 py-1.5 text-[10px] font-semibold text-emerald-800">
                Optional
            </span>
        </div>
        {{-- CAMERA PREVIEW --}}
        <div class="relative overflow-hidden rounded-2xl bg-[#263B32] border border-[#DDE6DC] shadow-sm">

            <div class="aspect-video min-h-[220px] sm:min-h-[320px] relative flex items-center justify-center">

                {{-- LIVE VIDEO --}}
                <video id="cameraPreview" autoplay muted playsinline
                    class="hidden absolute inset-0 w-full h-full object-cover">
                </video>

                <canvas id="faceOverlay" class="hidden absolute inset-0 w-full h-full pointer-events-none">
                </canvas>

                {{-- CAMERA PLACEHOLDER --}}
                <div id="cameraPlaceholder" class="flex flex-col items-center justify-center text-center px-5">

                    <div
                        class="w-16 h-16 rounded-2xl bg-white/10 ring-1 ring-white/10 flex items-center justify-center mb-4">
                        <span class="text-3xl text-[#B9D4BD]">◎</span>
                    </div>

                    <h3 class="text-sm font-semibold text-white">
                        Pratinjau Kamera
                    </h3>

                    <p class="text-[11px] text-[#C5D1C7] mt-2 max-w-xs leading-relaxed">
                        Aktifkan kamera untuk memulai pratinjau langsung.
                    </p>

                </div>

                {{-- CAMERA STATUS --}}
                <div class="absolute top-4 left-4 flex items-center gap-2 rounded-full bg-black/40 px-3 py-1.5">
                    <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-gray-400"></span>

                    <span id="cameraStatus" class="text-[10px] font-medium text-white">
                        Kamera tidak aktif
                    </span>
                </div>

                <!-- FACE DETECTION STATUS -->
                <div id="faceDetectionStatus"
                    class="absolute top-4 right-4 flex items-center gap-2 rounded-full bg-black/50 px-3 py-1.5">

                    <span id="faceDetectionDot" class="w-2 h-2 rounded-full bg-gray-400"></span>

                    <span id="faceDetectionText" class="text-[10px] font-medium text-white">
                        Menunggu kamera
                    </span>
                </div>

            </div>

            <!-- EXPRESSION RESULT -->
            <div class="bg-[#F6F8F5] border-t border-[#E5EBE4] px-4 py-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#89948B]">
                        Ekspresi Terdeteksi
                    </p>

                    <p id="expressionResult" class="text-sm font-semibold text-[#263B32] mt-1">
                        Menunggu deteksi
                    </p>

                    <p id="expressionLastDetected" class="text-[10px] text-[#89948B] mt-1">
                        Deteksi terakhir: --
                    </p>
                </div>

                <span id="expressionConfidence" class="text-xs font-medium text-[#78947B]">
                    --
                </span>
            </div>

            {{-- CAMERA CONTROLS --}}
            <div class="bg-white p-4 sm:p-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">

                <p id="cameraMessage" class="text-[11px] text-[#89948B] text-center sm:text-left">
                    Kamera Anda belum diaktifkan.
                </p>

                <div class="flex items-center gap-2">

                    <button type="button" id="startCamera"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white hover:bg-emerald-900 active:scale-[0.98] transition-all shadow-sm">
                        Aktifkan Kamera
                    </button>

                    <button type="button" id="stopCamera" disabled
                        class="inline-flex items-center justify-center rounded-xl border border-[#DDE5DC] bg-white px-5 py-3 text-xs font-semibold text-[#647368] hover:bg-[#F6F8F5] hover:border-[#C8D6C7] transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Hentikan Kamera
                    </button>
                </div>
            </div>
        </div>

        {{-- PRIVACY INFORMATION --}}
        <div class="mt-6 rounded-xl bg-[#F6F8F5] border border-[#E5EBE4] p-5 sm:p-6">

            <div class="flex items-center gap-2 mb-3">
                <span class="text-[#587A60]">♧</span>

                <h3 class="text-xs font-semibold text-[#34443A]">
                    Privasi Anda penting
                </h3>
            </div>

            <ul class="space-y-2.5 text-[11px] text-[#7D897F] leading-relaxed">

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Akses kamera memerlukan izin langsung dari Anda.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Citra wajah diproses secara lokal di peramban Anda dan tidak diunggah maupun disimpan.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Hanya metadata analisis ekspresi yang diizinkan yang dapat dikirimkan ke sistem.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Hasil analisis pribadi Anda tidak dapat diakses oleh tim SDM.</span>
                </li>
            </ul>
        </div>

        {{-- CONSENT --}}
        <form action="{{ route('wellbeing.employee.face-analysis.store', ['checkin' => $checkin->id]) }}" method="POST">
            @csrf

            <label class="flex items-start gap-3 mt-6 cursor-pointer rounded-xl border border-[#E5EBE4] bg-[#FAFBF9] p-4">

                <input type="checkbox" name="camera_consent" value="1"
                    class="mt-0.5 w-4 h-4 rounded border-[#CBD5CB] text-[#426B53] focus:ring-[#78947B]">

                <span class="text-[11px] text-[#718078] leading-relaxed">
                    I voluntarily agree to use facial expression analysis
                    for this wellbeing check-in. I understand that this
                    feature is optional.
                </span>

            </label>

            {{-- ACTIONS --}}
            <div
                class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 mt-8 pt-6 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.employee.recommendation') }}"
                    class="inline-flex items-center gap-2 text-xs font-medium text-[#89948B] hover:text-emerald-800 transition py-2">

                    Lewati analisis wajah

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>

                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-3 rounded-xl bg-emerald-800 px-6 py-3.5 text-xs font-semibold text-white hover:bg-emerald-900 active:scale-[0.98] transition-all shadow-sm shadow-emerald-900/10">

                    Lanjutkan dengan analisis wajah

                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </button>
            </div>

            <input type="hidden" name="dominant_expression" id="dominantExpression">
            <input type="hidden" name="confidence" id="faceConfidence">
            <input type="hidden" name="detected_at" id="detectedAt">
            <input type="hidden" name="expression_scores" id="expressionScores">
            <input type="hidden" name="sample_count" id="sampleCount">
        </form>
    </section>
@endsection




<script type="module">
    import FaceExpressionManager from "/assets/js/face/FaceExpressionManager.js";
    import {
        ensureFaceBackend
    } from "/assets/js/face/face-config.js";

    document.addEventListener("DOMContentLoaded", () => {
        // ==========================================
        // 1. ELEMENT REFERENCES
        // ==========================================

        const video = document.getElementById("cameraPreview");
        const placeholder = document.getElementById("cameraPlaceholder");

        const startButton = document.getElementById("startCamera");
        const stopButton = document.getElementById("stopCamera");

        const statusText = document.getElementById("cameraStatus");
        const statusDot = document.getElementById("cameraStatusDot");
        const message = document.getElementById("cameraMessage");

        const faceOverlay = document.getElementById("faceOverlay");
        const faceContext = faceOverlay.getContext("2d");

        const expressionLastDetected =
            document.getElementById("expressionLastDetected");

        const faceForm = document.querySelector(
            'form[action*="face-analysis"]'
        );

        // ==========================================
        // 2. STATE
        // ==========================================

        let manager = null;

        let expressionHistory = [];
        const EXPRESSION_HISTORY_LIMIT = 5;

        let lastStableExpression = null;
        let lastDetectedAt = null;

        let faceCurrentlyDetected = false;
        let currentSessionExpression = null;

        // ==========================================
        // 3. STATUS
        // ==========================================

        function updateStatus(status, color, description) {
            statusText.textContent = status;
            statusDot.className = "w-2 h-2 rounded-full " + color;
            message.textContent = description;
        }

        function updateFaceStatus(detected) {
            const dot = document.getElementById("faceDetectionDot");
            const text = document.getElementById("faceDetectionText");

            if (detected) {
                dot.className = "w-2 h-2 rounded-full bg-green-400";
                text.textContent = "Wajah terdeteksi";
            } else {
                dot.className = "w-2 h-2 rounded-full bg-yellow-400";
                text.textContent = "Wajah tidak terdeteksi";
            }
        }

        // ==========================================
        // 4. FACE BOX
        // ==========================================

        function drawFaceBox(box) {
            faceOverlay.width = video.videoWidth;
            faceOverlay.height = video.videoHeight;

            faceContext.clearRect(
                0,
                0,
                faceOverlay.width,
                faceOverlay.height
            );

            if (!box) return;

            faceContext.strokeStyle = "#22C55E";
            faceContext.lineWidth = 4;

            faceContext.strokeRect(
                box.x,
                box.y,
                box.width,
                box.height
            );
        }

        // ==========================================
        // 5. EXPRESSION STABILIZATION
        // ==========================================

        function stabilizeExpression(expressions) {
            if (!expressions) return null;

            const entries = Object.entries(expressions);

            if (!entries.length) return null;

            const dominant = entries.sort(
                (a, b) => b[1] - a[1]
            )[0];

            expressionHistory.push({
                name: dominant[0],
                score: dominant[1],
                scores: {
                    ...expressions
                }
            });

            if (expressionHistory.length > EXPRESSION_HISTORY_LIMIT) {
                expressionHistory.shift();
            }

            const counts = {};

            expressionHistory.forEach(item => {
                counts[item.name] = (counts[item.name] || 0) + 1;
            });

            const stableExpression = Object.entries(counts).sort(
                (a, b) => b[1] - a[1]
            )[0];

            // Minimal tiga prediksi dengan ekspresi dominan sama.
            if (!stableExpression || stableExpression[1] < 3) {
                return null;
            }

            const matchingResults = expressionHistory.filter(
                item => item.name === stableExpression[0]
            );

            const averageConfidence = matchingResults.reduce(
                (total, item) => total + item.score,
                0
            ) / matchingResults.length;

            // Rata-rata tujuh skor ekspresi dari sampel yang cocok.
            const labels = Object.keys(expressions);
            const averageScores = {};

            labels.forEach(label => {
                averageScores[label] =
                    matchingResults.reduce(
                        (total, item) => total + (item.scores[label] || 0),
                        0
                    ) / matchingResults.length;
            });

            return {
                name: stableExpression[0],
                score: averageConfidence,
                scores: averageScores,
                sample_count: matchingResults.length
            };
        }

        // ==========================================
        // 6. EXPRESSION DISPLAY
        // ==========================================

        function updateExpressionDisplay(result) {
            const expressionText =
                document.getElementById("expressionResult");

            const confidenceText =
                document.getElementById("expressionConfidence");

            if (!result) {
                expressionText.textContent = "Analyzing...";
                confidenceText.textContent = "--";
                return;
            }

            const expressionNames = {
                neutral: "Neutral",
                happy: "Happy",
                sad: "Sad",
                angry: "Angry",
                fear: "Fearful",
                disgust: "Disgusted",
                surprise: "Surprised"
            };

            expressionText.textContent =
                expressionNames[result.name] || result.name;

            confidenceText.textContent =
                `${(result.score * 100).toFixed(1)}%`;
        }

        // ==========================================
        // 7. METADATA BUILDER
        // ==========================================

        function buildFaceAnalysisMetadata() {
            if (
                !faceCurrentlyDetected ||
                !currentSessionExpression ||
                !lastDetectedAt
            ) {
                return null;
            }

            return {
                expression: currentSessionExpression.name,
                confidence: Number(
                    currentSessionExpression.score.toFixed(4)
                ),
                detected_at: lastDetectedAt.toISOString(),
                expression_scores: currentSessionExpression.scores,
                sample_count: currentSessionExpression.sample_count,
                model: "VGG19 + TinyFaceDetector",
                analysis_type: "facial_expression"
            };
        }

        window.buildFaceAnalysisMetadata =
            buildFaceAnalysisMetadata;

        // ==========================================
        // 8. HANDLE VGG19 RESULT
        // ==========================================

        function handleDetectionResult(result) {
            if (!result) {
                faceCurrentlyDetected = false;
                currentSessionExpression = null;
                expressionHistory = [];

                updateFaceStatus(false);
                drawFaceBox(null);

                updateExpressionDisplay(lastStableExpression);
                return;
            }

            // Wajah terdeteksi, tetapi prediksi bisa saja
            // ditolak karena confidence terlalu rendah.
            faceCurrentlyDetected = true;

            updateFaceStatus(true);
            drawFaceBox(result.box);

            if (result.rejected || !result.dominant) {
                currentSessionExpression = null;
                expressionHistory = [];

                updateExpressionDisplay(lastStableExpression);
                return;
            }

            const stableExpression = stabilizeExpression(
                result.expressions
            );

            if (stableExpression) {
                lastStableExpression = stableExpression;
                currentSessionExpression = stableExpression;
                lastDetectedAt = new Date();

                expressionLastDetected.textContent =
                    "Last detected: " +
                    lastDetectedAt.toLocaleTimeString("id-ID", {
                        hour: "2-digit",
                        minute: "2-digit",
                        second: "2-digit"
                    });

                console.log(
                    "[Employee Face Analysis] Stable expression:",
                    stableExpression.name,
                    "Confidence:",
                    stableExpression.score,
                    "Samples:",
                    stableExpression.sample_count
                );
            }

            updateExpressionDisplay(lastStableExpression);
        }

        // ==========================================
        // 9. START CAMERA AND LOAD MODELS
        // ==========================================

        async function startCamera() {
            if (
                !navigator.mediaDevices ||
                !navigator.mediaDevices.getUserMedia
            ) {
                updateStatus(
                    "Kamera tidak tersedia",
                    "bg-red-400",
                    "Silakan buka aplikasi ini menggunakan HTTPS atau localhost."
                );

                startButton.disabled = false;
                return;
            }

            try {
                startButton.disabled = true;

                updateStatus(
                    "Requesting permission",
                    "bg-yellow-400",
                    "Silakan izinkan akses kamera melalui peramban Anda."
                );

                manager = new FaceExpressionManager({
                    videoElement: video,

                    modelPath: "/models/face-api",

                    // Gunakan MobileNetV2 Exp06.
                    detectorType: "vgg19",
                    expressionModelPath: "/models/vgg/model.json",

                    intervalMs: 500,

                    cameraConstraints: {
                        video: {
                            facingMode: "user",
                            width: {
                                ideal: 1280
                            },
                            height: {
                                ideal: 720
                            }
                        },
                        audio: false
                    },

                    detectorOptions: {
                        inputSize: 416,
                        scoreThreshold: 0.3,
                        minConfidenceToAccept: 0.3
                    },

                    onResult: handleDetectionResult,

                    onError: error => {
                        console.error(
                            "[Employee Face Analysis] Detection error:",
                            error
                        );
                    }
                });

                // 1. Nyalakan kamera terlebih dahulu.
                await manager.startCamera();

                video.classList.remove("hidden");
                placeholder.classList.add("hidden");
                faceOverlay.classList.remove("hidden");

                startButton.classList.add("hidden");
                stopButton.disabled = false;

                updateStatus(
                    "Kamera aktif",
                    "bg-yellow-400",
                    "Kamera aktif. Menyiapkan model analisis wajah..."
                );

                // 2. Siapkan backend TensorFlow.js.
                await ensureFaceBackend();

                // 3. Muat TinyFaceDetector dan VGG19.
                await manager.loadModels();

                // 4. Mulai deteksi setelah semua model siap.
                manager.start();

                updateStatus(
                    "Kamera aktif",
                    "bg-green-400",
                    "Analisis wajah berjalan secara lokal di peramban Anda."
                );

                console.log(
                    "[Employee Face Analysis] Camera and models ready."
                );

            } catch (error) {
                console.error(
                    "[Employee Face Analysis] Initialization error:",
                    error
                );

                if (manager) {
                    manager.stop();
                    manager = null;
                }

                video.srcObject = null;

                video.classList.add("hidden");
                placeholder.classList.remove("hidden");
                faceOverlay.classList.add("hidden");

                startButton.classList.remove("hidden");
                startButton.disabled = false;
                stopButton.disabled = true;

                updateStatus(
                    "Kamera tidak tersedia",
                    "bg-red-400",
                    error.message || "Tidak dapat memulai analisis wajah."
                );
            }
        }

        // ==========================================
        // 10. STOP CAMERA
        // ==========================================

        function stopCamera() {
            if (manager) {
                manager.stop();
                manager = null;
            }

            video.srcObject = null;

            video.classList.add("hidden");
            placeholder.classList.remove("hidden");

            startButton.classList.remove("hidden");
            startButton.disabled = false;

            faceOverlay.classList.add("hidden");

            faceContext.clearRect(
                0,
                0,
                faceOverlay.width,
                faceOverlay.height
            );

            expressionHistory = [];

            lastStableExpression = null;
            lastDetectedAt = null;

            faceCurrentlyDetected = false;
            currentSessionExpression = null;

            expressionLastDetected.textContent = "Deteksi terakhir: --";

            updateExpressionDisplay(null);
            updateFaceStatus(false);

            document.getElementById("faceDetectionText").textContent =
                "Detection stopped";

            stopButton.disabled = true;

            updateStatus(
                "Kamera tidak aktif",
                "bg-gray-400",
                "Kamera Anda telah dimatikan."
            );
        }

        // ==========================================
        // 11. FORM SUBMISSION
        // ==========================================

        faceForm.addEventListener("submit", function(event) {
            const consent = faceForm.querySelector(
                'input[name="camera_consent"]'
            );

            if (!consent.checked) {
                return;
            }

            const metadata = buildFaceAnalysisMetadata();

            if (!metadata) {
                event.preventDefault();

                alert(
                    "Pastikan wajah terdeteksi dan ekspresi berhasil dianalisis sebelum melanjutkan."
                );

                return;
            }

            document.getElementById("dominantExpression").value =
                metadata.expression;

            document.getElementById("faceConfidence").value =
                metadata.confidence;

            document.getElementById("detectedAt").value =
                metadata.detected_at;

            document.getElementById("expressionScores").value =
                JSON.stringify(metadata.expression_scores);

            document.getElementById("sampleCount").value =
                metadata.sample_count;
        });

        // ==========================================
        // 12. EVENT LISTENERS
        // ==========================================

        startButton.addEventListener("click", startCamera);
        stopButton.addEventListener("click", stopCamera);

        window.addEventListener("pagehide", stopCamera);
    });
</script>
