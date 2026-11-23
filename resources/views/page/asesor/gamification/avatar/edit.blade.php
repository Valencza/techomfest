@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family: 'Inter', sans-serif; }

    .sl-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    }

    .sl-title {
        font-size:26px;
        font-weight:700;
        color:#16143a;
    }

    .sl-card {
        background:#fff;
        border:1px solid #ebe8f8;
        border-radius:16px;
        padding:26px;
        box-shadow:0 2px 8px rgba(83,74,183,.07);
    }

    .sl-form-group {
        margin-bottom:20px;
    }

    .sl-form-group label {
        font-size:13px;
        font-weight:700;
        color:#9d99c4;
        text-transform:uppercase;
        margin-bottom:6px;
        display:block;
    }

    .sl-form-control {
        width:100%;
        border:1.5px solid #e2dff5;
        border-radius:9px;
        padding:10px 14px;
        font-size:14px;
        color:#16143a;
    }

    .sl-form-control:focus {
        outline:none;
        border-color:#534ab7;
        box-shadow:0 0 0 3px rgba(83,74,183,.15);
    }

    .sl-alert {
        background:#fff5f5;
        border:1px solid #fecaca;
        color:#dc2626;
        border-radius:10px;
        padding:14px 18px;
        margin-bottom:18px;
    }

    .sl-actions {
        display:flex;
        justify-content:flex-end;
        gap:10px;
        margin-top:20px;
    }

    .sl-btn-primary {
        background:#534ab7;
        color:#fff;
        border:none;
        border-radius:9px;
        padding:10px 20px;
        font-weight:600;
        font-size:14px;
    }

    .sl-btn-primary:hover {
        background:#3f36a0;
    }

    .sl-btn-secondary {
        background:#fff;
        border:1.5px solid #e2dff5;
        color:#9d99c4;
        border-radius:9px;
        padding:10px 20px;
        font-weight:600;
        font-size:14px;
        text-decoration:none;
    }

    .sl-btn-secondary:hover {
        background:#f5f3ff;
        color:#534ab7;
    }

    .sl-preview {
        margin-top:12px;
        display:flex;
        align-items:center;
        gap:12px;
    }

    .sl-avatar-preview {
        width:70px;
        height:70px;
        border-radius:50%;
        object-fit:cover;
        border:3px solid #ede9ff;
    }
</style>

<div class="sl-root">

    <div class="sl-header">
        <div class="sl-title">{{ __('gamification.edit avatar') }}</div>
    </div>

    <div class="sl-card">
        <form action="{{ route('asesor.gamification.avatar.update') }}" method="post" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="sl-alert">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {!! Form::hidden('id', $datas->id) !!}

            <div class="sl-form-group">
                <label for="id_level">{{ __("level") }}</label>
                <select name="id_level" id="id_level" class="sl-form-control">
                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}" {{ $level->id === $datas->id_level ? 'selected' : '' }}>
                            {{ $level->level_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sl-form-group">
                <label for="picture_select">{{ __("gamification.avatar picture") }}</label>
                <select name="picture_select" id="picture_select" class="sl-form-control">
                    @foreach ($images as $id => $image)
                        <option value="avatars/{{ $image->getFilename() }}"
                            data-img_src="{{ asset('assets/img/avatars/' . $image->getFilename()) }}"
                            {{ $datas->avatar_picture == 'avatars/' . $image->getFilename() ? 'selected' : '' }}>
                            {{ $image->getFilename() }}
                        </option>
                    @endforeach
                </select>

                {{-- Preview gambar --}}
                @if ($datas->avatar_picture)
                    <div class="sl-preview">
                        <img src="{{ asset('assets/img/' . $datas->avatar_picture) }}"
                             class="sl-avatar-preview">
                        <span style="font-size:13px;color:#9d99c4;">Current Avatar</span>
                    </div>
                @endif
            </div>

            <div class="sl-actions">
                <button class="sl-btn-primary" type="submit">{{ __("save") }}</button>
                <a href="{{ route('asesor.gamification.avatar.index') }}" class="sl-btn-secondary">
                    {{ __("cancel") }}
                </a>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/js/select-picture.js') }}"></script>
@endsection