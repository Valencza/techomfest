@extends('page.peserta.ujian.view_soal_layout')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/style_ujian/style_soal_scratch.css') }}">
@endpush

@section('content')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-fluid flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-12 mb-md-0 mb-4">
                    <div class="card" id="cardSoal">
                        <div class="card-body">
                            <p class="fs-6 text-center my-auto" id="headerSoal"></p>
                            <div class="fs-4 text-center fw-bold" id="contentSoal"></div>
                        </div>
                    </div>

                    <div id="opsiSoal"></div>

                    <div class="d-flex justify-content-center align-items-center gap-1">
                        <a href="#" class="btn fw-bold disabled" id="tombolPrev" onclick="return prev();"><i
                                class='bx bxs-chevron-left'></i>{{ __('prev') }}</a>
                        <a href="#" class="btn fw-bold" id="tombolNext" onclick="return next();">{{ __('next') }}<i
                                class='bx bxs-chevron-right'></i></a>
                        <a href="#" class="btn fw-bold" id="tombolSelesai"
                            onclick="return selesai(true);">{{ __('finish') }}<i class='bx bxs-chevron-right'></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Content wrapper -->
@endsection

@push('script')
    {{-- <script src="{{ url('/') }}/assets/vendor/js/menu.js"></script> --}}

    <!-- Main JS -->
    {{-- <script src="{{ url('/') }}/assets/js/main.js"></script> --}}

    <script src="{{ asset('assets/js/admin/ujian/nilai_scratch_js.js') }}"></script>
    <script type="text/javascript">
        const base_url = "{{ url('/') }}/";

        let jawabans = {!! json_encode($jawaban) !!} || [];
        const idUjianPeserta = {{ $idUjianPeserta }};
        const idUjian = {{ $idUjian }};
        var soalAktif = 0;
        let openingSidebar = true;
        var totalSoal = jawabans.length;
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";

        initialize(getLocalization);
    </script>
@endpush
