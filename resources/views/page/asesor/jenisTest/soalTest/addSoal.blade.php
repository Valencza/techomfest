@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }

    .ll-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ll-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }
    .ll-card-body { padding: 28px; }

    .ll-alert-danger {
        padding: 12px 14px; border-radius: 10px; font-size: 13.5px;
        background: #fef2f2; border: 1px solid #fecaca;
        color: #dc2626; margin-bottom: 22px;
    }
    .ll-alert-danger ul { margin: 0; padding-left: 16px; }
    .ll-alert-danger li { margin-top: 3px; }

    /* ── Step indicator ── */
    .ll-steps { display: flex; align-items: center; margin-bottom: 14px; }
    .ll-step { text-align: center; }
    .ll-step-circle {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; margin: 0 auto 6px;
    }
    .ll-step-circle.done    { background: #dcfce7; color: #15803d; }
    .ll-step-circle.active  { background: #534ab7; color: #fff; }
    .ll-step-circle.inactive{ background: #f0edfb; color: #9d99c4; }
    .ll-step-label { font-size: 12px; font-weight: 600; }
    .ll-step-label.done    { color: #15803d; }
    .ll-step-label.active  { color: #534ab7; }
    .ll-step-label.inactive{ color: #9d99c4; }
    .ll-step-line { flex: 1; height: 1px; background: #ebe8f8; margin: 0 12px; }

    /* ── Progress bar ── */
    .ll-progress {
        width: 100%; height: 6px; border-radius: 100px;
        background: #f0edfb; overflow: hidden; margin-bottom: 6px;
    }
    .ll-progress-fill {
        height: 100%; background: #534ab7; border-radius: 100px;
        transition: width .3s;
    }
    .ll-progress-label { font-size: 12px; color: #9d99c4; margin-bottom: 22px; }

    /* ── Info context ── */
    .ll-context {
        display: flex; flex-wrap: wrap; align-items: center;
        gap: 16px; background: #faf9ff; border: 1px solid #f0edfb;
        border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
    }
    .ll-context-badges { display: flex; flex-wrap: wrap; gap: 6px; }
    .ll-badge-kombinasi {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 100px; padding: 4px 12px;
        font-size: 12px; font-weight: 600;
    }
    .ll-context-poin-label {
        font-size: 11px; font-weight: 700; letter-spacing: .07em;
        text-transform: uppercase; color: #9d99c4; margin-bottom: 4px;
    }
    .ll-badge-poin {
        display: inline-flex; align-items: center;
        border-radius: 100px; padding: 4px 12px;
        font-size: 12px; font-weight: 700;
    }
    .ll-badge-poin.normal { background: #ede9ff; color: #534ab7; }
    .ll-badge-poin.bonus  { background: #fef9c3; color: #a16207; }

    /* ── Field ── */
    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 22px; }
    .ll-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-required { color: #dc2626; }
    .ll-hint { font-size: 12px; color: #9d99c4; }

    .ll-textarea, .ll-input {
        width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 11px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px;
        outline: none; transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .ll-textarea { resize: vertical; min-height: 100px; }
    .ll-input::placeholder, .ll-textarea::placeholder { color: #c4c0e8; }
    .ll-textarea:focus, .ll-input:focus {
        border-color: #534ab7; background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }
    .ll-textarea.is-invalid, .ll-input.is-invalid { border-color: #fca5a5; background: #fef2f2; }
    .ll-error-text { font-size: 12px; color: #dc2626; margin-top: 3px; }

    /* ── Opsi row ── */
    .ll-opsi-row {
        display: flex; align-items: center; gap: 10px;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 14px; margin-bottom: 10px;
        background: #faf9ff; transition: border-color .18s, background .18s;
    }
    .ll-opsi-row.correct {
        border-color: #534ab7; background: #f0edfb;
    }
    .ll-opsi-radio {
        accent-color: #534ab7; width: 17px; height: 17px; cursor: pointer; flex-shrink: 0;
    }
    .ll-opsi-letter {
        width: 28px; height: 28px; border-radius: 8px;
        background: #ede9ff; color: #534ab7;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; flex-shrink: 0;
    }
    .ll-opsi-row .ll-input {
        border: none; background: transparent; flex: 1; padding: 8px 4px;
        box-shadow: none;
    }
    .ll-opsi-row .ll-input:focus { background: transparent; box-shadow: none; }
    .ll-opsi-row.is-invalid { border-color: #fca5a5; background: #fef2f2; }

    /* ── Actions ── */
    .ll-actions {
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
        border-top: 1px solid #f0edfb;
        padding-top: 20px; margin-top: 4px;
    }
    .ll-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
        text-decoration: none;
    }
    .ll-btn-save:hover { background: #3f36a0; color: #fff; }
    .ll-btn-save.success { background: #15803d; }
    .ll-btn-save.success:hover { background: #116530; }
    .ll-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif; cursor: pointer;
    }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('Tambah Formulir Tes') }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">

            @if ($errors->any())
                <div class="ll-alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Step indicator --}}
            <div class="ll-steps">
                <div class="ll-step">
                    <div class="ll-step-circle done">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="ll-step-label done">{{ __('Tipe & Material') }}</div>
                </div>
                <div class="ll-step-line"></div>
                <div class="ll-step">
                    <div class="ll-step-circle active">{{ $nomorSoal }}</div>
                    <div class="ll-step-label active">{{ __('Soal') }} {{ $nomorSoal }}/{{ $totalSoal }}</div>
                </div>
                <div class="ll-step-line"></div>
                <div class="ll-step">
                    <div class="ll-step-circle inactive">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="ll-step-label inactive">{{ __('confirm') }}</div>
                </div>
            </div>

            {{-- Progress bar --}}
            <div class="ll-progress">
                <div class="ll-progress-fill" style="width: {{ (($nomorSoal - 1) / $totalSoal) * 100 }}%"></div>
            </div>
            <div class="ll-progress-label">{{ $nomorSoal - 1 }} {{ __('of') }} {{ $totalSoal }} {{ __('soal selesai') }}</div>

            {{-- Info konteks --}}
            <div class="ll-context">
                <div class="ll-context-badges">
                    @foreach ($kombinasiLabel as $label)
                        <span class="ll-badge-kombinasi">{{ $label }}</span>
                    @endforeach
                </div>
                <div>
                    <div class="ll-context-poin-label">{{ __('Poin') }}</div>
                    <span class="ll-badge-poin {{ $bobot == 1 ? 'normal' : 'bonus' }}">{{ $bobot }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('asesor.jenisTest.soalTest.insertSoal', $nomorSoal) }}">
                @csrf

                {{-- Pertanyaan --}}
                <div class="ll-field">
                    <label class="ll-label">{{ __('Soal') }} {{ $nomorSoal }} <span class="ll-required">*</span></label>
                    <textarea name="pertanyaan" rows="4"
                        class="ll-textarea {{ $errors->has('pertanyaan') ? 'is-invalid' : '' }}"
                        placeholder="{{ __('Tulis pertanyaan soal') }} {{ $nomorSoal }}..." required>{{ old('pertanyaan', $soalExisting['pertanyaan'] ?? '') }}</textarea>
                    @error('pertanyaan')
                        <div class="ll-error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Opsi Jawaban --}}
                <div class="ll-field">
                    <label class="ll-label">{{ __('Opsi Jawaban') }} <span class="ll-required">*</span></label>
                    <span class="ll-hint">{{ __('Klik lingkaran di kiri untuk menandai jawaban benar.') }}</span>

                    @php $huruf = ['A', 'B', 'C', 'D']; @endphp
                    @foreach ($huruf as $i => $h)
                        <div class="ll-opsi-row opsi-row {{ $errors->has("opsi.$i") ? 'is-invalid' : '' }}" id="opsi-row-{{ $i }}">
                            <input type="radio" name="jawaban_benar" value="{{ $i }}"
                                class="ll-opsi-radio"
                                {{ old('jawaban_benar', $soalExisting['jawaban_benar'] ?? -1) == $i ? 'checked' : '' }}
                                required>
                            <span class="ll-opsi-letter">{{ $h }}</span>
                            <input type="text" name="opsi[{{ $i }}]"
                                value="{{ old("opsi.$i", $soalExisting['opsi'][$i] ?? '') }}"
                                class="ll-input"
                                placeholder="{{ __('Isi opsi') }} {{ $h }}..." required>
                        </div>
                    @endforeach
                    @error('jawaban_benar')
                        <div class="ll-error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol aksi --}}
                <div class="ll-actions">
                    @if ($nomorSoal > 1)
                        <a href="{{ route('asesor.jenisTest.soalTest.addSoal', $nomorSoal - 1) }}" class="ll-btn-cancel">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                            </svg>
                            {{ __('Sebelumnya') }}
                        </a>
                    @else
                        <a href="{{ route('asesor.jenisTest.soalTest.addStep1') }}" class="ll-btn-cancel">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                            </svg>
                            {{ __('Kembali') }}
                        </a>
                    @endif

                    @if ($isLast)
                        <button type="submit" class="ll-btn-save success">
                            {{ __('Lihat Ringkasan') }}
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>
                    @else
                        <button type="submit" class="ll-btn-save">
                            {{ __('Soal Berikutnya') }}
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script>
        document.querySelectorAll('input[name="jawaban_benar"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.opsi-row').forEach(function(row) {
                    row.classList.remove('correct');
                });
                const row = document.getElementById('opsi-row-' + this.value);
                if (row) row.classList.add('correct');
            });

            // Set highlight saat load (untuk tombol Previous)
            if (radio.checked) {
                const row = document.getElementById('opsi-row-' + radio.value);
                if (row) row.classList.add('correct');
            }
        });
    </script>
@endsection