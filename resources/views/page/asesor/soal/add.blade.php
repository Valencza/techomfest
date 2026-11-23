@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }
    .ll-card { background: #fff; border: 1px solid #ebe8f8; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(83,74,183,.07); margin-bottom: 14px; }
    .ll-card-header { padding: 16px 24px; background: #faf9ff; border-bottom: 1px solid #f0edfb; font-size: 13px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #9d99c4; display:flex; align-items:center; justify-content:space-between; }
    .ll-card-body { padding: 24px; }
    .ll-alert-danger { padding: 12px 14px; border-radius: 10px; font-size: 13.5px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; margin-bottom: 22px; display:flex; align-items:flex-start; gap:9px; }
    .ll-alert-danger ul { margin: 0; padding-left: 16px; }
    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 18px; }
    .ll-field:last-child { margin-bottom: 0; }
    .ll-label { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9d99c4; }
    .ll-input, .ll-select, .ll-textarea { width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px; padding: 11px 14px; color: #16143a; font-family: 'Inter', sans-serif; font-size: 14px; outline: none; transition: border-color .18s, box-shadow .18s, background .18s; }
    .ll-input::placeholder, .ll-textarea::placeholder { color: #c4c0e8; }
    .ll-input:focus, .ll-select:focus, .ll-textarea:focus { border-color: #534ab7; background: #fff; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ll-input[readonly] { background: #f0edfb; color: #9d99c4; cursor: default; }
    .ll-textarea { resize: vertical; min-height: 90px; }
    .ll-hint { font-size: 12px; color: #dc2626; margin-top: 3px; }
    .ll-input-group { display: flex; align-items: stretch; border: 1.5px solid #e8e4f8; border-radius: 10px; overflow: hidden; background: #faf9ff; transition: border-color .18s, box-shadow .18s; margin-bottom: 10px; }
    .ll-input-group:focus-within { border-color: #534ab7; background: #fff; box-shadow: 0 0 0 3px rgba(83,74,183,.1); }
    .ll-input-group-label { padding: 11px 14px; background: #ede9ff; font-size: 12px; font-weight: 700; color: #534ab7; white-space: nowrap; display: flex; align-items: center; border-right: 1.5px solid #e8e4f8; }
    .ll-input-group .ll-input { border: none; border-radius: 0; background: transparent; box-shadow: none; flex: 1; }
    .ll-input-group .ll-input:focus { box-shadow: none; background: transparent; }
    .ll-pair-header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
    .ll-pair-number { width: 28px; height: 28px; border-radius: 50%; background: #ede9ff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #534ab7; flex-shrink: 0; }
    .ll-pair-label { font-size: 13px; font-weight: 700; color: #16143a; flex: 1; }
    .ll-radio-wrap { display: flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 600; color: #534ab7; cursor: pointer; }
    .ll-radio-wrap input[type=radio] { accent-color: #534ab7; width: 15px; height: 15px; }
    .ll-recon-table { width: 100%; border-collapse: collapse; margin-top: 14px; }
    .ll-recon-table thead th { padding: 9px 14px; font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #9d99c4; background: #faf9ff; border-bottom: 1px solid #f0edfb; }
    .ll-recon-table tbody tr { border-bottom: 1px solid #f7f5fd; }
    .ll-recon-table tbody tr:last-child { border-bottom: none; }
    .ll-recon-table tbody td { padding: 12px 14px; vertical-align: middle; font-size: 14px; color: #16143a; }
    .ll-type-badge { display: inline-block; padding: 4px 10px; border-radius: 7px; font-size: 12px; font-weight: 700; }
    .ll-type-badge.ground   { background: #ede9ff; color: #534ab7; }
    .ll-type-badge.warrant  { background: #f0fdf4; color: #16a34a; }
    .ll-type-badge.argument { background: #fff7ed; color: #c2410c; }
    .ll-type-row { display: flex; gap: 18px; flex-wrap: wrap; margin-bottom: 14px; }
    .ll-type-opt { display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #534ab7; cursor: pointer; }
    .ll-type-opt input[type=radio] { accent-color: #534ab7; width: 15px; height: 15px; }
    .ll-btn-primary { display: inline-flex; align-items: center; gap: 7px; background: #534ab7; color: #fff; border: none; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .2s; }
    .ll-btn-primary:hover { background: #3f36a0; }
    .ll-btn-primary:disabled { background: #c4c0e8; cursor: not-allowed; }
    .ll-btn-danger { display: inline-flex; align-items: center; gap: 5px; background: #fef2f2; color: #dc2626; border: 1.5px solid #fca5a5; border-radius: 7px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: all .15s; }
    .ll-btn-danger:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
    .ll-btn-add-ground, .ll-btn-add-warrant { display: inline-flex; align-items: center; gap: 6px; background: transparent; border: 1.5px solid #e8e4f8; border-radius: 9px; padding: 7px 14px; font-size: 13px; font-weight: 600; color: #534ab7; cursor: pointer; font-family: 'Inter', sans-serif; transition: all .15s; }
    .ll-btn-add-ground:hover, .ll-btn-add-warrant:hover { border-color: #534ab7; background: #ede9ff; }
    .ll-generate-row { display: flex; justify-content: flex-end; padding-top: 6px; }
    .ll-btn-generate { display: inline-flex; align-items: center; gap: 7px; background: #16143a; color: #fff; border: none; border-radius: 10px; padding: 10px 22px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .2s; }
    .ll-btn-generate:hover { background: #2d2a5e; }
    .ll-drop-zone { min-height: 56px; border: 2px dashed #e8e4f8; border-radius: 10px; padding: 12px 14px; margin-top: 10px; background: #faf9ff; transition: border-color .18s, background .18s; }
    .ll-drop-zone.drag-over { border-color: #534ab7; background: #ede9ff; }
    .ll-rekom-area { min-height: 160px; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px; padding: 14px; font-size: 14px; color: #16143a; margin-top: 10px; }
    .ll-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
    .ll-btn-save { display: inline-flex; align-items: center; gap: 7px; background: #534ab7; color: #fff; border: none; border-radius: 10px; padding: 10px 22px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .2s; }
    .ll-btn-save:hover { background: #3f36a0; }
    .ll-btn-cancel { display: inline-flex; align-items: center; gap: 7px; background: transparent; color: #6b7280; border: 1.5px solid #e8e4f8; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all .18s; font-family: 'Inter', sans-serif; }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
    /* form-control override agar select dari Form:: ikut styling */
    .ll-card-body .form-control, .ll-card-body select.form-control { font-family:'Inter',sans-serif !important; font-size:14px !important; color:#16143a !important; background:#faf9ff !important; border:1.5px solid #e8e4f8 !important; border-radius:10px !important; padding:11px 14px !important; outline:none !important; transition:border-color .18s,box-shadow .18s !important; width:100% !important; }
    .ll-card-body .form-control:focus, .ll-card-body select.form-control:focus { border-color:#534ab7 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(83,74,183,.1) !important; }
    .loader-container { position: fixed; inset: 0; background: rgba(255,255,255,.75); display: none; align-items: center; justify-content: center; z-index: 9999; }
    .spinner { width: 40px; height: 40px; border-radius: 50%; border: 3px solid #ede9ff; border-top-color: #534ab7; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="ll-root">
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
        <div style="font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px;">{{ __('add argument') }}</div>
    </div>

    <div class="loader-container"><div class="spinner"></div></div>

    <form id="claimForm" action="{{ route('asesor.soal.insert') }}" method="post" enctype="multipart/form-data">
        @csrf

        {{-- ── Main config card ── --}}
        <div class="ll-card">
            <div class="ll-card-body">

                @if ($errors->any())
                    <div class="ll-alert-danger">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="ll-field">
                    <label class="ll-label">{{ __('lesson') }}</label>
                    {!! Form::select('id_lesson', $lessons, null, ['class' => 'form-control', 'id' => 'id_lesson', 'placeholder' => __('— Select Lesson —')]) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('material') }}</label>
                    <select id="id_material" name="id_material" class="form-control" required>
                        <option value="">{{ __('— Select Lesson First —') }}</option>
                    </select>
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('format soal') }}</label>
                    {!! Form::select('format_type', ['default'=>'Default','normal'=>'Normal','ideal'=>'Ideal'], old('format_type','default'), ['class' => 'form-control', 'id' => 'format_type', 'required' => 'required']) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('Bahan Bacaan') }}</label>
                    <div id="bacaanContainer">
                        <textarea id="bacaanPreview" class="ll-textarea" readonly placeholder="{{ __('Select Material First...') }}"></textarea>
                        <input type="hidden" name="bacaan" id="bacaanHidden">
                    </div>
                </div>

                <div class="ll-generate-row">
                    <button type="button" id="analyzeBacaanBtn" class="ll-btn-generate">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        {{ __('Generate') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Initial Inputs ── --}}
        <div id="initialInputs" style="{{ session('error_data') ? 'display:none;' : 'display:block;' }}">

            {{-- Format Default --}}
            <div id="formatDefaultContainer" style="display:block;">
                <div class="ll-card">
                    <div class="ll-card-header">{{ __('argument') }}</div>
                    <div class="ll-card-body">
                        <div class="ll-field" style="margin-bottom:0;">
                            {!! Form::text('claim', old('claim'), ['class' => 'll-input', 'required' => 'required', 'placeholder' => __('Tulis argumen...')]) !!}
                        </div>
                    </div>
                </div>

                @for ($i = 0; $i < 4; $i++)
                    <div class="ll-card">
                        <div class="ll-card-header">{{ __('answer for reconstruction map') }}</div>
                        <div class="ll-card-body">
                            <div class="ll-pair-header">
                                <div class="ll-pair-number">{{ $i + 1 }}</div>
                                <div class="ll-pair-label">{{ __('Pair') }} {{ $i + 1 }}</div>
                                <label class="ll-radio-wrap">
                                    <input type="radio" name="kunci" id="kunci-{{ $i }}" value="{{ $i }}" class="kunci-radio" data-index="{{ $i }}" {{ old('kunci') == $i || $i == 0 ? 'checked' : '' }} required>
                                    {{ __('kunci') }}?
                                </label>
                            </div>
                            <div class="ll-input-group">
                                <span class="ll-input-group-label">Ground</span>
                                {!! Form::text('ground[' . $i . ']', old('ground[' . $i . ']'), ['class' => 'll-input', 'placeholder' => 'Ground ' . ($i + 1), 'required' => 'required']) !!}
                            </div>
                            <div class="ll-input-group" style="margin-bottom:14px;">
                                <span class="ll-input-group-label">Feedback Ground</span>
                                {!! Form::text('ground_feed[' . $i . ']', old('ground_feed[' . $i . ']', $i == 0 ? 'TRUE' : ''), ['class' => 'll-input feedback-ground', 'placeholder' => 'Feedback Ground ' . ($i + 1), 'required' => 'required', $i == 0 ? 'readonly' : '']) !!}
                            </div>
                            <div class="ll-input-group">
                                <span class="ll-input-group-label">Warrant</span>
                                {!! Form::text('warrant[' . $i . ']', old('warrant[' . $i . ']'), ['class' => 'll-input', 'placeholder' => 'Warrant ' . ($i + 1), 'required' => 'required']) !!}
                            </div>
                            <div class="ll-input-group" style="margin-bottom:0;">
                                <span class="ll-input-group-label">Feedback Warrant</span>
                                {!! Form::text('warrant_feed[' . $i . ']', old('warrant_feed[' . $i . ']', $i == 0 ? 'TRUE' : ''), ['class' => 'll-input feedback-warrant', 'placeholder' => 'Feedback Warrant ' . ($i + 1), 'required' => 'required', $i == 0 ? 'readonly' : '']) !!}
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Format Normal --}}
            <div id="formatNormalContainer" style="display:none;">
                <div class="ll-card">
                    <div class="ll-card-header">{{ __('argument') }}</div>
                    <div class="ll-card-body">
                        <div class="ll-field" style="margin-bottom:0;">
                            {!! Form::text('claim_normal', old('claim_normal'), ['class' => 'll-input', 'required' => 'required', 'placeholder' => __('Tulis argumen...')]) !!}
                        </div>
                    </div>
                </div>
                <div class="ll-card" id="normalReconContainer">
                    <div class="ll-card-header">{{ __('answer for reconstruction map') }}</div>
                    <div class="ll-card-body">
                        <div class="ll-type-row">
                            <label class="ll-type-opt"><input type="radio" name="normal_type" value="ground" checked> Ground</label>
                            <label class="ll-type-opt"><input type="radio" name="normal_type" value="warrant"> Warrant</label>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center;">
                            <input type="text" id="normal_input_text" class="ll-input" placeholder="{{ __('Input ground/warrant') }}" style="flex:1;">
                            <button type="button" id="normal_add_btn" class="ll-btn-primary">{{ __('save') }}</button>
                        </div>
                        <div class="table-responsive">
                            <table class="ll-recon-table" id="normal_recon_table">
                                <thead><tr><th style="width:110px;">{{ __('type') }}</th><th>{{ __('Input') }}</th><th style="width:80px;text-align:center;">{{ __('kunci?') }}</th><th style="width:80px;text-align:center;">{{ __('action') }}</th></tr></thead>
                                <tbody id="normal_table_body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Format Ideal --}}
            <div id="formatIdealContainer" style="display:none;">
                <div class="ll-card" id="idealReconContainer">
                    <div class="ll-card-header">{{ __('answer for reconstruction map') }}</div>
                    <div class="ll-card-body">
                        <div class="ll-type-row">
                            <label class="ll-type-opt"><input type="radio" name="ideal_type" value="argument" checked> Argument</label>
                            <label class="ll-type-opt"><input type="radio" name="ideal_type" value="ground"> Ground</label>
                            <label class="ll-type-opt"><input type="radio" name="ideal_type" value="warrant"> Warrant</label>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center;">
                            <input type="text" id="ideal_input_text" class="ll-input" placeholder="{{ __('Input argument/ground/warrant') }}" style="flex:1;">
                            <button type="button" id="ideal_add_btn" class="ll-btn-primary">{{ __('save') }}</button>
                        </div>
                        <div class="table-responsive">
                            <table class="ll-recon-table" id="ideal_recon_table">
                                <thead><tr><th style="width:110px;">{{ __('type') }}</th><th>{{ __('Input') }}</th><th style="width:80px;text-align:center;">{{ __('kunci?') }}</th><th style="width:80px;text-align:center;">{{ __('action') }}</th></tr></thead>
                                <tbody id="ideal_table_body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- /#initialInputs --}}

        {{-- ── Generated Inputs ── --}}
        <div id="generatedInputs" style="{{ session('error_data') ? 'display:block;' : 'display:none;' }}">
            <div class="row">
                <div class="col-lg-6" style="display:flex; flex-direction:column;">
                    <div class="ll-card">
                        <div class="ll-card-header">{{ __('drop here for') }} {{ __('argument') }}</div>
                        <div class="ll-card-body">
                            <input type="text" id="claimInput" name="claimInput" class="ll-input droppable" placeholder="{{ __('drop text here') }}" required>
                        </div>
                    </div>
                    <div class="ll-card">
                        <div class="ll-card-header">
                            <span>{{ __('drop here for') }} Ground</span>
                            <button type="button" id="addGroundBtn" class="ll-btn-add-ground">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                {{ __('add') }} Ground
                            </button>
                        </div>
                        <div class="ll-card-body"><div id="groundContainer" class="ll-drop-zone droppable-container"></div></div>
                    </div>
                    <div class="ll-card">
                        <div class="ll-card-header">
                            <span>{{ __('drop here for') }} Warrant</span>
                            <button type="button" id="addWarrantBtn" class="ll-btn-add-warrant">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                {{ __('add') }} Warrant
                            </button>
                        </div>
                        <div class="ll-card-body"><div id="warrantContainer" class="ll-drop-zone droppable-container"></div></div>
                    </div>
                </div>
                <div class="col-lg-6" style="display:flex;align-items:stretch;">
                    <div class="ll-card" style="width:100%;">
                        <div class="ll-card-header" style="text-align:center;">{{ __('rekomendasi text') }}</div>
                        <div class="ll-card-body"><div id="textRekomendasiArea" class="ll-rekom-area"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ll-actions">
            <button class="ll-btn-save" type="submit">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('save') }}
            </button>
            <a href="{{ route('asesor.soal.index') }}" class="ll-btn-cancel">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                {{ __('cancel') }}
            </a>
        </div>

    </form>
</div>

<link rel="stylesheet" href="{{ asset('assets/css/admin/soal/add_style.css') }}">
<script src="{{ asset('assets/js/asesor/soal/add_js.js') }}"></script>

<script>
    let generateUrl = "{{ route('asesor.soal.renderAnalyze') }}";
    let getLocalization = "{{ session()->get('locale', config('app.locale')) }}";

    document.addEventListener('DOMContentLoaded', function() {
        initialize(getLocalization);

        document.getElementById('id_lesson').addEventListener('change', function() {
            let lessonId = this.value;
            let materialSelect = document.getElementById('id_material');
            materialSelect.innerHTML = '<option>Loading...</option>';
            fetch('/asesor/soal/get-material-by-lesson/' + lessonId)
                .then(res => res.json())
                .then(data => {
                    materialSelect.innerHTML = '<option value="">Select Material</option>';
                    data.forEach(item => { materialSelect.innerHTML += `<option value="${item.id}">${item.name}</option>`; });
                }).catch(() => { materialSelect.innerHTML = '<option>Error loading materials</option>'; });
        });

        document.getElementById('id_material').addEventListener('change', function() {
            let materialId = this.value;
            let container = document.getElementById('bacaanContainer');
            let preview = document.getElementById('bacaanPreview');
            let hidden = document.getElementById('bacaanHidden');
            preview.value = '';
            preview.placeholder = 'Loading...';
            fetch('/asesor/soal/get-bacaan-by-material/' + materialId)
                .then(res => { if (!res.ok) throw new Error('Server error'); return res.json(); })
                .then(data => {
                    let oldSelect = document.getElementById('id_bacaan');
                    if (oldSelect) oldSelect.remove();
                    if (!data || data.length === 0) { preview.value = ''; hidden.value = ''; preview.placeholder = 'No reading available'; return; }
                    if (data.length === 1) { preview.value = data[0].soal_bacaan; hidden.value = data[0].soal_bacaan; return; }
                    let select = document.createElement('select');
                    select.id = 'id_bacaan'; select.className = 'll-select mb-2';
                    data.forEach(item => { let short = item.soal_bacaan.substring(0, 80); select.innerHTML += `<option value="${item.id}">${short}</option>`; });
                    container.insertBefore(select, preview);
                    preview.value = data[0].soal_bacaan; hidden.value = data[0].soal_bacaan;
                    select.addEventListener('change', function() { let selected = data.find(d => d.id == this.value); if (!selected) return; preview.value = selected.soal_bacaan; hidden.value = selected.soal_bacaan; });
                })
                .catch(err => { console.error(err); preview.value = ''; hidden.value = ''; preview.placeholder = 'Error loading reading data'; });
        });

        const formatSelect = document.getElementById('format_type');
        const formatDefaultContainer = document.getElementById('formatDefaultContainer');
        const formatNormalContainer  = document.getElementById('formatNormalContainer');
        const formatIdealContainer   = document.getElementById('formatIdealContainer');

        function switchFormat() {
            const sel = formatSelect.value;
            [formatDefaultContainer, formatNormalContainer, formatIdealContainer].forEach(c => { c.style.display='none'; c.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true); });
            const active = sel==='default' ? formatDefaultContainer : sel==='normal' ? formatNormalContainer : formatIdealContainer;
            active.style.display='block'; active.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=false);
        }
        formatSelect.addEventListener('change', switchFormat);
        switchFormat();

        function setupReconFlow(prefix) {
            const container = document.getElementById(`${prefix}ReconContainer`);
            if (!container) return;
            const inputText = container.querySelector(`#${prefix}_input_text`);
            const addBtn    = container.querySelector(`#${prefix}_add_btn`);
            const tableBody = container.querySelector(`#${prefix}_table_body`);
            const maxItems  = 5;
            const counts    = { argument:0, ground:0, warrant:0, total:0 };

            function getSelectedType() { const c=container.querySelector(`input[name="${prefix}_type"]:checked`); return c?c.value:(prefix==='ideal'?'argument':'ground'); }
            function updateAddState() { addBtn.disabled = counts.total >= maxItems; }
            function updateTypeColumn() {
                const rows=Array.from(tableBody.querySelectorAll('tr'));
                const typeOrder=['argument','ground','warrant'];
                const sortedRows=rows.sort((a,b)=>typeOrder.indexOf(a.getAttribute('data-type'))-typeOrder.indexOf(b.getAttribute('data-type')));
                sortedRows.forEach(row=>tableBody.appendChild(row));
                sortedRows.forEach(row=>{const tc=row.querySelector('td:first-child');if(tc){tc.removeAttribute('rowspan');tc.style.display='';}});
                let ct=null,ctc=null,rc=0;
                sortedRows.forEach(row=>{const type=row.getAttribute('data-type'),tc=row.querySelector('td:first-child');if(type!==ct){if(ctc&&rc>1)ctc.setAttribute('rowspan',rc);ct=type;ctc=tc;rc=1;tc.style.display='';}else{rc++;tc.style.display='none';}});
                if(ctc&&rc>1)ctc.setAttribute('rowspan',rc);
            }
            function addRow() {
                const type=getSelectedType(),text=inputText.value.trim();
                if(!text){inputText.focus();return;}
                if(counts.total>=maxItems)return;
                const index=counts[type];
                let label,inputName,feedName,keyName;
                if(type==='argument'){label='Argument';inputName=`argument_${prefix}[]`;feedName=`argument_feed_${prefix}[]`;keyName=`kunci_argument_${prefix}`;}
                else if(type==='ground'){label='Ground';inputName=`ground_${prefix}[]`;feedName=`ground_feed_${prefix}[]`;keyName=`kunci_ground_${prefix}`;}
                else{label='Warrant';inputName=`warrant_${prefix}[]`;feedName=`warrant_feed_${prefix}[]`;keyName=`kunci_warrant_${prefix}`;}
                const row=document.createElement('tr');
                row.setAttribute('data-type',type);
                row.innerHTML=`<td><span class="ll-type-badge ${type}">${label}</span></td><td><div class="ll-input-group"><span class="ll-input-group-label">${label}</span><input type="text" name="${inputName}" class="ll-input" value="${text}" required></div><div class="ll-input-group" style="margin-bottom:0;"><span class="ll-input-group-label">Feedback ${label}</span><input type="text" name="${feedName}" class="ll-input" required></div></td><td style="text-align:center;"><input type="radio" name="${keyName}" value="${index}" class="kunci-radio" required style="accent-color:#534ab7;width:15px;height:15px;"></td><td style="text-align:center;"><button type="button" class="ll-btn-danger delete-row-btn"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg></button></td>`;
                tableBody.appendChild(row);
                if(counts[type]===0){const fk=row.querySelector(`input[name="${keyName}"]`);if(fk){fk.checked=true;const fi=row.querySelectorAll('input[type="text"]')[1];if(fi){fi.value='TRUE';fi.setAttribute('readonly','readonly');fi.style.background='#f0edfb';}}}
                counts[type]+=1;counts.total+=1;inputText.value='';updateTypeColumn();updateAddState();
            }
            function deleteRow(btn) {
                const row=btn.closest('tr'),type=row.getAttribute('data-type');
                if(counts.total<=0)return;
                row.remove();counts[type]-=1;counts.total-=1;
                const rows=tableBody.querySelectorAll(`tr[data-type="${type}"]`);
                rows.forEach((r,idx)=>{const rd=r.querySelector('input[type="radio"]');if(rd)rd.value=idx;});
                const kn=type==='argument'?`kunci_argument_${prefix}`:type==='ground'?`kunci_ground_${prefix}`:`kunci_warrant_${prefix}`;
                const cr=tableBody.querySelector(`input[name="${kn}"]:checked`);
                if(!cr&&rows.length>0){const fr=rows[0].querySelector(`input[name="${kn}"]`);if(fr)fr.checked=true;}
                updateTypeColumn();updateAddState();
            }
            tableBody.addEventListener('click',function(e){if(e.target.classList.contains('delete-row-btn')||e.target.closest('.delete-row-btn')){deleteRow(e.target.closest('.delete-row-btn')||e.target);}});
            tableBody.addEventListener('change',function(e){if(e.target.type==='radio'&&e.target.classList.contains('kunci-radio')){const kn=e.target.name;tableBody.querySelectorAll(`input[name="${kn}"]`).forEach(radio=>{const fi=radio.closest('tr').querySelectorAll('input[type="text"]')[1];if(radio.checked){fi.value='TRUE';fi.setAttribute('readonly','readonly');fi.style.background='#f0edfb';}else{if(fi.value==='TRUE')fi.value='';fi.removeAttribute('readonly');fi.style.background='';}});}});
            addBtn.addEventListener('click',addRow);
            updateTypeColumn();updateAddState();
        }
        setupReconFlow('normal');
        setupReconFlow('ideal');

        document.getElementById('claimForm').addEventListener('submit',function(event){
            const sel=formatSelect.value;
            if(sel==='normal'){const c=document.getElementById('normalReconContainer');const rows=c?c.querySelectorAll('tbody tr'):[];const gr=c?c.querySelectorAll('tbody tr[data-type="ground"]'):[];const wr=c?c.querySelectorAll('tbody tr[data-type="warrant"]'):[];if(rows.length!==5||gr.length<1||wr.length<1){event.preventDefault();alert('Total Ground + Warrant harus 5.');return;}}
            else if(sel==='ideal'){const c=document.getElementById('idealReconContainer');const rows=c?c.querySelectorAll('tbody tr'):[];const ar=c?c.querySelectorAll('tbody tr[data-type="argument"]'):[];const gr=c?c.querySelectorAll('tbody tr[data-type="ground"]'):[];const wr=c?c.querySelectorAll('tbody tr[data-type="warrant"]'):[];if(rows.length!==5){event.preventDefault();alert('Total Argument + Ground + Warrant harus 5.');return;}if(ar.length<1){event.preventDefault();alert('Harus ada minimal 1 Argument.');return;}if(gr.length<1){event.preventDefault();alert('Harus ada minimal 1 Ground.');return;}if(wr.length<1){event.preventDefault();alert('Harus ada minimal 1 Warrant.');return;}}
            if(sel==='default'){formatDefaultContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=false);formatNormalContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);formatIdealContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);}
            else if(sel==='normal'){formatNormalContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=false);formatDefaultContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);formatIdealContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);}
            else if(sel==='ideal'){formatIdealContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=false);formatDefaultContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);formatNormalContainer.querySelectorAll('input,textarea,select').forEach(el=>el.disabled=true);}
        });

        let normalGroundIndex = 4;
        let normalWarrantIndex = 4;
    });
</script>

@if (session('error_data'))
    <script>
        let errorData = {!! json_encode(session('error_data')) !!}
        let result_data_texts = {!! json_encode(session('result_data_texts')) !!}
        document.addEventListener('DOMContentLoaded', function() {
            analyzeSession(result_data_texts, errorData);
        });
    </script>
@endif
@endsection