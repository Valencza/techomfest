@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/style_ujian/style_soal_scratch.css') }}">
@endpush

@section('content')
    <div id="globalLoader" class="loader-toast d-none">
        <div class="dot-pulse">
            <span></span><span></span><span></span>
        </div>
        Initializing camera & face detection...
    </div>
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-fluid flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-12 mb-md-0 mb-4">
                    <div class="card" id="cardSoal">
                        <div class="card-body">
                            <p class="fs-6 text-center" id="headerSoal"></p>
                            <div class="fs-4 text-center fw-bold" id="contentSoal"></div>

                        </div>
                    </div>

                    <div id="opsiSoal" class="py-0"></div>

                    <div class="d-flex justify-content-center align-items-center gap-1 fixed-bottom">
                        <a href="#" class="btn btn-outline-primary fw-bold disabled" id="tombolPrev"
                            onclick="return prev();"><i class='bx bxs-chevron-left'></i>{{ __('prev') }}</a>
                        <a href="#" class="btn btn-outline-primary fw-bold" id="tombolNext"
                            onclick="return next();">{{ __('next') }}<i class='bx bxs-chevron-right'></i></a>
                        <a href="#" class="btn btn-outline-primary fw-bold" id="tombolSelesai"
                            onclick="return selesai(true);">{{ __('finish') }}<i class='bx bxs-chevron-right'></i></a>
                    </div>
                    {{-- <div class="card mt-4 p-0">
                        <div class="card-body">
                        </div>
                        <div class="card-footer">
                        </div>
                    </div> --}}

                    {{-- <div class="card">
                        <div class="card-body"> --}}
                    {{-- <div id="inputJawab" class="row">
                        <div class="col-md-6">
                            <label for="warrant">WARRANT</label>
                            <div id="inputLeft_${idSoal}">
                            </div>
                            <button class="btn btn-primary mt-2"
                                onclick="addInput('inputLeft_${idSoal}','ground')">Add</button>
                        </div>
                        <div class="col-md-6">
                            <label for="claim">GROUND</label>
                            <div id="inputRight_${idSoal}">
                            </div>
                            <button class="btn btn-primary mt-2"
                                onclick="addInput('inputRight_${idSoal}','warrant')">Add</button>
                        </div>
                    </div> --}}
                    {{-- </br>
                        </div> --}}
                    {{-- </div> --}}
                </div>
            </div>
            {{-- video + indicator --}}
            <div class="text-center d-none">
                {{-- <h6 class="mb-2">Emotion Monitoring</h6> --}}
                <video id="faceVideo" width="320" height="240" autoplay muted
                    style="border-radius:10px; background:#000; transform: scaleX(-1);">
                </video>
                <input type="range" id="zoomControl" min="1" max="2" step="0.1" value="1">
                <div class="mt-2" id="faceDebugInfo">
                    <small>Status: <span id="statusText">Initializing...</span></small><br>
                    <small>Expression: <span id="dominantText">-</span></small><br>
                    <small>Confidence: <span id="confidenceText">-</span></small>
                </div>
            </div>
            <div id="buttonChat" onclick="toggleChat()" class=""
                style="position: fixed; bottom:20px; right:20px; background-color: #E7DB8F; font-size: 1.5em; width: 50px; height:50px; justify-content:center; border-radius:500%; cursor:pointer; align-items:center; display:flex">
                <i class='bx bxs-chat' style="font-size:1.4em"></i>
            </div>
            <div id="chatbox"
                style="display: none; position: fixed; bottom: 80px; right: 20px; width: 500px; background-color: #d9c985; border-radius: 20px; padding: 15px; font-family: Arial, sans-serif; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);">

                <!-- Header -->
                <div
                    style="font-weight: bold; text-align: center; font-size: 18px; padding-bottom: 5px; border-bottom: 1px solid black;">
                    Chat Super AI
                </div>

                <!-- Close Button -->
                <div onclick="toggleChat()"
                    style="position: absolute; top: 10px; right: 10px; background-color: black; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <i class='bx bx-x'></i>
                </div>

                <!-- Chat Box -->
                <div id="chat-content" style="max-height: 700px;  overflow-y: auto; padding: 10px;">
                </div>

                <!-- Chat Input -->
                <div
                    style="display: flex; align-items: center; padding: 10px; background: white; border-radius: 20px; margin-top: 10px;">
                    <input type="text" placeholder="Ketik Pertanyaan Anda" id="chat-input"
                        style="border: none; outline: none; flex: 1; padding: 10px; font-size: 14px; border-radius: 20px;">
                    <button class="sendMessage" style="border: none; font-size: 20px; margin-left: 5px;" type="submit"
                        id="sendMessage">
                        <i class='bx bx-send'></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Content wrapper -->
@endsection
@push('sidebar-bottom')
    <div class="px-3 pb-3 mt-auto">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="ps-1">Camera</span>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="cameraToggle">
            </div>
        </div>
        <div class="text-center justify-content-center mt-auto w-100 pt-2">
            <div id="faceAlert" class="alert alert-secondary text-center" style="border-radius: 0.75rem">
                Initializing camera...
            </div>
        </div>
    </div>
@endpush
@push('style')
    <style>
        .loader-toast {
            position: fixed;
            top: 20px;
            left: calc(50% + 130px);
            transform: translateX(-50%);
            display: inline-flex !important;
            align-items: center;
            gap: 10px;
            background: #fffff5;
            border: 1px solid #d6d0a8;
            border-radius: 999px;
            padding: 8px 18px 8px 14px;
            font-size: 13px;
            color: #7a7a5a;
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
            background: #a0a060;
            animation: dotPulse 1.2s ease-in-out infinite;
            box-shadow: 0 0 4px rgba(160, 160, 96, 0.6);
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

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
@endpush
@push('script')
    <!-- Main JS -->
    <script src="/assets/js/js_ujian/soal_scratch1.js?v={{ time() }}"></script>

    <script type="text/javascript">
        const base_url = "{{ url('/') }}/";
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";
        initialize(getLocalization);

        const soals = {!! json_encode($soals) !!};
        var soalAktif = 0;
        var totalSoal = soals.length;
        const idUjianPeserta = {{ $idUjianPeserta }};
        const idSiswa = {{ $idSiswa }};
        const adaptiveLearning = {{ $opsiAL ?? 0 }};
        let seconds = 0;
        let timerInterval;
        let openingSidebar = true;

        document.addEventListener('translationsLoaded', function() {
            buka(soalAktif);
        });

        function toggleChat() {
            const chatbox = document.getElementById('chatbox');
            chatbox.style.display = chatbox.style.display === 'none' ? 'block' : 'none';
        }

        function formatResponse(text) {
            // Hapus bagian <think>...</think>
            text = text.replace(/<think>[\s\S]*?<\/think>/g, "").trim();

            // Format teks dengan Markdown sederhana ke HTML
            text = text
                .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>") // **Bold** -> <strong>
                .replace(/\*(.*?)\*/g, "<em>$1</em>") // *Italic* -> <em>
                .replace(/\n\n/g, "<br><br>") // New line to <br><br>
                .replace(/^- (.*)$/gm, "<li>$1</li>") // Convert "- " to <li>
                .replace(/<li>(.*?)<\/li>/g, "<ul>$1</ul>"); // Wrap list items in <ul>

            return text;
        }

        $(document).ready(function() {
            // console.log('soal: ' + JSON.stringify(soals[soalAktif], null, 2));

            const llm = localStorage.getItem('viatMapLLM') ?? @json(optional($llm)->llm ?? 0);
            const buttonChat = $('#buttonChat');
            if (llm == 1) {
                buttonChat.show();
            } else {
                buttonChat.hide();
            }

            function sendMessage() {
                // console.log('soal: ' + JSON.stringify(soals[soalAktif], null, 2));
                let data = soals[soalAktif];
                const soal_bacaan = data.soal_bacaan;
                const claim = data.claim;
                const filteredWarrants = data.opsi.warrants
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.warrant);
                const filteredGrounds = data.opsi.grounds
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.ground);
                const sessionNumber = data.session;
                const latihan = data.id_latihan;
                const lesson = data.id_lesson;
                const material = data.id_material;
                const id_ujian = data.ujian_id;
                const id_ujian_peserta = data.ujian_peserta_id;


                var inputMessage = document.getElementById('chat-input');
                // Tampilkan pesan pengguna di chatbox
                var message = inputMessage.value.trim();
                if (message === "") return;
                $("#chat-content").append(`
                <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #5c718d; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">M</div>
                    <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${message}</div>
                </div>
            `);
                inputMessage.value = "";
                // console.log('soal aktif: ' + soalAktif);

                $.ajax({
                    url: "/api/chat-ai",
                    method: "POST",
                    data: {
                        message: message,
                        soal_bacaan: soal_bacaan,
                        claim: claim,
                        warrants: filteredWarrants[0],
                        grounds: filteredGrounds[0],
                        session: sessionNumber,
                        latihan: latihan,
                        lesson: lesson,
                        material: material,
                        id_ujian: id_ujian,
                        id_ujian_peserta: id_ujian_peserta,
                        _token: "{{ csrf_token() }}"
                    },
                    // token
                    success: function(response) {
                        // console.log(response)
                        var aiMessage =
                            response
                            .response; // Sesuaikan dengan format JSON dari Ollama
                        var formattedMessage = formatResponse(aiMessage);

                        // Tampilkan balasan AI di chatbox
                        $("#chat-content")
                            .append(`
                        <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                            <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${formattedMessage}</div>
                        </div>
                    `);
                    },
                    error: function() {
                        alert(
                            "Gagal mendapatkan respon dari AI."
                        );
                    }
                });
            }


            $.ajax({
                url: "/api/chat-history",
                type: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function(data) {
                    $("#chat-content").html(""); // Kosongkan isi chatbox sebelum menambahkan history

                    data.forEach(chat => {
                        var userMessage = formatResponse(chat.message);
                        var aiResponse = formatResponse(chat.response);

                        // Pesan dari user (M)
                        $("#chat-content").append(`
                <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #5c718d; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">M</div>
                    <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${userMessage}</div>
                </div>
            `);

                        // Respons dari AI (AI)
                        $("#chat-content").append(`
                <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                    <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${aiResponse}</div>
                </div>
            `);
                    });
                },
                error: function(xhr) {
                    alert("Gagal mengambil riwayat chat.");
                }
            });
            let sendButton = $('#sendMessage');
            sendButton.click(sendMessage);

        });
    </script>

    {{-- Face API & Expression Logger Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>    <script src="{{ asset('assets/js/face/expression-logger.js') }}"></script>
    <script type="module">
        let manager = null;

        const loader = document.getElementById("globalLoader");
        const alertEl = document.getElementById("faceAlert");
        const video = document.getElementById("faceVideo");
        const zoomControl = document.getElementById("zoomControl");
        const statusEl = document.getElementById("statusText");
        const toggle = document.getElementById("cameraToggle");
        const cameraConfig = @json($cameraConfig);
        const CONFIG = {
            intervalMs: cameraConfig?.interval_ms ?? 1000,
            scoreThreshold: cameraConfig?.score_threshold ?? 0.5,
            minConfidence: cameraConfig?.min_confidence ?? 0.3,
            saveIntervalMs: cameraConfig?.save_interval_ms ?? 1000,
            saveOnChangeOnly: cameraConfig?.save_on_change_only ?? true,
            maxRetry: cameraConfig?.max_retry ?? 3,
            modelPath: cameraConfig?.model_path ?? "/models",
            expressionModelPath: cameraConfig?.expression_model_path ?? "/models/vgg/model.json",
            inputSize: cameraConfig?.input_size ?? 320,
        };

        const STATE = {
            isReady: false,
            lastFaceState: null,
            lastExpression: null,
            lastSaveTime: 0,
            retryCount: 0,
            isStarting: false,
        };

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

        function showAlert(message, type = "success") {
            if (!alertEl) return;

            alertEl.className = `alert alert-${type}`;
            alertEl.textContent = message;
            alertEl.classList.remove("d-none");
        }

        function hideLoader() {
            if (!loader) return;
            loader.classList.add("d-none");
        }

        function showLoader() {
            if (!loader) return;
            loader.classList.remove("d-none");
        }

        function getSafeTimer() {
            return $('#timer').text() || '00:00:00';
        }

        function applyZoom() {
            const savedZoom = localStorage.getItem("cameraZoom");

            if (!savedZoom || !video) return;

            video.style.transform = `scaleX(-1) scale(${savedZoom}) translateY(-10%)`;

            if (zoomControl) {
                zoomControl.value = savedZoom;
            }
        }

        function shouldSaveExpression(expression) {
            const now = Date.now();
            const isChanged = expression !== STATE.lastExpression;
            const isIntervalPassed = now - STATE.lastSaveTime >= CONFIG.saveIntervalMs;

            if (CONFIG.saveOnChangeOnly) {
                return isChanged && isIntervalPassed;
            }

            return isIntervalPassed;
        }

        function handleExpression(res) {
            if (!STATE.isReady) return;

            if (!res) {
                if (STATE.lastFaceState !== "no-face") {
                    showAlert("No face detected", "danger");
                    STATE.lastFaceState = "no-face";
                }
                return;
            }

            if (STATE.lastFaceState !== "face") {
                showAlert("Face detected", "success");
                STATE.lastFaceState = "face";
            }

            if (!res.dominant || res.rejected) {
                return;
            }

            const currentSoal = soals[soalAktif];

            if (!shouldSaveExpression(res.dominant)) {
                return;
            }

            STATE.lastExpression = res.dominant;
            STATE.lastSaveTime = Date.now();

            ExpressionLogger.save({
                baseUrl: base_url,
                idUjianPeserta: idUjianPeserta,
                idSoal: currentSoal?.claim_id ?? null,
                idBacaan: currentSoal?.id_bacaan ?? null,
                session: parseInt(currentSoal?.session ?? 0),
                expression: res.dominant,
                confidence: res.confidence,
                canvas: res.faceCanvas,
                timer: getSafeTimer(),
                argumen: soalAktif + 1,
                minIntervalMs: CONFIG.saveIntervalMs
            });
        }

        function handleError(err) {
            console.error(err);
            showAlert("Camera cannot be accessed", "danger");
        }

        async function startCamera() {
            if (STATE.isStarting) return;

            if (STATE.retryCount >= CONFIG.maxRetry) {
                showAlert("Camera failed after maximum retry", "danger");
                // window.timerBlocked = false;
                return;
            }

            try {
                STATE.isStarting = true;
                STATE.retryCount++;

                showLoader();

                if (manager) {
                    manager.stop();
                    manager = null;
                }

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

                await waitForFaceApi();
                applyZoom();

                manager = new FaceExpressionManager({
                    videoElement: video,
                    modelPath: CONFIG.modelPath,
                    expressionModelPath: CONFIG.expressionModelPath,
                    intervalMs: CONFIG.intervalMs,
                    saveIntervalMs: CONFIG.saveIntervalMs,
                    saveOnChangeOnly: CONFIG.saveOnChangeOnly,
                    maxRetry: CONFIG.maxRetry,
                    detectorOptions: {
                        inputSize: toNumber(CONFIG.inputSize, 320),
                        scoreThreshold: toNumber(CONFIG.scoreThreshold, 0.5),
                        minConfidenceToAccept: toNumber(CONFIG.minConfidence, 0.3),
                    },
                    onResult: handleExpression,
                    onError: handleError
                });

                await ensureBackend();
                await manager.init();

                STATE.isReady = true;
                STATE.isStarting = false;
                STATE.retryCount = 0;

                hideLoader();

                // window.timerBlocked = false;

                manager.start();

                showAlert("Camera enabled", "success");
            } catch (err) {
                console.error(err);

                STATE.isReady = false;
                STATE.isStarting = false;

                showLoader();

                if (loader) {
                    loader.classList.remove("alert-info");
                    loader.classList.add("alert-danger");
                    loader.textContent = "Initialization failed";
                }

                showAlert("Failed to start camera", "danger");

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
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            }
        }

        function stopCamera() {
            if (manager) {
                manager.stop();
                manager = null;
            }

            STATE.isReady = false;
            STATE.isStarting = false;
            STATE.lastFaceState = null;
            STATE.lastExpression = null;

            // window.timerBlocked = false;

            showAlert("Camera disabled", "warning");
        }

        const saved = localStorage.getItem("useCamera");
        const isOn = saved === null ? true : saved === "1";

        if (toggle) {
            toggle.checked = isOn;
        }

        if (isOn) {
            // window.timerBlocked = true;

            document.addEventListener('translationsLoaded', function() {
                startCamera();
            });
        } else {
            // window.timerBlocked = false;
        }

        if (toggle) {
            toggle.addEventListener("change", function() {
                const newState = this.checked;
                const previousState = !newState;

                Swal.fire({
                    icon: 'question',
                    title: newState ? 'Enable Camera?' : 'Disable Camera?',
                    text: newState ?
                        'Are you sure want to enable camera?' : 'Are you sure want to disable camera?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.setItem("useCamera", newState ? "1" : "0");

                        if (newState) {
                            startCamera();
                        } else {
                            stopCamera();
                        }
                    } else {
                        toggle.checked = previousState;
                    }
                });
            });
        }

        window.addEventListener("beforeunload", () => {
            if (manager) {
                manager.stop();
                manager = null;
            }
        });
    </script>
@endpush
