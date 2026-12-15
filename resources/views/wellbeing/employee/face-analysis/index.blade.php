@extends('wellbeing.layouts.employee')

@section('title', 'Face Analysis')
@section('page-title', 'Wellbeing Check-in')

@section('content')



    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Optional reflection
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            A little more insight, if you wish.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            You can optionally use facial expression analysis as an additional
            input for your wellbeing reflection.
        </p>
    </section>


    {{-- PROGRESS --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-5 sm:p-6 mb-6">

        <div class="flex items-center justify-between mb-3">
            <div>
                <p class="text-xs font-semibold text-[#263B32]">
                    Your check-in progress
                </p>
                <p class="text-[11px] text-[#929B93] mt-1">
                    Step 3 of 4
                </p>
            </div>

            <span class="text-xs font-semibold text-[#64866B]">75%</span>
        </div>

        <div class="w-full h-1.5 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-3/4 h-full bg-[#78947B] rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 mt-4 gap-2">
            <div class="text-[10px] text-[#78947B]">Daily Mood</div>
            <div class="text-[10px] text-[#78947B]">Assessment</div>
            <div class="text-[10px] font-semibold text-[#587A60]">Face Analysis</div>
            <div class="text-[10px] text-[#A0A9A1] text-right">Result</div>
        </div>

    </section>


    {{-- FACE ANALYSIS CARD --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-8">

        <div class="flex items-start justify-between gap-4 mb-6">

            <div>
                <h2 class="text-base font-semibold text-[#263B32]">
                    Facial Expression Analysis
                </h2>

                <p class="text-xs text-[#929B93] mt-2 leading-relaxed">
                    This optional feature can provide additional expression
                    information during your wellbeing check-in.
                </p>
            </div>

            <span class="shrink-0 rounded-full bg-[#EDF3EC] px-3 py-1.5 text-[10px] font-semibold text-[#587A60]">
                Optional
            </span>

        </div>



        {{-- CAMERA PREVIEW --}}
        <div class="relative overflow-hidden rounded-2xl bg-[#263B32] border border-[#E5EAE4]">

            <div class="aspect-video relative flex items-center justify-center">

                {{-- LIVE VIDEO --}}
                <video id="cameraPreview" autoplay muted playsinline
                    class="hidden absolute inset-0 w-full h-full object-cover">
                </video>

                <canvas id="faceOverlay" class="hidden absolute inset-0 w-full h-full pointer-events-none">
                </canvas>

                {{-- CAMERA PLACEHOLDER --}}
                <div id="cameraPlaceholder" class="flex flex-col items-center justify-center text-center px-5">

                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-4">
                        <span class="text-3xl text-[#B9D4BD]">◎</span>
                    </div>

                    <h3 class="text-sm font-semibold text-white">
                        Camera preview
                    </h3>

                    <p class="text-[11px] text-[#C5D1C7] mt-2 max-w-xs leading-relaxed">
                        Enable your camera to start the live preview.
                    </p>

                </div>

                {{-- CAMERA STATUS --}}
                <div class="absolute top-4 left-4 flex items-center gap-2 rounded-full bg-black/40 px-3 py-1.5">
                    <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-gray-400"></span>

                    <span id="cameraStatus" class="text-[10px] font-medium text-white">
                        Camera inactive
                    </span>
                </div>

                <!-- FACE DETECTION STATUS -->
                <div id="faceDetectionStatus"
                    class="absolute top-4 right-4 flex items-center gap-2 rounded-full bg-black/50 px-3 py-1.5">

                    <span id="faceDetectionDot" class="w-2 h-2 rounded-full bg-gray-400"></span>

                    <span id="faceDetectionText" class="text-[10px] font-medium text-white">
                        Waiting for camera
                    </span>
                </div>

            </div>

            <!-- EXPRESSION RESULT -->
            <div class="bg-[#F7F9F6] px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#89948B]">
                        Detected Expression
                    </p>

                    <p id="expressionResult" class="text-sm font-semibold text-[#263B32] mt-1">
                        Waiting for detection
                    </p>
                </div>

                <span id="expressionConfidence" class="text-xs font-medium text-[#78947B]">
                    --
                </span>
            </div>

            {{-- CAMERA CONTROLS --}}
            <div class="bg-white p-4 flex flex-col sm:flex-row items-center justify-between gap-3">

                <p id="cameraMessage" class="text-[11px] text-[#89948B] text-center sm:text-left">
                    Your camera has not been activated.
                </p>

                <div class="flex items-center gap-2">

                    <button type="button" id="startCamera"
                        class="rounded-xl bg-[#426B53] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#345640] transition">
                        Enable Camera
                    </button>

                    <button type="button" id="stopCamera" disabled
                        class="rounded-xl border border-[#E5EAE4] px-5 py-2.5 text-xs font-semibold text-[#89948B] hover:bg-[#F7F9F6] transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Stop Camera
                    </button>

                </div>

            </div>

        </div>



        {{-- PRIVACY INFORMATION --}}
        <div class="mt-6 rounded-xl bg-[#F7F9F6] p-5">

            <div class="flex items-center gap-2 mb-3">
                <span class="text-[#587A60]">♧</span>

                <h3 class="text-xs font-semibold text-[#34443A]">
                    Your privacy matters
                </h3>
            </div>

            <ul class="space-y-2.5 text-[11px] text-[#7D897F] leading-relaxed">

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Camera access requires your explicit permission.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Facial images are processed locally in your browser and are not uploaded or stored.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Only permitted expression analysis metadata may be submitted to the system.</span>
                </li>

                <li class="flex items-start gap-2">
                    <span class="text-[#78947B]">✓</span>
                    <span>Your individual analysis is not accessible to your HR team.</span>
                </li>

            </ul>

        </div>


        {{-- CONSENT --}}
        <form action="{{ route('employee.face-analysis.store', ['checkin' => 1]) }}" method="POST">
            @csrf

            <label class="flex items-start gap-3 mt-6 cursor-pointer">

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

                <a href="{{ route('employee.recommendation') }}"
                    class="text-xs font-medium text-[#89948B] hover:text-[#263B32] transition">
                    Skip face analysis →
                </a>

                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-3 rounded-xl bg-[#426B53] px-6 py-3.5 text-xs font-semibold text-white hover:bg-[#345640] transition shadow-sm">

                    Continue with face analysis
                    <span class="text-base">→</span>

                </button>

            </div>

        </form>

    </section>



@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const video = document.getElementById('cameraPreview');
        const placeholder = document.getElementById('cameraPlaceholder');

        const startButton = document.getElementById('startCamera');
        const stopButton = document.getElementById('stopCamera');

        const statusText = document.getElementById('cameraStatus');
        const statusDot = document.getElementById('cameraStatusDot');
        const message = document.getElementById('cameraMessage');

        let cameraStream = null;
        let detectionActive = false;
        let detectionTimer = null;


        let expressionHistory = [];
        const EXPRESSION_HISTORY_LIMIT = 5;

        const faceOverlay = document.getElementById('faceOverlay');
        const faceContext = faceOverlay.getContext('2d');

        function drawFaceBox(detection) {
            faceOverlay.width = video.videoWidth;
            faceOverlay.height = video.videoHeight;

            faceContext.clearRect(
                0, 0,
                faceOverlay.width,
                faceOverlay.height
            );

            if (!detection) return;

            const box = detection.box;

            faceContext.strokeStyle = '#22C55E';
            faceContext.lineWidth = 4;

            faceContext.strokeRect(
                box.x,
                box.y,
                box.width,
                box.height
            );
        }

        function updateStatus(status, color, description) {
            statusText.textContent = status;
            statusDot.className = 'w-2 h-2 rounded-full ' + color;
            message.textContent = description;
        }

        async function startCamera() {

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                updateStatus(
                    'Camera unavailable',
                    'bg-red-400',
                    'Please open this application using HTTPS or localhost to enable your camera.'
                );

                startButton.disabled = false;
                return;
            }

            try {

                startButton.disabled = true;

                updateStatus(
                    'Requesting permission',
                    'bg-yellow-400',
                    'Please allow camera access in your browser.'
                );

                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: {
                            ideal: 1280
                        },
                        height: {
                            ideal: 720
                        }
                    },
                    audio: false
                });

                video.srcObject = cameraStream;

                await video.play();

                const modelLoaded = await faceModelReady;

                if (modelLoaded) {
                    startFaceDetection();
                }
                video.classList.remove('hidden');
                placeholder.classList.add('hidden');
                faceOverlay.classList.remove('hidden');

                startButton.classList.add('hidden');
                stopButton.disabled = false;

                updateStatus(
                    'Camera active',
                    'bg-green-400',
                    'Your camera is active. Video is processed locally in this browser.'
                );

            } catch (error) {

                console.error('Camera error:', error);

                let errorMessage = 'Unable to access your camera.';

                if (error.name === 'NotAllowedError') {
                    errorMessage = 'Camera permission was denied. Please allow camera access.';
                } else if (error.name === 'NotFoundError') {
                    errorMessage = 'No camera device was found.';
                } else if (error.name === 'NotReadableError') {
                    errorMessage = 'Camera is being used by another application.';
                }

                updateStatus(
                    'Camera unavailable',
                    'bg-red-400',
                    errorMessage
                );

                startButton.disabled = false;
            }
        }

        function stopCamera() {

            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }

            video.srcObject = null;

            video.classList.add('hidden');
            placeholder.classList.remove('hidden');

            startButton.classList.remove('hidden');
            startButton.disabled = false;

            faceOverlay.classList.add('hidden');
            faceContext.clearRect(
                0, 0,
                faceOverlay.width,
                faceOverlay.height
            );
            expressionHistory = [];
            updateExpressionDisplay(null);
            stopButton.disabled = true;
            stopFaceDetection();
            updateStatus(
                'Camera inactive',
                'bg-gray-400',
                'Your camera has been turned off.'
            );
        }

        async function loadFaceDetectionModel() {
            try {
                // Load face detector
                await faceapi.nets.tinyFaceDetector.loadFromUri(
                    '/models/face-api'
                );

                console.log('Tiny Face Detector berhasil dimuat');

                // Load expression recognition model
                await faceapi.nets.faceExpressionNet.loadFromUri(
                    '/models'
                );

                console.log('Face Expression Model berhasil dimuat');

                return true;

            } catch (error) {
                console.error('Gagal memuat model:', error);
                return false;
            }
        }

        const faceModelReady = loadFaceDetectionModel();

        function updateFaceStatus(detected, score = null) {
            const dot = document.getElementById('faceDetectionDot');
            const text = document.getElementById('faceDetectionText');

            if (detected) {
                dot.className = 'w-2 h-2 rounded-full bg-green-400';
                text.textContent = 'Face detected';
            } else {
                dot.className = 'w-2 h-2 rounded-full bg-yellow-400';
                text.textContent = 'No face detected';
            }
        }
        async function detectFace() {
            if (!detectionActive) return;

            try {
                const modelLoaded = await faceModelReady;

                if (!modelLoaded || !detectionActive) return;

                if (video.readyState >= 2) {
                    const result = await faceapi
                        .detectSingleFace(
                            video,
                            new faceapi.TinyFaceDetectorOptions({
                                inputSize: 416,
                                scoreThreshold: 0.3
                            })
                        )
                        .withFaceExpressions();

                    if (result) {
                        // Face detection
                        updateFaceStatus(true, result.detection.score);
                        drawFaceBox(result.detection);

                        // Expression recognition
                        const stableExpression = stabilizeExpression(
                            result.expressions
                        );

                        updateExpressionDisplay(stableExpression);

                        if (stableExpression) {
                            console.log(
                                'Ekspresi stabil:',
                                stableExpression.name,
                                'Confidence:',
                                stableExpression.score
                            );
                        }

                    } else {
                        updateFaceStatus(false);
                        drawFaceBox(null);
                        console.log('Wajah tidak terdeteksi');
                        expressionHistory = [];
                        updateExpressionDisplay(null);
                    }
                }

            } catch (error) {
                console.error('Face detection error:', error);
            }

            if (detectionActive) {
                detectionTimer = setTimeout(detectFace, 500);
            }
        }

        function startFaceDetection() {
            if (detectionActive) return;

            detectionActive = true;
            detectFace();
        }

        function stopFaceDetection() {
            detectionActive = false;

            if (detectionTimer) {
                clearTimeout(detectionTimer);
                detectionTimer = null;
            }

            updateFaceStatus(false);
            document.getElementById('faceDetectionText').textContent =
                'Detection stopped';
        }



        function stabilizeExpression(expressions) {
            const dominant = Object.entries(expressions)
                .sort((a, b) => b[1] - a[1])[0];

            expressionHistory.push({
                name: dominant[0],
                score: dominant[1]
            });

            if (expressionHistory.length > EXPRESSION_HISTORY_LIMIT) {
                expressionHistory.shift();
            }

            const counts = {};

            expressionHistory.forEach(item => {
                counts[item.name] = (counts[item.name] || 0) + 1;
            });

            const stableExpression = Object.entries(counts)
                .sort((a, b) => b[1] - a[1])[0];

            // Tunggu minimal 3 hasil sebelum menampilkan ekspresi.
            if (stableExpression[1] < 3) {
                return null;
            }

            const matchingResults = expressionHistory.filter(
                item => item.name === stableExpression[0]
            );

            const averageConfidence = matchingResults.reduce(
                (total, item) => total + item.score, 0
            ) / matchingResults.length;

            return {
                name: stableExpression[0],
                score: averageConfidence
            };
        }

        function updateExpressionDisplay(result) {
            const expressionText = document.getElementById('expressionResult');
            const confidenceText = document.getElementById('expressionConfidence');

            if (!result) {
                expressionText.textContent = 'Analyzing...';
                confidenceText.textContent = '--';
                return;
            }

            const expressionNames = {
                neutral: 'Neutral',
                happy: 'Happy',
                sad: 'Sad',
                angry: 'Angry',
                fearful: 'Fearful',
                disgusted: 'Disgusted',
                surprised: 'Surprised'
            };

            expressionText.textContent =
                expressionNames[result.name] || result.name;

            confidenceText.textContent =
                `${(result.score * 100).toFixed(1)}%`;
        }

        startButton.addEventListener('click', startCamera);
        stopButton.addEventListener('click', stopCamera);

        // Stop camera when leaving the page.
        window.addEventListener('pagehide', stopCamera);

    });
</script>
