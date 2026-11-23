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
    .ll-title { font-size: 26px; font-weight: 700; color: #16143a; letter-spacing: -0.5px; }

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

    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 22px; }
    .ll-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-input, .ll-select {
        width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 11px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px;
        outline: none; transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .ll-input::placeholder { color: #c4c0e8; }
    .ll-input:focus, .ll-select:focus {
        border-color: #534ab7; background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }

    /* ── Frame preview ── */
    .ll-frame-preview-label {
        font-size: 12px; color: #9d99c4; margin-top: 10px; margin-bottom: 8px;
    }
    .ll-frame-preview-box {
        width: 100px; height: 100px;
        border-radius: 12px;
        background: #faf9ff; border: 1.5px solid #f0edfb;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
    }
    .ll-frame-preview-box img {
        max-width: 100%; max-height: 100%; object-fit: contain;
    }

    /* ── Select2 overrides ── */
    .select2-container { width: 100% !important; }
    .select2-container .select2-selection--single {
        height: 44px !important;
        border: 1.5px solid #e8e4f8 !important; border-radius: 10px !important;
        box-shadow: none !important; background: #faf9ff !important;
        display: flex !important; align-items: center !important;
        font-family: 'Inter', sans-serif;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 44px !important; padding-left: 14px !important; padding-right: 30px !important;
        color: #16143a !important; font-size: 14px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important; right: 8px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #534ab7 !important; box-shadow: 0 0 0 3px rgba(83,74,183,.1) !important;
    }
    .select2-dropdown {
        border: 1.5px solid #e8e4f8 !important; border-radius: 10px !important;
        font-family: 'Inter', sans-serif; font-size: 14px;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #534ab7 !important; color: #fff !important;
    }

    /* ── Actions ── */
    .ll-actions {
        display: flex; gap: 10px; justify-content: flex-end;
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
        <div class="ll-title">Edit Frame</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">
            <form action="{{ route('asesor.gamification.frame.update') }}" method="post" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="ll-alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {!! Form::hidden('id', $datas->id) !!}

                <div class="ll-field">
                    <label class="ll-label" for="picture_select">Frame Picture</label>
                    <select name="picture_select" id="picture_select" class="ll-select">
                        @foreach ($images as $id => $image)
                            <option value="frames/{{ $image->getFilename() }}"
                                data-img_src="{{ asset('assets/img/frames/' . $image->getFilename()) }}"
                                {{ $datas->frame_picture == 'frames/' . $image->getFilename() ? 'selected' : '' }}>
                                {{ $image->getFilename() }}
                            </option>
                        @endforeach
                    </select>

                    @if ($datas->frame_picture)
                        <div class="ll-frame-preview-label">Current Picture</div>
                        <div class="ll-frame-preview-box">
                            <img src="{{ asset('assets/img/' . $datas->frame_picture) }}" alt="Current frame Picture">
                        </div>
                    @endif
                </div>

                <div class="ll-field">
                    <label class="ll-label" for="require_star">Require Star</label>
                    {!! Form::number('require_star', $datas->require_star, [
                        'class' => 'll-input',
                        'required' => 'required',
                        'min' => 1,
                        'id' => 'require_star',
                    ]) !!}
                </div>

                <div class="ll-actions">
                    <button class="ll-btn-save" type="submit">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ __('save') }}
                    </button>
                    <a href="{{ route('asesor.gamification.frame.index') }}" class="ll-btn-cancel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/>
                            <polyline points="12 19 5 12 12 5"/>
                        </svg>
                        {{ __('cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/js/select-picture.js') }}"></script>
@endsection