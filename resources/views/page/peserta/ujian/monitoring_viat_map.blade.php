@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/peserta/ujian/monitoring_viat_map.css') }}">
    @if (request()->boolean('embed'))
        <style>
            html,
            body {
                background: #fff !important;
                height: 100% !important;
                overflow-x: hidden !important;
                overflow-y: auto !important;
            }

            #layout-menu,
            #sidebar-toggle,
            #countdown,
            #lineCountdown,
            #navigatorSoal,
            #titleSidebar {
                display: none !important;
            }

            .layout-container {
                display: block !important;
            }

            .layout-page {
                margin-left: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .layout-content-navbar .layout-page,
            .layout-menu-fixed:not(.layout-menu-collapsed) .layout-page,
            .layout-menu-fixed-offcanvas:not(.layout-menu-collapsed) .layout-page,
            .layout-menu-fixed.layout-menu-collapsed .layout-page,
            .layout-menu-fixed.layout-menu-collapsed.layout-menu-flipped .layout-page,
            .layout-menu-fixed-offcanvas.layout-menu-flipped .layout-page {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .content-wrapper {
                margin: 0 !important;
                padding: 0 !important;
            }

            .container-fluid {
                max-width: 100% !important;
                margin: 0 !important;
            }

            .container-fluid.container-p-y:not([class^=pt-]):not([class*=" pt-"]) {
                padding-top: 0.25rem !important;
            }

            .container-fluid.container-p-y:not([class^=pb-]):not([class*=" pb-"]) {
                padding-bottom: 0.25rem !important;
            }

            .container-fluid.container-p-y {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }

            .monitoring-container {
                padding-top: 0.5rem !important;
                padding-bottom: 0.5rem !important;
                width: 100% !important;
                box-shadow: none !important;
                border: 0 !important;
            }

            .monitoring-header {
                margin-bottom: 0.75rem !important;
                padding: 0.75rem 1rem !important;
            }

            .monitoring-legend-wrap {
                margin-top: 0.35rem !important;
            }
        </style>
    @endif
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-fluid grow container-p-y">
            <div class="monitoring-container">

                <div class="monitoring-header">
                    <h3>{{ __('student monitoring') }}</h3>
                    <p class="mb-1 mt-2" id="question-subtitle">
                        {{ __('group exam') }}: {{ $data->nama_ujian }}
                    </p>
                    <small class="text-muted">
                        {{ __('question') }} {{ $noSoal + 1 }} {{ __('of') }} {{ $totalSoal }}
                    </small>
                </div>

                {{-- Content injected by monitoring_viat_map.js --}}
                <div id="contentMonitoring"></div>

                @if (!request()->boolean('embed'))
                    <div class="button-group">
                        <a href="{{ $backUrl }}" class="btn btn-outline-secondary" id="backBtn">
                            <i class="bx bx-chevron-left"></i> {{ __('back') }}
                        </a>
                        <a href="{{ $nextUrl }}" class="btn btn-primary" id="continueBtn">
                            {{ __('continue exam') }} <i class="bx bx-chevron-right"></i>
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // Data passed from controller
        const monitoringData = @json($monitoringData);
        const noSoal         = @json($noSoal);
        const totalSoal      = @json($totalSoal);
        const dataUjian      = @json($data);
        const idUjianPeserta = {{ $idUjianPeserta }};
        let getLocalization  = "{{ session()->get('locale', config('app.locale')) }}";
        const base_url       = "{{ url('/') }}/";
        var openingSidebar   = true;

        $(document).ready(function () {
            $('#countdown').hide();
            $('#lineCountdown').hide();
            $('#titleSidebar').text('{{ __('student monitoring') }}');
        });
    </script>

    {{-- Monitoring logic (renderMonitoring, showNavigator, adjustLayout, etc.) --}}
    <script src="{{ asset('assets/js/peserta/ujian/monitoring_viat_map.js') }}"></script>

    {{-- Kick off translation load → dispatches translationsLoaded → monitoring renders --}}
    <script>
        initialize(getLocalization);
    </script>
@endpush
