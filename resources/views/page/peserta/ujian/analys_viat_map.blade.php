@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/peserta/ujian/analys_viat_map.css') }}">
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-fluid flex-grow-1 container-p-y">
            <div class="analysis-container">
                <div class="analysis-header">
                    <h3>{{ __("student reflection") }}</h3>
                    <p class="mb-0 mt-2" id="question-subtitle">{{ __("group exam") }}: {{ $data->nama_ujian }}</p>
                </div>

                <div id="contentAnalys"></div>

                <div class="button-group">
                    <button class="btn btn-secondary" id="prevBtn" onclick="prevAnalysis()">
                        <i class="bx bx-chevron-left"></i> {{ __("prev") }}
                    </button>
                    <button class="btn btn-outline-success d-none" id="finishBtn" onclick="finishAnalysis()">
                        {{ __("Finish & Exit") }}
                    </button>
                    <button class="btn btn-primary" id="nextBtn" onclick="nextAnalysis()">
                        {{ __("next") }} <i class="bx bx-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        const bacaanSoal = @json($bacaanSoal);
        const dataSoals = @json($dataSoals);
        const dataUjian = @json($data);
        const noSoal = @json($noSoal);
        const kelas = @json($kelas);
        const session = @json($sesi);
        const finalRedirect = @json($finalRedirect ?? route('peserta.ujian.index'));
        let soalAktif = 0;
        const idUjianPeserta = {{ $idUjianPeserta }};
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";
        const base_url = "{{ url('/') }}/";
        var openingSidebar = true;

        $(document).ready(function() {
            $('#countdown').hide();
            $('#lineCountdown').hide();
            $('#titleSidebar').text('{{ __("nav question") }}');
        });
    </script>

    {{-- Participant-specific logic (defines initialize, buka, adjustLayout, etc.) --}}
    <script src="{{ asset('assets/js/peserta/ujian/analys_viat_map.js') }}"></script>

    {{-- Initialize after JS file is loaded --}}
    <script>
        initialize(getLocalization);
    </script>
@endpush
