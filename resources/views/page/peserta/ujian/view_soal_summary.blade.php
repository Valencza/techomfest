@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/style_ujian/style_soal_summary.css') }}">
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
            <div class="row">
                <div class="col-md-12 col-12 mb-md-0 mb-4">
                    <div class="card" id="cardSoal">
                        <div class="card-body">
                            <p class="fs-6 text-center my-auto" id="headerSoal"></p>
                            <div class="fs-4 text-center fw-bold mt-3" id="contentSoal"></div>
                        </div>
                    </div>

                    <div id="opsiSoal"></div>

                    <div class="d-flex justify-content-center align-items-center mt-3">
                        <a href="#" class="btn px-5" id="tombolSelesai" onclick="return selesai(true);">
                            {{ __('finish') }}
                        </a>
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
    <script>
        const base_url = @json(url('/') . '/');
        const idUjianPeserta = @json($idUjianPeserta);
        const idSiswa = @json($idSiswa);
        const soal = @json($soal);

        const isAttempted = @json($isAttempted);
        const existingSummary = @json($existingSummary ? $existingSummary->answer : '');

        let getLocalization = @json(session()->get('locale', config('app.locale')));
        initialize(getLocalization);

        let openingSidebar = true;
        window.timerStarted = false;
    </script>
    <script src="{{ asset('assets/js/js_ujian/soal_summary.js') }}"></script>
    <script>
        document.addEventListener('translationsLoaded', function() {
            initSoalData(soal);
            buka(0);
        });
    </script>

    <script>
        window.__FACE_SCRIPT_LOADED__ = window.__FACE_SCRIPT_LOADED__ || false;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script src="{{ asset('assets/js/face/expression-logger.js') }}"></script>
    <script type="module">
        import { ExamFaceController } from "{{ asset('assets/js/face/face-config.js') }}";

        const faceController = new ExamFaceController({
            cameraConfig: @json($cameraConfig),
            onValidExpression: (res, cfg) => {
                const currentSoal = typeof soals !== "undefined" ? soals[soalAktif] : soal;
                ExpressionLogger.save({
                    baseUrl: base_url,
                    idUjianPeserta: idUjianPeserta,
                    idSoal: currentSoal?.claim_id ?? null,
                    idBacaan: currentSoal?.id_bacaan ?? null,
                    session: parseInt(currentSoal?.session ?? 0),
                    expression: res.dominant,
                    confidence: res.confidence,
                    canvas: res.faceCanvas,
                    timer: $('#timer').text() || '00:00:00',
                    argumen: typeof soalAktif !== "undefined" ? soalAktif + 1 : '0',
                    minIntervalMs: cfg.saveIntervalMs
                });
            }
        });

        faceController.bindToggleAndLifecycle({ waitForEvent: 'translationsLoaded' });
    </script>
@endpush
