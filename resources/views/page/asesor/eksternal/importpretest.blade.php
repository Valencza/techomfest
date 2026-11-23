@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ip-root { font-family: 'Inter', sans-serif; }

    .ip-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ip-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }
    .ip-btn-download {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; color: #534ab7;
        border: 1.5px solid #534ab7; border-radius: 10px;
        padding: 10px 20px; font-size: 14px; font-weight: 600;
        cursor: pointer; text-decoration: none;
        transition: all .2s; white-space: nowrap;
    }
    .ip-btn-download:hover { background: #534ab7; color: #fff; }

    .ip-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }

    .ip-notif {
        margin: 0 0 4px; padding: 11px 14px;
        border-radius: 9px; font-size: 14px; font-weight: 500;
        display: flex; align-items: center; gap: 8px;
        background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d;
    }

    .ip-section {
        padding: 28px 28px 0;
    }
    .ip-section + .ip-section { padding-top: 20px; }

    .ip-info-box {
        background: #faf9ff; border: 1px solid #ebe8f8;
        border-radius: 12px; padding: 18px 20px; margin-bottom: 28px;
    }
    .ip-info-label {
        font-size: 13px; font-weight: 700; color: #534ab7;
        text-transform: uppercase; letter-spacing: .06em; margin-bottom: 10px;
    }
    .ip-info-text {
        font-size: 14px; color: #4b4880; margin-bottom: 10px;
    }
    .ip-cols {
        display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;
    }
    .ip-col-tag {
        display: inline-flex; align-items: center; gap: 5px;
        background: #ede9ff; color: #534ab7;
        border-radius: 7px; padding: 4px 11px;
        font-size: 12px; font-weight: 700; font-family: 'Courier New', monospace;
    }
    .ip-info-note {
        font-size: 13px; color: #9d99c4; line-height: 1.6;
    }
    .ip-info-note code {
        background: #ede9ff; color: #534ab7;
        border-radius: 5px; padding: 1px 6px; font-size: 12px;
    }

    .ip-form { padding: 0 28px 28px; }

    .ip-field { margin-bottom: 20px; }
    .ip-label {
        display: block; font-size: 13px; font-weight: 700;
        color: #16143a; margin-bottom: 7px; letter-spacing: .01em;
    }
    .ip-label .req { color: #dc2626; margin-left: 2px; }

    .ip-select {
        width: 100%; padding: 10px 14px;
        border: 1.5px solid #e2dff5; border-radius: 9px;
        font-size: 14px; font-family: 'Inter', sans-serif;
        color: #16143a; background: #fff; outline: none;
        transition: border-color .18s, box-shadow .18s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 7L11 1' stroke='%239d99c4' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 14px center;
        padding-right: 38px;
    }
    .ip-select:focus { border-color: #534ab7; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ip-select.is-invalid { border-color: #dc2626; }

    .ip-file-wrap {
        position: relative;
        display: flex; align-items: center;
        border: 1.5px dashed #c4c0e8; border-radius: 12px;
        background: #faf9ff; padding: 20px;
        gap: 16px; cursor: pointer;
        transition: border-color .18s, background .18s;
    }
    .ip-file-wrap:hover { border-color: #534ab7; background: #f0edfb; }
    .ip-file-wrap.has-file { border-style: solid; border-color: #534ab7; background: #f0edfb; }
    .ip-file-icon {
        width: 44px; height: 44px; flex-shrink: 0;
        background: #ede9ff; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; color: #534ab7;
    }
    .ip-file-text { flex: 1; }
    .ip-file-title { font-size: 14px; font-weight: 600; color: #16143a; margin-bottom: 3px; }
    .ip-file-sub { font-size: 12px; color: #9d99c4; }
    .ip-file-name { font-size: 13px; font-weight: 600; color: #534ab7; margin-top: 4px; }
    .ip-file-input {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%;
    }
    .ip-file-input.is-invalid ~ .ip-file-wrap { border-color: #dc2626; }

    .ip-invalid { font-size: 12px; color: #dc2626; margin-top: 5px; font-weight: 500; }

    .ip-divider {
        height: 1px; background: #f0edfb; margin: 4px 0 24px;
    }

    .ip-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .ip-btn-submit {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 11px 24px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ip-btn-submit:hover { background: #3f36a0; }
    .ip-btn-back {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f4f3fb; color: #534ab7;
        border: 1.5px solid #e2dff5; border-radius: 10px;
        padding: 11px 20px; font-size: 14px; font-weight: 600;
        text-decoration: none; transition: all .2s;
    }
    .ip-btn-back:hover { background: #ede9ff; border-color: #534ab7; color: #534ab7; }
</style>

<div class="ip-root">

    <div class="ip-header">
        <div class="ip-title">{{ __('Impor Hasil Pre Tes') }}</div>
        <a href="{{ route('asesor.eksternal.downloadTemplatePretest') }}" class="ip-btn-download">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            {{ __('Download Template') }}
        </a>
    </div>

    <div class="ip-card">

        @if (!empty(session('notif')))
            <div style="padding: 16px 28px 0">
                <div class="ip-notif">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {!! session('notif') !!}
                </div>
            </div>
        @endif

        <div class="ip-section">
            <div class="ip-info-box">
                <div class="ip-info-label">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="vertical-align:-1px; margin-right:5px">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ __('Panduan Format File') }}
                </div>
                <div class="ip-info-text">{{ __('Pastikan file Excel/CSV yang diupload memiliki kolom berikut:') }}</div>
                <div class="ip-cols">
                    @foreach (['nama', 'nomor_induk', 'email', 'kelas', 'pretest'] as $col)
                        <span class="ip-col-tag">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            {{ $col }}
                        </span>
                    @endforeach
                </div>
                <div class="ip-info-note">
                    {{ __('Jika') }} <code>nomor_induk</code> {{ __('sudah ada, maka nilai') }} <code>pre-test</code> {{ __('akan diperbarui secara otomatis.') }}
                </div>
            </div>
        </div>

        <div class="ip-divider"></div>

        <form action="{{ route('asesor.eksternal.importPretest.process') }}" method="POST" enctype="multipart/form-data" class="ip-form">
            @csrf

            {{-- Pilih Material --}}
            <div class="ip-field">
                <label for="id_material" class="ip-label">
                    {{ __('Pilih Materi') }} <span class="req">*</span>
                </label>
                <select name="id_material" id="id_material"
                    class="ip-select @error('id_material') is-invalid @enderror">
                    <option value="">{{ __('Pilih Materi') }}</option>
                    @foreach ($materials as $material)
                        <option value="{{ $material->id }}" {{ old('id_material') == $material->id ? 'selected' : '' }}>
                            {{ $material->name }}
                        </option>
                    @endforeach
                </select>
                @error('id_material')
                    <div class="ip-invalid">{{ $message }}</div>
                @enderror
            </div>

            {{-- Upload File --}}
            <div class="ip-field">
                <label class="ip-label">
                    {{ __('Pilih File') }} <span class="req">*</span>
                </label>
                <div class="ip-file-wrap" id="fileWrap">
                    <input type="file" name="file" id="file"
                        class="ip-file-input @error('file') is-invalid @enderror"
                        accept=".xlsx,.xls,.csv"
                        onchange="updateFileName(this)">
                    <div class="ip-file-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/>
                            <line x1="9" y1="15" x2="15" y2="15"/>
                        </svg>
                    </div>
                    <div class="ip-file-text">
                        <div class="ip-file-title" id="fileTitle">{{ __('Klik untuk memilih file') }}</div>
                        <div class="ip-file-sub">.xlsx, .xls, .csv</div>
                        <div class="ip-file-name" id="fileName"></div>
                    </div>
                </div>
                @error('file')
                    <div class="ip-invalid">{{ $message }}</div>
                @enderror
            </div>

            <div class="ip-actions">
                <button type="submit" class="ip-btn-submit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    {{ __('Import') }}
                </button>
                <a href="{{ route('asesor.eksternal.pretest') }}" class="ip-btn-back">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    {{ __('Kembali') }}
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    function updateFileName(input) {
        const wrap = document.getElementById('fileWrap');
        const title = document.getElementById('fileTitle');
        const name  = document.getElementById('fileName');
        if (input.files && input.files[0]) {
            wrap.classList.add('has-file');
            title.textContent = '{{ __('File dipilih') }}';
            name.textContent  = input.files[0].name;
        } else {
            wrap.classList.remove('has-file');
            title.textContent = '{{ __('Klik untuk memilih file') }}';
            name.textContent  = '';
        }
    }
</script>

@endsection