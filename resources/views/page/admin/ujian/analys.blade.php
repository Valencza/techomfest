@extends('layouts.app')

@section('content')
<div id="loadingOverlay">
    <div class="spinner-border text-primary" role="status"></div>
</div>
<div class="card h-100">
    <div class="card-header h5 text-center mt-2 text-uppercase">{{ __("overlapping analysis") }}</div>
    <div class="card-body" style="min-height: 120vh;">
        <div class="filters-wrapper mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kelasFilter" class="form-label">{{ __("Select Class") }}</label>
                    <select id="kelasFilter" class="form-select">
                        <!-- <option value="" {{ request('kelas') == null ? 'selected' : '' }}>{{ __("All Classes") }}</option> -->
                        @foreach($kelass as $kelasItem)
                            <option value="{{ $kelasItem }}" {{ $kelasItem == request('kelas') ? 'selected' : '' }}>
                                {{ $kelasItem }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="sessionFilter" class="form-label">{{ __("Select Session") }}</label>
                    <select id="sessionFilter" class="form-select">
                        <!-- <option value="" {{ request('session') == null ? 'selected' : '' }}>
                            {{ __("All Sessions") }}
                        </option> -->
                        @foreach($sesis as $sessionItem)
                            <option value="{{ $sessionItem }}" {{ $sessionItem == request('session') ? 'selected' : '' }}>
                                {{ $sessionItem }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="analysis-container h-100">
            <div class="lesson-question-container d-flex justify-content-between mb-4">
                <div class="lesson-title">
                    {{ __("group exam") }} = {{ $data->nama_ujian }}
                </div>
                <div class="question-title" id="question-title"></div>
            </div>


                <div id="contentAnalys"></div>

                <div class="card-footer text-center d-flex justify-content-between">
                    <a href="#" class="btn btn-secondary btn-sm" id="prevBtn" onclick="prev()"><i
                            class="bx bx-chevron-left"></i> {{ __('prev') }}</a>
                    <a href="{{ $data->battle_exam == null ? route('admin.ujian.soal.index', $data->id) : route('admin.gamification.battle-exam.materials', $data->id) }}"
                        class="btn btn-outline-secondary btn-sm w-25">{{ __('back') }}</a>
                    <a href="#" class="btn btn-primary btn-sm pe-0" id="nextBtn"
                        onclick="next()">{{ __('next') }} <i class="bx bx-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('kelasFilter').addEventListener('change', filterData);
        document.getElementById('sessionFilter').addEventListener('change', filterData);

        function filterData() {
            const kelasSelect = document.getElementById('kelasFilter');
            const sessionSelect = document.getElementById('sessionFilter');

            const selectedKelas = kelasSelect.value;
            const selectedSession = sessionSelect.value;

            if (selectedKelas === "") {
                sessionSelect.value = "";
            } else if (selectedSession === "") {
                kelasSelect.value = "";
            }

            const finalKelas = kelasSelect.value;
            const finalSession = sessionSelect.value;

            document.getElementById('loadingOverlay').style.display = 'flex';

            fetch(`/admin/ujian/soal/analys/ajax/${dataUjian.id}/${noSoal}?kelas=${finalKelas}&session=${finalSession}`)
                .then(res => res.json())
                .then(res => {
                    document.getElementById('loadingOverlay').style.display = 'none';

                    bacaanSoal = res.bacaanSoal;
                    dataSoals = res.dataSoals;
                    kelas = res.kelas;
                    session = res.sesi;

                    soals = [];
                    soalAktif = 0;

                    dataSoals.forEach((dataSoal) => {
                        let existingSoal = soals.find(soal => soal.id === dataSoal.opsi.id);
                        if (existingSoal) {
                            existingSoal.items.push(dataSoal);
                        } else {
                            soals.push({
                                id: dataSoal.opsi.id,
                                items: [dataSoal],
                            });
                        }
                    });

                    buka(soalAktif);
                })
                .catch(err => {
                    console.error("Gagal mengambil data filter:", err);
                    document.getElementById('loadingOverlay').style.display = 'none';
                });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/admin/ujian/analys_js.js') }}"></script>
    <script>
        let bacaanSoal = @json($bacaanSoal);
        let dataSoals = @json($dataSoals);
        let dataUjian = @json($data);
        let noSoal = @json($noSoal);
        let kelas = @json($kelas);
        let session = @json($sesi);
        let soalAktif = 0;
        // const bacaanSoal = @json($bacaanSoal);
        // const dataSoals = @json($dataSoals);
        // const dataUjian = @json($data);
        let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";

            initialize(getLocalization);
        </script>
        <link rel="stylesheet" href="{{ asset('assets/css/admin/ujian/analys_style.css') }}">
    @endsection
