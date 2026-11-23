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
    .ll-actions { display: flex; gap: 10px; margin-top: 6px; }
    .ll-btn-save { display: inline-flex; align-items: center; gap: 7px; background: #534ab7; color: #fff; border: none; border-radius: 10px; padding: 10px 22px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .2s; }
    .ll-btn-save:hover { background: #3f36a0; }
    .ll-btn-cancel { display: inline-flex; align-items: center; gap: 7px; background: transparent; color: #6b7280; border: 1.5px solid #e8e4f8; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all .18s; font-family: 'Inter', sans-serif; }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }
    /* override form-control */
    .ll-card-body .form-control, .ll-card-body select.form-control { font-family:'Inter',sans-serif !important; font-size:14px !important; color:#16143a !important; background:#faf9ff !important; border:1.5px solid #e8e4f8 !important; border-radius:10px !important; padding:11px 14px !important; outline:none !important; transition:border-color .18s,box-shadow .18s !important; width:100% !important; box-shadow:none !important; }
    .ll-card-body .form-control:focus, .ll-card-body select.form-control:focus { border-color:#534ab7 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(83,74,183,.1) !important; }
    /* input-group inside table */
    .ll-card-body .input-group { display:flex; align-items:stretch; border:1.5px solid #e8e4f8; border-radius:10px; overflow:hidden; background:#faf9ff; margin-bottom:8px; }
    .ll-card-body .input-group:last-child { margin-bottom:0; }
    .ll-card-body .input-group:focus-within { border-color:#534ab7; box-shadow:0 0 0 3px rgba(83,74,183,.1); }
    .ll-card-body .input-group .input-group-text { padding:10px 12px; background:#ede9ff; font-size:12px; font-weight:700; color:#534ab7; border:none; border-radius:0; white-space:nowrap; }
    .ll-card-body .input-group .form-control { border:none !important; border-radius:0 !important; background:transparent !important; box-shadow:none !important; padding:10px 12px !important; }
    .ll-card-body .input-group .form-control:focus { box-shadow:none !important; background:transparent !important; }
    /* kunci radio */
    .kunci-radio { accent-color:#534ab7; width:15px; height:15px; cursor:pointer; }
    /* recon table in card */
    .ll-card-body .table { border-collapse:collapse; width:100%; margin-top:14px; }
    .ll-card-body .table thead th { padding:9px 14px; font-size:11px; font-weight:700; letter-spacing:.07em; text-transform:uppercase; color:#9d99c4; background:#faf9ff; border-bottom:1px solid #f0edfb; }
    .ll-card-body .table tbody tr { border-bottom:1px solid #f7f5fd; }
    .ll-card-body .table tbody tr:last-child { border-bottom:none; }
    .ll-card-body .table tbody td { padding:12px 14px; vertical-align:middle; font-size:14px; color:#16143a; }
    /* type-row radio in card */
    .ll-card-body .form-check-label { display:flex; align-items:center; gap:6px; font-size:13px; font-weight:600; color:#534ab7; cursor:pointer; }
    .ll-card-body .form-check-input { accent-color:#534ab7; width:15px; height:15px; margin:0; }
    /* delete btn in table */
    .ll-card-body .btn-danger.btn-sm { display:inline-flex; align-items:center; justify-content:center; background:#fef2f2; color:#dc2626; border:1.5px solid #fca5a5; border-radius:7px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer; transition:all .15s; }
    .ll-card-body .btn-danger.btn-sm:hover { background:#dc2626; color:#fff; border-color:#dc2626; }
    /* kunci label beside radio */
    .ll-kunci-wrap { display:flex; align-items:center; gap:6px; font-size:13px; font-weight:600; color:#534ab7; }
</style>

<div class="ll-root">
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
        <div style="font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px;">{{ __('edit argument') }}</div>
    </div>

    <form id="claimForm" action="{{ route('asesor.soal.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $dataSoal->id }}">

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
                    {!! Form::select('id_lesson', $lessons, $dataSoal->id_lesson ?? null, [
                                'class' => 'form-control',
                                'id' => 'id_lesson',
                                'placeholder' => 'Select Lesson',
                            ]) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('material') }}</label>
                    {!! Form::select('id_material', $pMaterial, $dataSoal->id_material ?? null, [
                        'class' => 'form-control',
                        'id' => 'id_material',
                    ]) !!}
                </div>

                <div class="ll-field">
                    <label class="ll-label">Format Soal</label>
                    {!! Form::select('format_type', [
                        'default' => 'Default',
                        'normal'  => 'Normal',
                        'ideal'   => 'Ideal',
                    ], $claimsData->format_type ?? 'default', [
                        'class' => 'form-control',
                        'id' => 'format_type',
                        'required' => 'required',
                    ]) !!}
                </div>

                <div class="ll-field" style="margin-bottom:0;">
                    <label class="ll-label">{{ __('bahan bacaan') }}</label>
                    {!! Form::textarea('bacaan', $bacaanData->soal_bacaan ?? '', [
                        'class' => 'll-textarea',
                        'rows' => 3,
                    ]) !!}
                    <span class="ll-hint">{{ __('split text note') }}</span>
                </div>

            </div>
        </div>

        {{-- ── Claim (non-ideal) ── --}}
        @if($claimsData->format_type !== 'ideal')
            <div class="ll-card">
                <div class="ll-card-header">{{ __('argument') }}</div>
                <div class="ll-card-body">
                    <div class="ll-field" style="margin-bottom:0;">
                        {!! Form::text('claim', $claimsData->claim, ['class' => 'll-input', 'placeholder' => __('Tulis argumen...')]) !!}
                    </div>
                </div>
            </div>
        @endif

        {{-- ══ IDEAL FORMAT ══ --}}
        @if($claimsData->format_type === 'ideal')
            @php
                $arguments = collect($argumentData ?? []);
                $grounds   = collect($groundData ?? []);
                $warrants  = collect($warrantData ?? []);
                $keyArgumentIndex = 0;
                foreach ($arguments as $idx => $argument) { if ($argument->is_correct == 1) { $keyArgumentIndex = $idx; break; } }
                $keyGroundIndex = 0;
                foreach ($grounds as $idx => $ground) { if ($ground->is_correct == 1) { $keyGroundIndex = $idx; break; } }
                $keyWarrantIndex = 0;
                foreach ($warrants as $idx => $warrant) { if ($warrant->is_correct == 1) { $keyWarrantIndex = $idx; break; } }
            @endphp

            <div class="ll-card" id="idealReconContainer">
                <div class="ll-card-header">{{ __('answer for reconstruction map') }}</div>
                <div class="ll-card-body">

                    <div class="ll-type-row">
                        <label class="ll-type-opt"><input type="radio" name="ideal_type" value="argument" checked> Argument</label>
                        <label class="ll-type-opt"><input type="radio" name="ideal_type" value="ground"> Ground</label>
                        <label class="ll-type-opt"><input type="radio" name="ideal_type" value="warrant"> Warrant</label>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; margin-bottom:4px;">
                        <input type="text" id="ideal_input_text" class="ll-input" placeholder="{{ __('Input argument/ground/warrant') }}" style="flex:1;">
                        <button type="button" id="ideal_add_btn" class="ll-btn-primary">{{ __('save') }}</button>
                    </div>

                    <div class="table-responsive">
                        <table class="ll-recon-table" id="ideal_recon_table">
                            <thead>
                                <tr>
                                    <th style="width:110px;">{{ __('type') }}</th>
                                    <th>{{ __('Input') }}</th>
                                    <th style="width:80px;text-align:center;">{{ __('kunci?') }}</th>
                                    <th style="width:80px;text-align:center;">{{ __('action') }}</th>
                                </tr>
                            </thead>
                            <tbody id="ideal_table_body">
                                @foreach ($arguments as $i => $argument)
                                    <tr data-type="argument">
                                        <td><span class="ll-type-badge argument">Argument</span></td>
                                        <td>
                                            <div class="ll-input-group">
                                                <span class="ll-input-group-label">Argument</span>
                                                {!! Form::text('argument_ideal[]', $argument->claim ?? '', ['class' => 'll-input', 'placeholder' => 'Argument ' . ($i + 1)]) !!}
                                            </div>
                                            <div class="ll-input-group" style="margin-bottom:0;">
                                                <span class="ll-input-group-label">Feedback Argument</span>
                                                {!! Form::text('argument_feed_ideal[]', $argument->feedback ?? '', ['class' => 'll-input feedback-argument', 'placeholder' => 'Feedback Argument ' . ($i + 1)]) !!}
                                            </div>
                                        </td>
                                        <td style="text-align:center;">
                                            <input type="radio" name="kunci_argument_ideal" value="{{ $i }}" {{ $i == $keyArgumentIndex ? 'checked' : '' }} class="kunci-radio" required>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="ll-btn-danger delete-row-btn">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                @foreach ($grounds as $i => $ground)
                                    <tr data-type="ground">
                                        <td><span class="ll-type-badge ground">Ground</span></td>
                                        <td>
                                            <div class="ll-input-group">
                                                <span class="ll-input-group-label">Ground</span>
                                                {!! Form::text('ground_ideal[]', $ground->ground ?? '', ['class' => 'll-input', 'placeholder' => 'Ground ' . ($i + 1)]) !!}
                                            </div>
                                            <div class="ll-input-group" style="margin-bottom:0;">
                                                <span class="ll-input-group-label">Feedback Ground</span>
                                                {!! Form::text('ground_feed_ideal[]', $ground->feedback ?? '', ['class' => 'll-input feedback-ground', 'placeholder' => 'Feedback Ground ' . ($i + 1)]) !!}
                                            </div>
                                        </td>
                                        <td style="text-align:center;">
                                            <input type="radio" name="kunci_ground_ideal" value="{{ $i }}" {{ $i == $keyGroundIndex ? 'checked' : '' }} class="kunci-radio" required>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="ll-btn-danger delete-row-btn">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                @foreach ($warrants as $i => $warrant)
                                    <tr data-type="warrant">
                                        <td><span class="ll-type-badge warrant">Warrant</span></td>
                                        <td>
                                            <div class="ll-input-group">
                                                <span class="ll-input-group-label">Warrant</span>
                                                {!! Form::text('warrant_ideal[]', $warrant->warrant ?? '', ['class' => 'll-input', 'placeholder' => 'Warrant ' . ($i + 1)]) !!}
                                            </div>
                                            <div class="ll-input-group" style="margin-bottom:0;">
                                                <span class="ll-input-group-label">Feedback Warrant</span>
                                                {!! Form::text('warrant_feed_ideal[]', $warrant->feedback ?? '', ['class' => 'll-input feedback-warrant', 'placeholder' => 'Feedback Warrant ' . ($i + 1)]) !!}
                                            </div>
                                        </td>
                                        <td style="text-align:center;">
                                            <input type="radio" name="kunci_warrant_ideal" value="{{ $i }}" {{ $i == $keyWarrantIndex ? 'checked' : '' }} class="kunci-radio" required>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="ll-btn-danger delete-row-btn">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- ══ NORMAL FORMAT ══ --}}
        @elseif($claimsData->format_type === 'normal')
            @php
                $grounds  = collect($groundData ?? []);
                $warrants = collect($warrantData ?? []);
                $keyGroundIndex = 0;
                foreach ($grounds as $idx => $ground) { if ($ground->is_correct == 1) { $keyGroundIndex = $idx; break; } }
                $keyWarrantIndex = 0;
                foreach ($warrants as $idx => $warrant) { if ($warrant->is_correct == 1) { $keyWarrantIndex = $idx; break; } }
            @endphp

            <div class="ll-card" id="normalReconContainer">
                <div class="ll-card-header">{{ __('answer for reconstruction map') }}</div>
                <div class="ll-card-body">

                    <div class="ll-type-row">
                        <label class="ll-type-opt"><input type="radio" name="normal_type" value="ground" checked> Ground</label>
                        <label class="ll-type-opt"><input type="radio" name="normal_type" value="warrant"> Warrant</label>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; margin-bottom:4px;">
                        <input type="text" id="normal_input_text" class="ll-input" placeholder="{{ __('Input ground/warrant') }}" style="flex:1;">
                        <button type="button" id="normal_add_btn" class="ll-btn-primary">{{ __('save') }}</button>
                    </div>

                    <div class="table-responsive">
                        <table class="ll-recon-table" id="normal_recon_table">
                            <thead>
                                <tr>
                                    <th style="width:110px;">Type</th>
                                    <th>Input</th>
                                    <th style="width:80px;text-align:center;">Key?</th>
                                    <th style="width:80px;text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="normal_table_body">
                                @foreach ($grounds as $i => $ground)
                                    <tr data-type="ground">
                                        <td><span class="ll-type-badge ground">Ground</span></td>
                                        <td>
                                            <div class="ll-input-group">
                                                <span class="ll-input-group-label">Ground</span>
                                                {!! Form::text('ground_normal[]', $ground->ground ?? '', ['class' => 'll-input', 'placeholder' => 'Ground ' . ($i + 1)]) !!}
                                            </div>
                                            <div class="ll-input-group" style="margin-bottom:0;">
                                                <span class="ll-input-group-label">Feedback Ground</span>
                                                {!! Form::text('ground_feed_normal[]', $ground->feedback ?? '', ['class' => 'll-input feedback-ground', 'placeholder' => 'Feedback Ground ' . ($i + 1)]) !!}
                                            </div>
                                        </td>
                                        <td style="text-align:center;">
                                            <input type="radio" name="kunci_ground_normal" value="{{ $i }}" {{ $i == $keyGroundIndex ? 'checked' : '' }} class="kunci-radio" required>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="ll-btn-danger delete-row-btn">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                @foreach ($warrants as $i => $warrant)
                                    <tr data-type="warrant">
                                        <td><span class="ll-type-badge warrant">Warrant</span></td>
                                        <td>
                                            <div class="ll-input-group">
                                                <span class="ll-input-group-label">Warrant</span>
                                                {!! Form::text('warrant_normal[]', $warrant->warrant ?? '', ['class' => 'll-input', 'placeholder' => 'Warrant ' . ($i + 1)]) !!}
                                            </div>
                                            <div class="ll-input-group" style="margin-bottom:0;">
                                                <span class="ll-input-group-label">Feedback Warrant</span>
                                                {!! Form::text('warrant_feed_normal[]', $warrant->feedback ?? '', ['class' => 'll-input feedback-warrant', 'placeholder' => 'Feedback Warrant ' . ($i + 1)]) !!}
                                            </div>
                                        </td>
                                        <td style="text-align:center;">
                                            <input type="radio" name="kunci_warrant_normal" value="{{ $i }}" {{ $i == $keyWarrantIndex ? 'checked' : '' }} class="kunci-radio" required>
                                        </td>
                                        <td style="text-align:center;">
                                            <button type="button" class="ll-btn-danger delete-row-btn">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- ══ DEFAULT FORMAT ══ --}}
        @else
            @php
                $selectedRowIndex = null;
                foreach ($combinedData as $idx => $item) {
                    $isGroundCorrect  = (int) ($item['ground']->is_correct ?? 0) === 1;
                    $isWarrantCorrect = (int) ($item['warrant']->is_correct ?? 0) === 1;
                    if ($isGroundCorrect && $isWarrantCorrect) { $selectedRowIndex = (string) $idx; break; }
                }
                if ($selectedRowIndex === null) {
                    foreach ($combinedData as $idx => $item) {
                        $isGroundCorrect  = (int) ($item['ground']->is_correct ?? 0) === 1;
                        $isWarrantCorrect = (int) ($item['warrant']->is_correct ?? 0) === 1;
                        if ($isGroundCorrect || $isWarrantCorrect) { $selectedRowIndex = (string) $idx; break; }
                    }
                }
            @endphp

            @foreach ($combinedData as $i => $data)
                @php
                    $rowIndex  = (string) $loop->index;
                    $isChecked = ((string) $rowIndex === (string) $selectedRowIndex) ? 'checked' : '';
                @endphp
                <div class="ll-card">
                    <div class="ll-card-header" style="justify-content:space-between;">
                        <span>{{ __('answer for reconstruction map') }} #{{ $loop->iteration }}</span>
                        <label class="ll-radio-wrap">
                            <input type="radio" name="kunci" id="kunci-{{ $data['ground']->id }}"
                                value="{{ $rowIndex }}" {!! $isChecked !!} class="kunci-radio"
                                data-index="{{ $loop->index }}" required>
                            {{ __('kunci') }}?
                        </label>
                    </div>
                    <div class="ll-card-body">
                        <input type="hidden" name="row_ids[]" value="{{ $rowIndex }}">
                        <input type="hidden" name="ground_ids[{{ $rowIndex }}]" value="{{ $data['ground']->id }}">
                        <input type="hidden" name="warrant_ids[{{ $rowIndex }}]" value="{{ $data['warrant']->id ?? '' }}">
                        <input type="hidden" name="feedback_ids[{{ $rowIndex }}]" value="{{ $data['feedback']->id ?? '' }}">

                        <div class="ll-input-group">
                            <span class="ll-input-group-label">Ground</span>
                            {!! Form::text('ground[' . $rowIndex . ']', $data['ground']->ground ?? '', ['class' => 'll-input', 'placeholder' => 'Ground ' . ($loop->index + 1), 'required' => 'required']) !!}
                        </div>
                        <div class="ll-input-group" style="margin-bottom:14px;">
                            <span class="ll-input-group-label">Feedback Ground</span>
                            {!! Form::text('ground_feed[' . $rowIndex . ']', $data['feedback']->ground_feed ?? '', ['class' => 'll-input feedback-ground', 'placeholder' => 'Feedback Ground ' . ($loop->index + 1), 'required' => 'required', 'data-index' => $loop->index, $data['ground']->is_correct == 1 ? 'readonly' : '']) !!}
                        </div>
                        <div class="ll-input-group">
                            <span class="ll-input-group-label">Warrant</span>
                            {!! Form::text('warrant[' . $rowIndex . ']', $data['warrant']->warrant ?? '', ['class' => 'll-input', 'placeholder' => 'Warrant ' . ($loop->index + 1), 'required' => 'required']) !!}
                        </div>
                        <div class="ll-input-group" style="margin-bottom:0;">
                            <span class="ll-input-group-label">Feedback Warrant</span>
                            {!! Form::text('warrant_feed[' . $rowIndex . ']', $data['feedback']->warrant_feed ?? '', ['class' => 'll-input feedback-warrant', 'placeholder' => 'Feedback Warrant ' . ($loop->index + 1), 'required' => 'required', 'data-index' => $loop->index, $data['warrant']->is_correct == 1 ? 'readonly' : '']) !!}
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

        <div class="ll-actions">
            <button class="ll-btn-save" type="submit">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ __('save') }}
            </button>
            <a href="{{ route('asesor.soal.index') }}" class="ll-btn-cancel">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                {{ __('cancel') }}
            </a>
        </div>

    </form>
</div>

<script src="{{ asset('assets/js/asesor/soal/edit_js.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let generateUrl = "{{ route('admin.soal.renderAnalyze') }}";
        const lessons = @json($lessons);
        const materialSelect = document.getElementById('id_material');
        const lessonInput = document.getElementById('lesson_name');

        if (materialSelect) {
            materialSelect.addEventListener('change', function() {
                const materialId = this.value;
                const lessonName = lessons[materialId] || '';
                lessonInput.value = lessonName;
            });

            const initialMaterialId = materialSelect.value;
            if (initialMaterialId) {
                lessonInput.value = lessons[initialMaterialId] || '';
            }
        } else {
            console.error("Material select element not found.");
        }

        function setupReconFlow(prefix) {
            const container = document.getElementById(`${prefix}ReconContainer`);
            if (!container) {
                return;
            }

            const inputText = container.querySelector(`#${prefix}_input_text`);
            const addBtn = container.querySelector(`#${prefix}_add_btn`);
            const tableBody = container.querySelector(`#${prefix}_table_body`);
            const maxItems = 5;
            const counts = {
                argument: tableBody.querySelectorAll('tr[data-type="argument"]').length,
                ground: tableBody.querySelectorAll('tr[data-type="ground"]').length,
                warrant: tableBody.querySelectorAll('tr[data-type="warrant"]').length,
                total: tableBody.querySelectorAll('tr').length,
            };

            function getSelectedType() {
                const checked = container.querySelector(`input[name="${prefix}_type"]:checked`);
                return checked ? checked.value : (prefix === 'ideal' ? 'argument' : 'ground');
            }

            function updateAddState() {
                addBtn.disabled = counts.total >= maxItems;
            }

            function updateTypeColumn() {
                const rows = Array.from(tableBody.querySelectorAll('tr'));
                const typeOrder = ['argument', 'ground', 'warrant'];
                const sortedRows = rows.sort((a, b) => typeOrder.indexOf(a.getAttribute('data-type')) - typeOrder.indexOf(b.getAttribute('data-type')));
                sortedRows.forEach(row => tableBody.appendChild(row));
                sortedRows.forEach(row => { const typeCell = row.querySelector('td:first-child'); if (typeCell) { typeCell.removeAttribute('rowspan'); typeCell.style.display = ''; } });
                let currentType = null, currentTypeCell = null, rowspanCount = 0;
                sortedRows.forEach((row) => {
                    const type = row.getAttribute('data-type');
                    const typeCell = row.querySelector('td:first-child');
                    if (type !== currentType) {
                        if (currentTypeCell && rowspanCount > 1) currentTypeCell.setAttribute('rowspan', rowspanCount);
                        currentType = type; currentTypeCell = typeCell; rowspanCount = 1; typeCell.style.display = '';
                    } else { rowspanCount++; typeCell.style.display = 'none'; }
                });
                if (currentTypeCell && rowspanCount > 1) currentTypeCell.setAttribute('rowspan', rowspanCount);
            }

            function ensureKeyDefault(type) {
                const keyName = `kunci_${type}_${prefix}`;
                const radios = container.querySelectorAll(`input[name="${keyName}"]`);
                if (radios.length > 0 && !Array.from(radios).some(r => r.checked)) {
                    radios[0].checked = true;
                    radios[0].dispatchEvent(new Event('change', { bubbles: true }));
                }
            }

            function addRow() {
                const type = getSelectedType();
                const text = inputText.value.trim();
                if (!text) { inputText.focus(); return; }
                if (counts.total >= maxItems) return;
                const index = counts[type];
                let label, inputName, feedName, keyName;
                if (type === 'argument') { label = 'Argument'; inputName = `argument_${prefix}[]`; feedName = `argument_feed_${prefix}[]`; keyName = `kunci_argument_${prefix}`; }
                else if (type === 'ground') { label = 'Ground'; inputName = `ground_${prefix}[]`; feedName = `ground_feed_${prefix}[]`; keyName = `kunci_ground_${prefix}`; }
                else { label = 'Warrant'; inputName = `warrant_${prefix}[]`; feedName = `warrant_feed_${prefix}[]`; keyName = `kunci_warrant_${prefix}`; }
                const badgeClass = type === 'argument' ? 'argument' : type === 'ground' ? 'ground' : 'warrant';
                const row = document.createElement('tr');
                row.setAttribute('data-type', type);
                row.innerHTML = `<td><span class="ll-type-badge ${badgeClass}">${label}</span></td><td><div class="ll-input-group"><span class="ll-input-group-label">${label}</span><input type="text" name="${inputName}" class="ll-input" value="${text}" required></div><div class="ll-input-group" style="margin-bottom:0;"><span class="ll-input-group-label">Feedback ${label}</span><input type="text" name="${feedName}" class="ll-input" required></div></td><td style="text-align:center;"><input type="radio" name="${keyName}" value="${index}" class="kunci-radio" required></td><td style="text-align:center;"><button type="button" class="ll-btn-danger delete-row-btn"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg></button></td>`;
                tableBody.appendChild(row);
                if (counts[type] === 0) {
                    const firstKey = row.querySelector(`input[name="${keyName}"]`);
                    if (firstKey) { firstKey.checked = true; const feedbackInput = row.querySelectorAll('input[type="text"]')[1]; if (feedbackInput) { feedbackInput.value = 'TRUE'; feedbackInput.setAttribute('readonly', 'readonly'); feedbackInput.style.background = '#f0edfb'; } }
                }
                counts[type] += 1; counts.total += 1; inputText.value = '';
                updateTypeColumn(); updateAddState();
            }

            function deleteRow(btn) {
                const row = btn.closest('tr');
                const type = row.getAttribute('data-type');
                if (counts.total <= 0) return;
                row.remove(); counts[type] -= 1; counts.total -= 1;
                const rows = tableBody.querySelectorAll(`tr[data-type="${type}"]`);
                rows.forEach((r, idx) => { const radio = r.querySelector('input[type="radio"]'); if (radio) radio.value = idx; });
                ensureKeyDefault(type); updateTypeColumn(); updateAddState();
            }

            tableBody.addEventListener('click', function(e) {
                if (e.target.classList.contains('delete-row-btn') || e.target.closest('.delete-row-btn')) {
                    const btn = e.target.closest('.delete-row-btn') || e.target;
                    deleteRow(btn);
                }
            });

            tableBody.addEventListener('change', function(e) {
                if (e.target.type === 'radio' && e.target.classList.contains('kunci-radio')) {
                    const keyName = e.target.name;
                    const allRadios = tableBody.querySelectorAll(`input[name="${keyName}"]`);
                    allRadios.forEach(radio => {
                        const row = radio.closest('tr');
                        const feedbackInput = row.querySelectorAll('input[type="text"]')[1];
                        if (radio.checked) { feedbackInput.value = 'TRUE'; feedbackInput.setAttribute('readonly', 'readonly'); feedbackInput.style.background = '#f0edfb'; }
                        else { if (feedbackInput.value === 'TRUE') feedbackInput.value = ''; feedbackInput.removeAttribute('readonly'); feedbackInput.style.background = ''; }
                    });
                }
            });

            function initializeFeedback() {
                const allRadios = tableBody.querySelectorAll('input[type="radio"].kunci-radio');
                allRadios.forEach(radio => {
                    if (radio.checked) {
                        const row = radio.closest('tr');
                        const feedbackInput = row.querySelectorAll('input[type="text"]')[1];
                        if (feedbackInput) { feedbackInput.value = 'TRUE'; feedbackInput.setAttribute('readonly', 'readonly'); feedbackInput.style.background = '#f0edfb'; }
                    }
                });
            }

            addBtn.addEventListener('click', addRow);
            if (prefix === 'ideal') { ensureKeyDefault('argument'); ensureKeyDefault('ground'); ensureKeyDefault('warrant'); }
            else { ensureKeyDefault('ground'); ensureKeyDefault('warrant'); }
            initializeFeedback();
            updateTypeColumn();
            updateAddState();
        }

        setupReconFlow('normal');
        setupReconFlow('ideal');

        const form = document.getElementById('claimForm');
        if (form) {
            form.addEventListener('submit', function(event) {
                const formatType = document.getElementById('format_type')?.value;
                if (formatType === 'normal') {
                    const container = document.getElementById('normalReconContainer');
                    const rows = container ? container.querySelectorAll('tbody tr') : [];
                    const groundRows = container ? container.querySelectorAll('tbody tr[data-type="ground"]') : [];
                    const warrantRows = container ? container.querySelectorAll('tbody tr[data-type="warrant"]') : [];
                    if (rows.length !== 5 || groundRows.length < 1 || warrantRows.length < 1) { event.preventDefault(); alert('Total Ground + Warrant harus 5 dan minimal 1 Ground serta 1 Warrant.'); }
                } else if (formatType === 'ideal') {
                    const container = document.getElementById('idealReconContainer');
                    const rows = container ? container.querySelectorAll('tbody tr') : [];
                    const argumentRows = container ? container.querySelectorAll('tbody tr[data-type="argument"]') : [];
                    const groundRows = container ? container.querySelectorAll('tbody tr[data-type="ground"]') : [];
                    const warrantRows = container ? container.querySelectorAll('tbody tr[data-type="warrant"]') : [];
                    if (rows.length !== 5) { event.preventDefault(); alert('Total Argument + Ground + Warrant harus 5.'); return; }
                    if (argumentRows.length < 1) { event.preventDefault(); alert('Harus ada minimal 1 Argument.'); return; }
                    if (groundRows.length < 1) { event.preventDefault(); alert('Harus ada minimal 1 Ground.'); return; }
                    if (warrantRows.length < 1) { event.preventDefault(); alert('Harus ada minimal 1 Warrant.'); return; }
                }
            });
        }
    });
</script>
@endsection