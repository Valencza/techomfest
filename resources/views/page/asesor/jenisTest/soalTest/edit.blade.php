@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .ef-root { font-family: 'Inter', sans-serif; }

        .ef-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .ef-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

        .ef-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff;
            color: #534ab7;
            border: 1.5px solid #c4bef0;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            transition: all .18s;
        }

        .ef-btn-back:hover { background: #ede9ff; border-color: #534ab7; color: #3f36a0; }

        /* Context info bar */
        .ef-context {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            background: #faf9ff;
            border: 1px solid #ebe8f8;
            border-radius: 12px;
            padding: 14px 20px;
            margin-bottom: 20px;
        }

        .ef-context-item-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #9d99c4;
            margin-bottom: 3px;
        }

        .ef-context-item-value {
            font-size: 14px;
            font-weight: 600;
            color: #16143a;
        }

        /* Alert */
        .ef-alert-success {
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            margin-bottom: 16px;
        }

        .ef-alert-danger {
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            margin-bottom: 16px;
        }

        .ef-alert-danger ul { margin: 0; padding-left: 18px; }

        /* Card */
        .ef-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            margin-bottom: 14px;
        }

        .ef-card-header {
            padding: 13px 22px;
            background: #faf9ff;
            border-bottom: 1px solid #f0edfb;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ef-card-header-title {
            font-size: 14px;
            font-weight: 700;
            color: #16143a;
        }

        .ef-card-body { padding: 22px; }

        /* Durasi card */
        .ef-durasi-row {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .ef-durasi-label {
            font-size: 13px;
            font-weight: 600;
            color: #534ab7;
            white-space: nowrap;
        }

        .ef-durasi-label span { color: #dc2626; margin-left: 2px; }

        .ef-input-number {
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            background: #fff;
            outline: none;
            width: 120px;
            transition: border-color .18s, box-shadow .18s;
        }

        .ef-input-number:focus {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .ef-input-number.is-invalid { border-color: #fca5a5; }
        .ef-invalid-feedback { font-size: 12px; color: #dc2626; margin-top: 4px; }

        /* Soal card */
        .ef-soal-num {
            font-size: 14px;
            font-weight: 700;
            color: #16143a;
        }

        .ef-poin-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
        }

        .ef-poin-badge-primary { background: #ede9ff; color: #534ab7; }
        .ef-poin-badge-warning { background: #fef9c3; color: #a16207; }

        /* Form inside soal */
        .ef-form-group { margin-bottom: 20px; }
        .ef-form-group:last-child { margin-bottom: 0; }

        .ef-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #534ab7;
            margin-bottom: 7px;
        }

        .ef-label span { color: #dc2626; margin-left: 2px; }

        .ef-hint { font-size: 12px; color: #9d99c4; margin-bottom: 10px; }

        .ef-textarea {
            width: 100%;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
            background: #fff;
            outline: none;
            resize: vertical;
            min-height: 80px;
            transition: border-color .18s, box-shadow .18s;
            box-sizing: border-box;
        }

        .ef-textarea:focus { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83, 74, 183, .1); }
        .ef-textarea.is-invalid { border-color: #fca5a5; }

        /* Opsi row */
        .ef-opsi-row {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2dff5;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 8px;
            transition: border-color .18s, box-shadow .18s;
            background: #fff;
        }

        .ef-opsi-row:last-child { margin-bottom: 0; }

        .ef-opsi-row.is-selected {
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, .1);
        }

        .ef-opsi-radio {
            padding: 10px 12px;
            background: #faf9ff;
            border-right: 1px solid #e2dff5;
            display: flex;
            align-items: center;
        }

        .ef-opsi-radio input[type=radio] {
            accent-color: #534ab7;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .ef-opsi-huruf {
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
            color: #534ab7;
            background: #ede9ff;
            border-right: 1px solid #e2dff5;
            min-width: 40px;
            text-align: center;
        }

        .ef-opsi-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            padding: 10px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #16143a;
        }

        .ef-opsi-input.is-invalid { background: #fef2f2; }
        .ef-invalid-text { font-size: 12px; color: #dc2626; margin-top: 4px; }

        /* Sticky action bar */
        .ef-action-bar {
            position: sticky;
            bottom: 0;
            background: #fff;
            border-top: 1px solid #f0edfb;
            padding: 14px 0 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
        }

        .ef-btn-save {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background .2s;
        }

        .ef-btn-save:hover { background: #3f36a0; }

        .ef-btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff;
            color: #9d99c4;
            border: 1.5px solid #e2dff5;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            transition: all .2s;
        }

        .ef-btn-cancel:hover { border-color: #c4bef0; color: #534ab7; background: #f0edfb; }
    </style>

    <div class="ef-root">

        <div class="ef-header">
            <div class="ef-title">{{ __('Edit Formulir Tes') }}</div>
            <a href="{{ route('asesor.jenisTest.soalTest.index') }}" class="ef-btn-back">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                {{ __('Kembali') }}
            </a>
        </div>

        {{-- Context info --}}
        <div class="ef-context">
            <div>
                <div class="ef-context-item-label">{{ __('Tipe Tes') }}</div>
                <div class="ef-context-item-value">{{ $jenisTest->nama }}</div>
            </div>
            <div>
                <div class="ef-context-item-label">{{ __('material') }}</div>
                <div class="ef-context-item-value">{{ $material->name }}</div>
            </div>
        </div>

        @if (session('notif'))
            <div class="ef-alert-success">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ session('notif') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="ef-alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('asesor.jenisTest.soalTest.updateSoal', [$jenisTest->id, $material->id]) }}">
            @csrf

            {{-- Durasi --}}
            <div class="ef-card">
                <div class="ef-card-header">
                    <div class="ef-card-header-title">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#534ab7" stroke-width="2.2" stroke-linecap="round" style="vertical-align:-2px; margin-right:6px;">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                        {{ __('Durasi (menit)') }}
                    </div>
                </div>
                <div class="ef-card-body">
                    <div class="ef-durasi-row">
                        <label class="ef-durasi-label">{{ __('Durasi (menit)') }} <span>*</span></label>
                        <div>
                            <input type="number" name="durasi_menit"
                                class="ef-input-number {{ $errors->has('durasi_menit') ? 'is-invalid' : '' }}"
                                value="{{ old('durasi_menit', $pivot->durasi_menit) }}"
                                min="1" max="180" required>
                            @error('durasi_menit')
                                <div class="ef-invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Soal --}}
            @php $huruf = ['A', 'B', 'C', 'D']; @endphp

            @foreach ($soals as $si => $soal)
                @php
                    $opsiLama   = $soal->opsiJawabans->values();
                    $indexBenar = $opsiLama->search(fn($o) => $o->is_correct);
                @endphp

                <div class="ef-card">
                    <div class="ef-card-header">
                        <span class="ef-soal-num">{{ __('Soal') }} {{ $soal->urutan }}</span>
                        <span class="ef-poin-badge {{ $soal->bobot == 1 ? 'ef-poin-badge-primary' : 'ef-poin-badge-warning' }}">
                            {{ __('Poin') }} {{ $soal->bobot }}
                        </span>
                    </div>
                    <div class="ef-card-body">

                        <input type="hidden" name="soals[{{ $si }}][id]" value="{{ $soal->id }}">

                        {{-- Pertanyaan --}}
                        <div class="ef-form-group">
                            <label class="ef-label">{{ __('Soal') }} <span>*</span></label>
                            <textarea name="soals[{{ $si }}][pertanyaan]" rows="3"
                                class="ef-textarea {{ $errors->has("soals.$si.pertanyaan") ? 'is-invalid' : '' }}"
                                required>{{ old("soals.$si.pertanyaan", $soal->pertanyaan) }}</textarea>
                            @error("soals.$si.pertanyaan")
                                <div class="ef-invalid-text">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Opsi Jawaban --}}
                        <div class="ef-form-group">
                            <label class="ef-label">{{ __('Opsi Jawaban') }} <span>*</span></label>
                            <div class="ef-hint">{{ __('Klik lingkaran di kiri untuk menandai jawaban benar.') }}</div>

                            @foreach ($huruf as $i => $h)
                                @php
                                    $teksLama = isset($opsiLama[$i])
                                        ? preg_replace('/^[A-D]\.\s*/', '', $opsiLama[$i]->teks_opsi)
                                        : '';
                                    $isSelected = old("soals.$si.jawaban_benar", $indexBenar) == $i;
                                @endphp

                                <div class="ef-opsi-row {{ $isSelected ? 'is-selected' : '' }} opsi-row-{{ $si }}"
                                     id="opsi-row-{{ $si }}-{{ $i }}">
                                    <div class="ef-opsi-radio">
                                        <input type="radio"
                                               name="soals[{{ $si }}][jawaban_benar]"
                                               value="{{ $i }}"
                                               class="radio-soal-{{ $si }}"
                                               data-si="{{ $si }}"
                                               data-i="{{ $i }}"
                                               {{ $isSelected ? 'checked' : '' }}
                                               required>
                                    </div>
                                    <div class="ef-opsi-huruf">{{ $h }}</div>
                                    <input type="text"
                                           name="soals[{{ $si }}][opsi][{{ $i }}]"
                                           value="{{ old("soals.$si.opsi.$i", $teksLama) }}"
                                           class="ef-opsi-input {{ $errors->has("soals.$si.opsi.$i") ? 'is-invalid' : '' }}"
                                           placeholder="{{ __('Isi opsi') }} {{ $h }}..."
                                           required>
                                </div>
                            @endforeach

                            @error("soals.$si.jawaban_benar")
                                <div class="ef-invalid-text">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            @endforeach

            {{-- Sticky action bar --}}
            <div class="ef-action-bar">
                <a href="{{ route('asesor.jenisTest.soalTest.index') }}" class="ef-btn-cancel">
                    {{ __('cancel') }}
                </a>
                <button type="submit" class="ef-btn-save">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    {{ __('Simpan Perubahan') }}
                </button>
            </div>

        </form>
    </div>

@endsection

@section('js')
<script>
    document.querySelectorAll('[class^="radio-soal-"]').forEach(function (radio) {
        const si = radio.dataset.si;
        const i  = radio.dataset.i;

        radio.addEventListener('change', function () {
            document.querySelectorAll('.opsi-row-' + si).forEach(function (row) {
                row.classList.remove('is-selected');
            });
            const row = document.getElementById('opsi-row-' + si + '-' + i);
            if (row) row.classList.add('is-selected');
        });

        if (radio.checked) {
            const row = document.getElementById('opsi-row-' + si + '-' + i);
            if (row) row.classList.add('is-selected');
        }
    });
</script>
@endsection