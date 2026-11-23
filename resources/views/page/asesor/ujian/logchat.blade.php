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
                    <div class="d-flex justify-content-center text-black mt-4 mb-2" style="font-size: 2em"> Log Chat - {{$namaPeserta}}({{$kelas}}) </div>
                    <div id="chat" class="mb-3">
                        <div id="chatbox" class="shadow-sm rounded" style="padding: 2rem">
                            {{-- form selection input sesi/session chat --}}
                            {{-- <form id="formSesi" class="mb-3" method="GET" action=""> --}}
                            {{-- @csrf --}}
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <label for="sesiChat" class="form-label fw-bold">Test Session</label>
                                <select id="sesiChat" class="form-select" aria-label="Default select example">
                                    @foreach ($sesiChat as $s)
                                        <option value="{{ $s }}">{{ $s }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-secondary" id="btnSesi" onclick="return getChat();">Pilih</button>
                            </div>
                            {{-- </form> --}}
                            <div id="chat-content"
                                style="flex: 1; overflow-y: auto; margin-top: 10px; padding: 10px; max-height: 50vh;">


                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    <a href="#" class="btn fw-bold disabled" id="tombolPrev"
                                        onclick="return prev();"><i class='bx bxs-chevron-left'></i>{{ __('prev') }}</a>
                                    <a href="#" class="btn fw-bold" id="tombolNext"
                                        onclick="return next();">{{ __('next') }}<i class='bx bxs-chevron-right'></i></a>
                                    <a href="#" class="btn fw-bold" id="tombolSelesai"
                                        onclick="return selesai(true);">{{ __('finish') }}<i
                                            class='bx bxs-chevron-right'></i></a>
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

                <script src="{{ asset('assets/js/asesor/ujian/logchat_js.js') }}"></script>
                <script type="text/javascript">
                    const base_url = "{{ url('/') }}/";

                    let jawabans = {!! json_encode($jawaban) !!} || [];
                    let chats = {!! json_encode($chat) !!} || [];
                    const idUjianPeserta = {{ $idUjianPeserta }};
                    const idUjian = {{ $idUjian }};
                    var soalAktif = 0;
                    let openingSidebar = true;
                    let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";

                    initialize(getLocalization);

                    function getChat() {
                        let sesiChat = $('#sesiChat').val();
                        const linkUrl = base_url + 'asesor/ujian/peserta/log-chat/' + idUjian + '/' + idUjianPeserta + '/' + sesiChat;
                        window.location.href = linkUrl
                    }

                    $(document).ready(function() {
                        const urlParts = window.location.pathname.split('/');
                        // Ambil nilai sesi di akhir URL jika ada
                        const sesi = urlParts[urlParts.length - 1];

                        // Cek apakah nilai sesi adalah angka (untuk menghindari misfire di path yang tidak punya sesi)
                        if (!isNaN(sesi)) {
                            $('#sesiChat').val(sesi);
                        }
                    });
                </script>
            @endpush
