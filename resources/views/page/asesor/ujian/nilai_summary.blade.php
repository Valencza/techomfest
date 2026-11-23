@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/style_ujian/style_soal_summary.css') }}">
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="container-fluid flex-grow-1 container-p-y">
            <div class="row">
                <div class="card mb-4" id="cardSoal">
                    <div class="card-body text-center">
                        <p class="fs-4 fw-bold mb-1">Reading Summary</p>
                        <p class="text-muted mb-0 text-center fw-bold">
                            Write a short summary in your own words.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div id="summaryContent"></div>
                        <div class="d-flex justify-content-center align-items-center gap-1">
                            <a href="#" class="btn fw-bold disabled" id="tombolPrev" onclick="return prev();"><i
                                    class='bx bxs-chevron-left'></i>{{ __('prev') }}</a>
                            <a href="#" class="btn fw-bold" id="tombolNext"
                                onclick="return next();">{{ __('next') }}<i class='bx bxs-chevron-right'></i></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        const base_url = "{{ url('/') }}/";
        const jawabanSessions = @json($jawaban);
        const idUjian = @json($idUjian);
        const idUjianPeserta = @json($idUjianPeserta);

        let openingSidebar = true;
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";

        initialize(getLocalization);
    </script>

    <script src="{{ asset('assets/js/asesor/ujian/nilai_summary_js.js') }}"></script>
@endpush
