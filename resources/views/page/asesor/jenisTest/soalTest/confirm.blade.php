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

    /* ── Step indicator ── */
    .ll-steps { display: flex; align-items: center; margin-bottom: 24px; }
    .ll-step { text-align: center; }
    .ll-step-circle {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; margin: 0 auto 6px;
    }
    .ll-step-circle.done    { background: #dcfce7; color: #15803d; }
    .ll-step-circle.active  { background: #534ab7; color: #fff; }
    .ll-step-label { font-size: 12px; font-weight: 600; }
    .ll-step-label.done    { color: #15803d; }
    .ll-step-label.active  { color: #534ab7; }
    .ll-step-line { flex: 1; height: 1px; background: #ebe8f8; margin: 0 12px; }

    /* ── Info context ── */
    .ll-context {
        display: flex; flex-wrap: wrap; align-items: center;
        gap: 20px; background: #faf9ff; border: 1px solid #f0edfb;
        border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
    }
    .ll-context-badges { display: flex; flex-wrap: wrap; gap: 6px; }
    .ll-badge-kombinasi {
        display: inline-flex; align-items: center;
        background: #ede9ff; color: #534ab7;
        border-radius: 100px; padding: 4px 12px;
        font-size: 12px; font-weight: 600;
    }
    .ll-context-label {
        font-size: 11px; font-weight: 700; letter-spacing: .07em;
        text-transform: uppercase; color: #9d99c4; margin-bottom: 4px;
    }
    .ll-context-value { font-size: 14px; font-weight: 600; color: #16143a; }

    /* ── Soal card ── */
    .ll-soal-card {
        border: 1.5px solid #ebe8f8; border-radius: 12px;
        margin-bottom: 14px; overflow: hidden;
    }
    .ll-soal-header {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 18px; background: #faf9ff;
        border-bottom: 1px solid #f0edfb;
    }
    .ll-soal-number { font-size: 14px; font-weight: 700; color: #16143a; }
    .ll-badge-poin {
        display: inline-flex; align-items: center;
        border-radius: 100px; padding: 3px 11px;
        font-size: 12px; font-weight: 700;
    }
    .ll-badge-poin.normal { background: #ede9ff; color: #534ab7; }
    .ll-badge-poin.bonus  { background: #fef9c3; color: #a16207; }

    .ll-btn-edit-soal {
        margin-left: auto;
        display: inline-flex; align-items: center; gap: 5px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 8px;
        padding: 5px 12px; font-size: 12px; font-weight: 600;
        text-decoration: none; transition: all .15s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-edit-soal:hover { border-color: #c4c0e8; color: #374151; background: #fff; }

    .ll-soal-body { padding: 16px 18px; }
    .ll-soal-pertanyaan { font-size: 14px; color: #16143a; margin-bottom: 14px; line-height: 1.6; }

    .ll-opsi-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 10px;
    }
    .ll-opsi-item {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 12px; border-radius: 9px;
        border: 1.5px solid #e8e4f8; background: #faf9ff;
        font-size: 13px; color: #16143a;
    }
    .ll-opsi-item.correct {
        border-color: #16a34a; background: #f0fdf4;
    }
    .ll-opsi-letter { font-weight: 700; flex-shrink: 0; }
    .ll-opsi-text { flex: 1; }
    .ll-badge-kunci {
        display: inline-flex; align-items: center; gap: 4px;
        background: #dcfce7; color: #15803d;
        border-radius: 100px; padding: 2px 9px;
        font-size: 11px; font-weight: 700; white-space: nowrap;
    }

    /* ── Actions ── */
    .ll-actions {
        display: flex; justify-content: space-between; align-items: center;
        gap: 10px; margin-top: 20px;
    }
    .ll-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
    .ll-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #15803d; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ll-btn-save:hover { background: #116530; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('Konfirmasi Formulir Tes') }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">

            @if (session('error'))
                <div class="ll-alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Step indicator --}}
            <div class="ll-steps">
                <div class="ll-step">
                    <div class="ll-step-circle done">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="ll-step-label done">{{ __('Tipe & Nama Experiment') }}</div>
                </div>
                <div class="ll-step-line"></div>
                <div class="ll-step">
                    <div class="ll-step-circle done">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="ll-step-label done">{{ __('15 Soal') }}</div>
                </div>
                <div class="ll-step-line"></div>
                <div class="ll-step">
                    <div class="ll-step-circle active">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="ll-step-label active">{{ __('confirm') }}</div>
                </div>
            </div>

            {{-- Info header --}}
            <div class="ll-context">
                <div class="ll-context-badges">
                    @foreach ($kombinasiLabel as $label)
                        <span class="ll-badge-kombinasi">{{ $label }}</span>
                    @endforeach
                </div>
                <div>
                    <div class="ll-context-label">{{ __('Durasi') }}</div>
                    <div class="ll-context-value">{{ $draft['durasi_menit'] }} {{ __('menit') }}</div>
                </div>
                <div>
                    <div class="ll-context-label">{{ __('Total Soal') }}</div>
                    <div class="ll-context-value">{{ count($draft['soals']) }} {{ __('Soal') }}</div>
                </div>
                <div>
                    <div class="ll-context-label">{{ __('Nilai Sempurna') }}</div>
                    <div class="ll-context-value">20</div>
                </div>
            </div>

            {{-- Daftar Soal --}}
            @php $huruf = ['A', 'B', 'C', 'D']; @endphp
            @foreach ($draft['soals'] as $soal)
                <div class="ll-soal-card">
                    <div class="ll-soal-header">
                        <span class="ll-soal-number">{{ __('Soal') }} {{ $soal['urutan'] }}</span>
                        <span class="ll-badge-poin {{ $soal['bobot'] == 1 ? 'normal' : 'bonus' }}">
                            {{ __('Poin') }} {{ $soal['bobot'] }}
                        </span>
                        <a href="{{ route('asesor.jenisTest.soalTest.addSoal', $soal['urutan']) }}" class="ll-btn-edit-soal">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            {{ __('edit') }}
                        </a>
                    </div>
                    <div class="ll-soal-body">
                        <p class="ll-soal-pertanyaan">{{ $soal['pertanyaan'] }}</p>
                        <div class="ll-opsi-grid">
                            @foreach ($soal['opsi'] as $idx => $teks)
                                <div class="ll-opsi-item {{ $idx == $soal['jawaban_benar'] ? 'correct' : '' }}">
                                    <span class="ll-opsi-letter">{{ $huruf[$idx] }}.</span>
                                    <span class="ll-opsi-text">{{ $teks }}</span>
                                    @if ($idx == $soal['jawaban_benar'])
                                        <span class="ll-badge-kunci">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            {{ __('kunci') }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Action buttons --}}
            <div class="ll-actions">
                <a href="{{ route('asesor.jenisTest.soalTest.addSoal', 15) }}" class="ll-btn-cancel">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                    </svg>
                    {{ __('Ubah Soal Terakhir') }}
                </a>
                <form method="POST" action="{{ route('asesor.jenisTest.soalTest.store') }}">
                    @csrf
                    <button type="submit" class="ll-btn-save">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ __('Simpan Semua Soal') }}
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection