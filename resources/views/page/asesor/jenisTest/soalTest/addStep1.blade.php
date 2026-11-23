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
    .ll-steps {
        display: flex; align-items: center;
        margin-bottom: 28px;
    }
    .ll-step { text-align: center; }
    .ll-step-circle {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; margin: 0 auto 6px;
    }
    .ll-step-circle.active { background: #534ab7; color: #fff; }
    .ll-step-circle.inactive { background: #f0edfb; color: #9d99c4; }
    .ll-step-label { font-size: 12px; font-weight: 600; }
    .ll-step-label.active { color: #534ab7; }
    .ll-step-label.inactive { color: #9d99c4; }
    .ll-step-line { flex: 1; height: 1px; background: #ebe8f8; margin: 0 12px; }

    /* ── Field ── */
    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 22px; }
    .ll-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-required { color: #dc2626; }

    .ll-input {
        background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 11px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px;
        outline: none; transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .ll-input::placeholder { color: #c4c0e8; }
    .ll-input:focus {
        border-color: #534ab7; background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }

    /* ── Checkbox box ── */
    .ll-checkbox-box {
        background: #faf9ff; border: 1.5px solid #e8e4f8;
        border-radius: 10px; padding: 14px 16px;
    }
    .ll-checkbox-box.scrollable { max-height: 220px; overflow-y: auto; }

    .ll-checkbox-item {
        display: flex; align-items: center; gap: 9px;
        padding: 6px 0;
    }
    .ll-checkbox-item input[type=checkbox] {
        accent-color: #534ab7; width: 16px; height: 16px; cursor: pointer; flex-shrink: 0;
    }
    .ll-checkbox-item label {
        font-size: 14px; color: #16143a; cursor: pointer; margin: 0;
    }
    .ll-checkbox-empty { font-size: 13px; color: #9d99c4; margin: 0; }

    /* ── Actions ── */
    .ll-actions {
        display: flex; gap: 10px;
        border-top: 1px solid #f0edfb;
        padding-top: 20px; margin-top: 4px;
    }
    .ll-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ll-btn-save:hover { background: #3f36a0; }
    .ll-btn-save:disabled { background: #c4c0e8; cursor: not-allowed; }
    .ll-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('Tambah Formulir Tes') }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">

            @if (session('error'))
                <div class="ll-alert-danger">{{ session('error') }}</div>
            @endif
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
                    <div class="ll-step-circle active">1</div>
                    <div class="ll-step-label active">{{ __('Pilih Tipe & Material') }}</div>
                </div>
                <div class="ll-step-line"></div>
                <div class="ll-step">
                    <div class="ll-step-circle inactive">2–16</div>
                    <div class="ll-step-label inactive">{{ __('Input Soal 1–15') }}</div>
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

            <form method="POST" action="{{ route('asesor.jenisTest.soalTest.insertStep1') }}">
                @csrf

                {{-- Checkbox Jenis Test --}}
                <div class="ll-field">
                    <label class="ll-label">{{ __('Tipe Tes') }} <span class="ll-required">*</span></label>
                    <div class="ll-checkbox-box">
                        @forelse ($jenisTests as $jenis)
                            <div class="ll-checkbox-item">
                                <input class="cb-jenis" type="checkbox"
                                       name="id_jenis_test[]"
                                       value="{{ $jenis->id }}"
                                       id="jenis_{{ $jenis->id }}"
                                       {{ in_array($jenis->id, old('id_jenis_test', [])) ? 'checked' : '' }}>
                                <label for="jenis_{{ $jenis->id }}">{{ $jenis->nama }}</label>
                            </div>
                        @empty
                            <p class="ll-checkbox-empty">Belum ada tipe tes tersedia.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Checkbox Nama Materi --}}
                <div class="ll-field">
                    <label class="ll-label">{{ __('material') }} <span class="ll-required">*</span></label>
                    <div class="ll-checkbox-box scrollable">
                        @forelse ($materials as $material)
                            <div class="ll-checkbox-item">
                                <input class="cb-material" type="checkbox"
                                       name="id_material[]"
                                       value="{{ $material->id }}"
                                       id="material_{{ $material->id }}"
                                       {{ in_array($material->id, old('id_material', [])) ? 'checked' : '' }}>
                                <label for="material_{{ $material->id }}">{{ $material->name }}</label>
                            </div>
                        @empty
                            <p class="ll-checkbox-empty">Belum ada material tersedia.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Durasi --}}
                <div class="ll-field">
                    <label class="ll-label">{{ __('Durasi (menit)') }} <span class="ll-required">*</span></label>
                    <input type="number" name="durasi_menit" class="ll-input"
                           value="{{ old('durasi_menit', 7) }}"
                           required min="1" max="180" style="max-width: 200px;">
                </div>

                <div class="ll-actions">
                    <button type="submit" class="ll-btn-save" id="btn-next" disabled>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                        {{ __('Lanjut ke Input Soal') }}
                    </button>
                    <a href="{{ route('asesor.jenisTest.soalTest.index') }}" class="ll-btn-cancel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                        </svg>
                        {{ __('cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    const cbJenis = document.querySelectorAll('.cb-jenis');
    const cbUjian = document.querySelectorAll('.cb-material');
    const btnNext = document.getElementById('btn-next');

    function updateButton() {
        const adaJenis = Array.from(cbJenis).some(cb => cb.checked);
        const adaUjian = Array.from(cbUjian).some(cb => cb.checked);
        btnNext.disabled = !(adaJenis && adaUjian);
    }

    cbJenis.forEach(cb => cb.addEventListener('change', updateButton));
    cbUjian.forEach(cb => cb.addEventListener('change', updateButton));

    // Jika ada old input (setelah validasi gagal), aktifkan tombol otomatis
    @if (old('id_jenis_test') || old('id_ujian'))
        window.addEventListener('DOMContentLoaded', updateButton);
    @endif
</script>
@endsection