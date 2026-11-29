@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets\css\style_ujian\style_soal_viat_map.css') }}">
@endpush

@section('content')
    <div id="globalLoader" class="loader-toast d-none">
        <div class="dot-pulse">
            <span></span><span></span><span></span>
        </div>
        Initializing camera & face detection...
    </div>
    <div class="content-wrapper">
        <div class="container-fluid flex-grow-1 container-p-y">
            <div class="row mt-2">
                <div class="col-md-12 col-12 mb-md-1 mb-4">
                    <div class="card" id="cardSoal">
                        <div class="card-body">
                            <p class="fs-6 text-center mb-0" id="headerSoal" style="color: #063233a1"></p>
                            <div class="fs-4 text-center fw-bold" id="contentSoal"></div>
                        </div>
                    </div>
                    <div id="opsiSoal"></div>

                    <div class="d-flex justify-content-center align-items-center mt-3 gap-2">
                        <!-- <a href="#" class="btn btn-outline-primary" id="tombolPrev" onclick="return prev();">Sebelum</a> -->
                        <!-- <a href="#" class="btn btn-outline-primary" id="tombolNext" onclick="return next();">Selanjutnya</a> -->
                        <a href="#" class="btn px-5" id="tombolConfirm"
                            onclick="return confirmJawaban();">{{ __('confirm') }}</a>
                        <a href="#" class="btn btn-outline-success px-5 d-none" id="tombolSelesai"
                            onclick="return selesai(true);">{{ __('Finish & Continue') }}</a>
                        <a href="#" class="btn btn-info text-white px-4" id="tombolStatistik" style="display:none;">
                            <i class="bx bx-bar-chart-alt-2"></i> {{ __('view answer statistics') }}
                        </a>
                    </div>


                </div>
                {{-- <hr class="my-4"> --}}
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
            </div>
            <div id="buttonChat" onclick="toggleChat()" class=""
                style="position: fixed; bottom:20px; right:20px; background-color: #E7DB8F; font-size: 1.5em; width: 50px; height:50px; justify-content:center; border-radius:500%; cursor:pointer; align-items:center; display:flex">
                <i class='bx bxs-chat' style="font-size:1.4em"></i>
            </div>
            <div id="chatbox"
                style="display: none; position: fixed; bottom: 80px; right: 20px; width: 35vw; height: 75vh; background-color: #d9c985; border-radius: 20px; padding: 15px; font-family: Arial, sans-serif; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2); flex-direction: column;">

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
                <div id="chat-content" style="flex: 1; overflow-y: auto; margin-top: 10px; padding: 10px;">

                </div>

                <!-- Chat Input -->
                <div
                    style="display: flex; align-items: center; padding: 10px; background: white; border-radius: 20px; margin-top: 10px;">
                    <input type="text" placeholder="Ketik Pertanyaan Anda" id="chat-input"
                        style="border: none; outline: none; flex: 1; padding: 10px; font-size: 14px; border-radius: 20px;"
                        autocomplete="off">
                    <button class="sendMessage" style="border: none; font-size: 20px; margin-left: 5px;" type="submit"
                        id="sendMessage">
                        <i class='bx bx-send'></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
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
    <script type="text/javascript">
        const base_url = "{{ url('/') }}/";
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";
        initialize(getLocalization);

        const soals = {!! json_encode($soals) !!};
        // add ancode kategori
        const kategori = @json($kategori);
        const opsiAL = {!! json_encode($opsiAL) !!};
        const adaptiveLearning = {!! json_encode($opsiAL ?? 0) !!};
        var soalAktif = 0;
        var totalSoal = soals.length;
        const idUjianPeserta = {{ $idUjianPeserta }};
        const idSiswa = {{ $idSiswa }};
        const sisaWaktu = @json($sisaWaktu ?? null);
        window.viatMapFreshSession = @json(request()->boolean('fresh_session'));
        window.viatMapSession = soals.length ? (parseInt(soals[0].session, 10) || 0) : 0;
        let seconds = 0;
        let timerInterval;
        var openingSidebar = true;
        // window.isFirstSoal = true;

        var ujian_id;
        var soal_bacaan;
        var claim;
        var lesson;
        var latihan;
        var material;
        var ujian_peserta_id;
        var session;
        var filteredWarrants;
        var filteredGrounds;
        var dataSoal;
        var [wrongWarrants1, wrongWarrants2] = [];
        var wrongGrounds1, wrongGrounds2 = [];
        var soalSekarang = 0;

        document.addEventListener('translationsLoaded', function() {
            if (typeof prepareViatMapSessionState === 'function') {
                prepareViatMapSessionState();
            }

            // Check if a specific soal index is requested via ?soal=N (e.g. returning from monitoring)
            var urlParams = new URLSearchParams(window.location.search);
            var soalParam = urlParams.get('soal');

            if (soalParam !== null && !isNaN(soalParam)) {
                var idx = parseInt(soalParam);
                soalAktif = (idx >= 0 && idx < soals.length) ? idx : 0;
            } else {
                let found = false;
                for (let i = 0; i < soals.length; i++) {
                    let soal = soals[i];

                    if (soal.jawaban.ground === null || soal.jawaban.warrant === null || soal.jawaban.confirm ===
                        'false') {
                        soalAktif = i;
                        found = true
                        break;
                    }

                    if (i === (soals.length - 1) && !found) {
                        soalAktif = soals.length - 1;
                    }
                }
            }

            window.isFirstSoal = (soalAktif === 0);

            $("#tombolSelesai").hide();
            buka(soalAktif);

            if (sisaWaktu != null) {
                load_detikan();

                if (sisaWaktu === 0) {
                    swalTimeout();
                }
            }
            // console.log('soal: ' + JSON.stringify(soals[soalAktif], null, 2));
            dataSoal = soals[soalAktif];
            soalSekarang = soalAktif;

            historyChat();

        });

        function historyChat(soalAktif) {
            ujian_id = dataSoal.ujian_id;
            latihan = dataSoal.id_latihan;
            session = dataSoal.session;
            $.ajax({
                // url: `/api/chat-history/${ujian_id}/${latihan}/${session}`,

                url: `/chat-history/${ujian_id}/${latihan}/${session}`,
                type: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                success: function(data) {
                    // console.log(data);
                    $("#chat-content").html(""); // Kosongkan isi chatbox sebelum menambahkan history

                    data.forEach(chat => {
                        var rawMessage = ((chat.message ?? "") + "").trim();
                        var isProactiveOnly = rawMessage === "__PROACTIVE_NUDGE__";
                        var userMessage = isProactiveOnly ? "" : formatResponse(chat.message || "");
                        var aiResponse = formatResponse(chat.response || "");

                        if (userMessage !== "") {
                            // Pesan dari user (M)
                            $("#chat-content").append(`
                                            <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #5c718d; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">M</div>
                                                <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${userMessage}</div>
                                            </div>
                                        `);
                        }

                        if (aiResponse !== "") {
                            var aiBubbleStyle = isProactiveOnly ?
                                "background: #fff3cd; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px; border-left: 3px solid #e8a800;" :
                                "background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;";

                            // Respons dari AI (AI)
                            $("#chat-content").append(`
                                            <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                                                <div style="${aiBubbleStyle}">${aiResponse}</div>
                                            </div>
                                        `);
                        }
                    });
                },
                error: function(xhr) {
                    alert("Gagal mengambil riwayat chat.");
                }
            });
        }

        function toggleChat() {
            const chatbox = document.getElementById('chatbox');

            if (chatbox.classList.contains('show')) {
                chatbox.classList.remove('show');
                setTimeout(() => {
                    chatbox.style.display = 'none';
                }, 300); // tunggu animasi selesai
            } else {
                chatbox.style.display = 'flex';
                setTimeout(() => {
                    chatbox.classList.add('show');
                }, 10); // kasih waktu kecil agar CSS transition bisa aktif
            }
        }


        function formatResponse(text) {
            text = (text || "").toString();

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
            // buttonchat
            // const llm = localStorage.getItem('viatMapLLM');
            const adaptiveChatbotEnabled = @json($llm->adaptive_chatbot ?? 1);
            const llm = @json(optional($llm)->llm ?? 0);
            const buttonChat = $('#buttonChat');
            if (llm == 1) {
                buttonChat.show();
            } else {
                buttonChat.hide();
            }

            if (typeof window !== 'undefined') {
                window.awaitingProactiveReply = false;
                window.lastProactiveCategory = null;
            }

            // let data = soals[soalAktif];



            function sendMessage() {
                // console.log('soal: ' + JSON.stringify(soals[soalAktif], null, 2));
                // const soal_bacaan = data.soal_bacaan;
                // const claim = data.claim;
                // const lesson = data.id_lesson;
                // const latihan = data.id_latihan;
                // const material = data.id_material;
                // const ujian_id = data.ujian_id;
                // const ujian_peserta_id = data.ujian_peserta_id;
                // const session = data.session;
                // const filteredWarrants = data.opsi.warrants
                //     .filter(item => item.feed === "TRUE")
                //     .map(item => item.warrant);
                // const filteredGrounds = data.opsi.grounds
                //     .filter(item => item.feed === "TRUE")
                //     .map(item => item.ground);

                if (soalSekarang != soalAktif) {
                    dataSoal = soals[soalAktif];
                }

                ujian_id = dataSoal.ujian_id;
                soal_bacaan = dataSoal.soal_bacaan;
                claim = dataSoal.claim;
                lesson = dataSoal.id_lesson;
                latihan = dataSoal.id_latihan;
                material = dataSoal.id_material;
                ujian_peserta_id = dataSoal.ujian_peserta_id;
                session = dataSoal.session;
                filteredWarrants = dataSoal.opsi.warrants
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.warrant);
                filteredGrounds = dataSoal.opsi.grounds
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.ground);
                [wrongWarrants1, wrongWarrants2] = dataSoal.opsi.warrants
                    .filter(item => item.feed !== "TRUE")
                    .map(item => item.warrant);
                [wrongGrounds1, wrongGrounds2] = dataSoal.opsi.grounds
                    .filter(item => item.feed !== "TRUE")
                    .map(item => item.ground);

                var inputMessage = document.getElementById('chat-input');
                var message = inputMessage.value.trim();
                if (message === "") return;

                // Student has responded after a proactive nudge.
                if (typeof window !== 'undefined' && window.awaitingProactiveReply) {
                    window.awaitingProactiveReply = false;
                }

                // Tampilkan pesan pengguna
                $("#chat-content").append(`
                                <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #5c718d; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">M</div>
                                    <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${message}</div>
                                </div>
                            `);
                inputMessage.value = "";

                // Tambahkan loading bubble
                const loadingBubble = `
                                <div id="loading-bubble" style="display: flex; align-items: flex-start; margin: 10px 0;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                                    <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">Sedang mengetik...</div>
                                </div>
                            `;
                $("#chat-content").append(loadingBubble);

                // Scroll ke bawah
                $("#chat-content").scrollTop($("#chat-content")[0].scrollHeight);
                // AJAX
                $.ajax({
                    url: "/chat-ai",
                    method: "POST",
                    timeout: 240000,
                    data: {
                        message: message,
                        soal_bacaan: soal_bacaan,
                        claim: claim,
                        warrants: filteredWarrants[0],
                        grounds: filteredGrounds[0],
                        wrongWarrants1: wrongWarrants1,
                        wrongWarrants2: wrongWarrants2,
                        wrongGrounds1: wrongGrounds1,
                        wrongGrounds2: wrongGrounds2,
                        latihan: latihan,
                        material: material,
                        lesson: lesson,
                        ujian_id: ujian_id,
                        // session dalam bentuk integer
                        session: parseInt(session),
                        ujian_peserta_id: ujian_peserta_id,
                        steps: typeof steps !== 'undefined' ? steps : 0,
                        time: typeof seconds !== 'undefined' ? seconds : 0,
                        timer: $("#timer").text(),
                        kategori_override: (typeof window !== 'undefined' && window
                                .currentKategoriInteraksi) ?
                            window.currentKategoriInteraksi : (typeof hasil_kategori !== 'undefined' ?
                                hasil_kategori : null),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        // console.log(response);

                        // Hapus loading
                        $("#loading-bubble").remove();

                        var aiMessage = response.response;
                        var formattedMessage = formatResponse(aiMessage);

                        // Tampilkan balasan AI
                        $("#chat-content").append(`
                                    <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                                        <div style="background: white; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px;">${formattedMessage}</div>
                                    </div>
                                `);

                        // Scroll ke bawah
                        $("#chat-content").scrollTop($("#chat-content")[0].scrollHeight);
                    },
                    error: function() {
                        $("#loading-bubble").remove();
                        alert("Gagal mendapatkan respon dari AI.");
                    }
                });
            }

            // Proactive chatbot: auto-opens chatbox and sends a context-aware message
            window.sendProactiveMessage = function(kategoriInteraksi) {
                const llm = @json(optional($llm)->llm ?? 0);
                const adaptiveChatbotEnabled = @json($llm->adaptive_chatbot ?? 1);
                if (llm != 1) return; // only when AI is enabled
                if (adaptiveChatbotEnabled != 1) return; // adaptive chatbot toggle off

                if (typeof window !== 'undefined') {
                    window.currentKategoriInteraksi = kategoriInteraksi;
                }
                if (typeof hasil_kategori !== 'undefined') {
                    hasil_kategori = kategoriInteraksi;
                }

                // Open the chatbox if it is not already visible
                const chatbox = document.getElementById('chatbox');
                if (!chatbox) return;

                const isChatboxOpen = chatbox.classList.contains('show');
                if (!isChatboxOpen) {
                    chatbox.style.display = 'flex';
                    requestAnimationFrame(() => {
                        chatbox.classList.add('show');
                    });
                }

                const proactiveMessages = {
                    Struggling: "Apakah kamu mengalami kesulitan? Bagian mana yang sulit kamu pahami?",
                    Gaming: "Take a moment to pause and reflect. You seem to be experiencing some difficutly. Which part do you think is unclear? (Claim/Warrant/Ground)",
                    Normal: "Kamu sudah berjalan dengan baik! Jika ada yang ingin ditanyakan, jangan ragu untuk bertanya.",
                    Ideal: "Kerja bagus! Terus pertahankan penalaran argumenmu. Apakah ada hal yang ingin kamu diskusikan?"
                };

                const proactiveText = proactiveMessages[kategoriInteraksi] || proactiveMessages['Normal'];

                if (typeof window !== 'undefined' && window.awaitingProactiveReply && window
                    .lastProactiveCategory === kategoriInteraksi) {
                    return;
                }

                if (soalSekarang != soalAktif) {
                    dataSoal = soals[soalAktif];
                }

                ujian_id = dataSoal.ujian_id;
                soal_bacaan = dataSoal.soal_bacaan;
                claim = dataSoal.claim;
                lesson = dataSoal.id_lesson;
                latihan = dataSoal.id_latihan;
                material = dataSoal.id_material;
                ujian_peserta_id = dataSoal.ujian_peserta_id;
                session = dataSoal.session;
                filteredWarrants = dataSoal.opsi.warrants
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.warrant);
                filteredGrounds = dataSoal.opsi.grounds
                    .filter(item => item.feed === "TRUE")
                    .map(item => item.ground);
                [wrongWarrants1, wrongWarrants2] = dataSoal.opsi.warrants
                    .filter(item => item.feed !== "TRUE")
                    .map(item => item.warrant);
                [wrongGrounds1, wrongGrounds2] = dataSoal.opsi.grounds
                    .filter(item => item.feed !== "TRUE")
                    .map(item => item.ground);

                // Show proactive nudge only; wait for student response before calling AI.
                $("#chat-content").append(`
                    <div style="display: flex; align-items: flex-start; margin: 10px 0;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #bbb; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; margin-right: 10px;">AI</div>
                        <div style="background: #fff3cd; padding: 10px; border-radius: 10px; max-width: 80%; font-size: 14px; border-left: 3px solid #e8a800;">${proactiveText}</div>
                    </div>
                `);
                $("#chat-content").scrollTop($("#chat-content")[0].scrollHeight);

                $.ajax({
                    url: "/chat-proactive",
                    method: "POST",
                    data: {
                        proactive_text: proactiveText,
                        kategori_interaksi: kategoriInteraksi,
                        latihan: latihan,
                        lesson: lesson,
                        material: material,
                        ujian_id: ujian_id,
                        session: parseInt(session),
                        ujian_peserta_id: ujian_peserta_id,
                        _token: "{{ csrf_token() }}"
                    }
                });

                if (typeof window !== 'undefined') {
                    window.awaitingProactiveReply = true;
                    window.lastProactiveCategory = kategoriInteraksi;
                }
            };

            let sendButton = $('#sendMessage');
            let chatInput = $('#chat-input');
            if (chatInput.length && sendButton.length) {
                chatInput.on('keypress', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault(); // Mencegah form submit
                        sendMessage();
                    }
                });
            }
            sendButton.click(sendMessage);
        });

        // setInterval(() => {
        //     getIdUjianPeserta(soals[soalAktif].claim_id)
        // }, 1000);
        // setInterval(() => {
        //     requestAdaptiveLearning()
        // }, 10000);
    </script>
    <script src="{{ asset('assets/js/js_ujian/soal_viat_map.js') }}"></script>

    {{-- Face API & Expression Logger Scripts --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@2.4.0/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script> --}}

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
            showAlert("Camera error", "danger");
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

                hideLoader();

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
