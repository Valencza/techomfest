@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Reading Session</h5>
        </div>

        <div class="card-body">
            <div class="text-center mb-4">
                <h6 class="mb-2">Timer</h6>
                <h4 id="timer">00:00</h4>
                <small class="text-muted">Waktu maksimal 10 menit</small>
            </div>

            {{-- <hr class="my-4"> --}}

            <div id="emotionSection" class="text-center">
                {{-- <h6 class="mb-2">Emotion Monitoring</h6> --}}
                <video id="faceVideo" width="320" height="240" autoplay muted playsinline
                    style="border-radius:10px; background:#000; transform: scaleX(-1);">
                </video>
                <div class="mt-2">
                    <small>Status: <span id="statusText">Initializing...</span></small><br>
                    <small>Expression: <span id="dominantText">-</span></small><br>
                    <small>Confidence: <span id="confidenceText">-</span></small>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="button" id="tombolSelesai" class="btn btn-outline-primary">
                    Finish
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@2.4.0/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script> --}}

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.22.0/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>

    <script>
        const base_url = "{{ url('/') }}/";
        const idSiswa = {{ $idSiswa }};
        const session = {{ $session }};

        const ExpressionLogger = {
            lastSavedAt: 0,

            async save({
                baseUrl,
                session,
                expression,
                confidence,
                timer,
                argumen = 0,
                minIntervalMs = 0
            }) {
                const now = Date.now();

                if (minIntervalMs > 0 && now - this.lastSavedAt < minIntervalMs) {
                    return;
                }

                this.lastSavedAt = now;

                try {
                    const response = await fetch(`${baseUrl}peserta/reading/saveLogExpression`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            session: session,
                            expression,
                            confidence,
                            timer,
                            argumen
                        })
                    });

                    const result = await response.json();
                } catch (error) {}
            }
        };
    </script>

    <script type="module">
        import FaceExpressionManager from "/assets/js/face/FaceExpressionManager.js";

        function waitForFaceApi() {
            return new Promise((resolve) => {
                const check = () => window.faceapi ? resolve() : setTimeout(check, 50);
                check();
            });
        }

        let totalSeconds = 0;
        const maxSeconds = 10 * 60;
        let timerInterval = null;

        let latestExpression = null;
        let lastExpression = null;
        let lastSavedTime = 0;

        function formatTime(seconds) {
            const minutes = String(Math.floor(seconds / 60)).padStart(2, '0');
            const secs = String(seconds % 60).padStart(2, '0');
            return `${minutes}:${secs}`;
        }

        function startTimer() {
            const timerEl = document.getElementById('timer');

            timerInterval = setInterval(() => {
                totalSeconds++;
                timerEl.textContent = formatTime(totalSeconds);

                if (totalSeconds >= maxSeconds) {
                    clearInterval(timerInterval);

                    if (window.faceManagerInstance) {
                        window.faceManagerInstance.stop();
                    }

                    document.getElementById('statusText').textContent = 'Finished';
                    Swal.fire({
                        title: 'Time\'s Up!',
                        text: 'Your reading session has ended.',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(() => {
                        window.location.href = base_url + "peserta/ujian";
                    });
                }
            }, 1000);
        }

        document.addEventListener('DOMContentLoaded', async function() {
            // document.getElementById("emotionSection").style.display = "none";
            await waitForFaceApi();

            const video = document.getElementById("faceVideo");
            const statusEl = document.getElementById("statusText");
            const dominantEl = document.getElementById("dominantText");
            const confidenceEl = document.getElementById("confidenceText");
            const tombolSelesai = document.getElementById("tombolSelesai");

            window.isFaceReady = false;

            window.faceManagerInstance = new FaceExpressionManager({
                videoElement: video,
                modelPath: "/models",
                expressionModelPath: "/models/vgg/model.json",
                intervalMs: 1000,
                detectorOptions: {
                    inputSize: 320,
                    scoreThreshold: 0.5,
                    minConfidenceToAccept: 0.6,
                },
                onResult: (res) => {
                    if (!window.isFaceReady) return;
                    if (!res) {
                        statusEl.textContent = "No face detected";
                        dominantEl.textContent = "-";
                        confidenceEl.textContent = "-";
                        return;
                    }

                    latestExpression = res;
                    statusEl.textContent = "Monitoring";
                    dominantEl.textContent = res.dominant;
                    confidenceEl.textContent = (res.confidence * 100).toFixed(1) + "%";

                    const now = Date.now();
                    const isChanged = res.dominant !== lastExpression;
                    const isInterval = now - lastSavedTime >= 3000;

                    if (isChanged || isInterval) {
                        lastExpression = res.dominant;
                        lastSavedTime = now;
                        ExpressionLogger.save({
                            baseUrl: base_url,
                            expression: res.dominant,
                            confidence: res.confidence,
                            timer: document.getElementById('timer').textContent || '00:00',
                            session: session,
                            argumen: 0,
                            minIntervalMs: 3000
                        });
                    }
                },
                onError: (err) => {
                    console.error("[ERROR]", err);
                    statusEl.textContent = "Camera Error";
                }
            });

            try {
                await window.faceManagerInstance.init();
                window.isFaceReady = true;
                window.faceManagerInstance.start();

                startTimer();
            } catch (err) {
                console.error("[ERROR] Init failed:", err);
                statusEl.textContent = "Initialization Failed";
            }

            tombolSelesai.addEventListener("click", () => {
                Swal.fire({
                    title: 'Finish?',
                    text: 'Are you sure you want to end the reading session?',
                    icon: 'question',
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: 'Finish',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {

                        clearInterval(timerInterval);

                        if (window.faceManagerInstance) {
                            window.faceManagerInstance.stop();
                        }

                        statusEl.textContent = "Finished";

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

                if (window.faceManagerInstance) {
                    window.faceManagerInstance.stop();
                }
            });
        });
    </script>
@endpush
