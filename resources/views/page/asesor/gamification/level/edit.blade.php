@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family:'Inter', sans-serif; }

    .sl-header {
        display:flex; justify-content:space-between; align-items:center;
        margin-bottom:24px;
    }

    .sl-title {
        font-size:26px; font-weight:700; color:#16143a;
    }

    .sl-card {
        background:#fff;
        border:1px solid #ebe8f8;
        border-radius:16px;
        box-shadow:0 2px 8px rgba(83,74,183,.07);
        padding:28px;
    }

    .sl-form-group { margin-bottom:18px; }

    .sl-form-group label {
        display:block;
        font-size:13px;
        font-weight:700;
        color:#9d99c4;
        margin-bottom:6px;
        text-transform:uppercase;
        letter-spacing:.05em;
    }

    .sl-form-control {
        width:100%;
        border:1.5px solid #e2dff5;
        border-radius:9px;
        padding:10px 14px;
        font-size:14px;
        transition:.15s;
    }

    .sl-form-control:focus {
        outline:none;
        border-color:#534ab7;
        box-shadow:0 0 0 3px rgba(83,74,183,.1);
    }

    .sl-alert-danger {
        background:#fff5f5;
        color:#dc2626;
        border:1px solid #fecaca;
        border-radius:10px;
        padding:14px 16px;
        margin-bottom:20px;
    }

    .sl-actions {
        display:flex;
        justify-content:flex-end;
        gap:10px;
        margin-top:20px;
    }

    .sl-btn-save {
        background:#534ab7;
        color:#fff;
        border:none;
        border-radius:9px;
        padding:10px 20px;
        font-weight:600;
        cursor:pointer;
    }

    .sl-btn-save:hover {
        background:#3f36a0;
    }

    .sl-btn-cancel {
        border:1.5px solid #e2dff5;
        border-radius:9px;
        padding:9px 20px;
        text-decoration:none;
        color:#9d99c4;
        font-weight:600;
    }

    .sl-btn-cancel:hover {
        background:#faf9ff;
        color:#534ab7;
    }

    .sl-helper {
        font-size:12px;
        color:#9d99c4;
        margin-top:4px;
    }
</style>

<div class="sl-root">

    <div class="sl-header">
        <div class="sl-title">{{ __('gamification.edit level') }}</div>
    </div>

    <div class="sl-card">
        <form action="{{ route('asesor.gamification.level.update') }}" method="post" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="sl-alert-danger">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {!! Form::hidden('id', $datas->id) !!}

            <div class="sl-form-group">
                <label for="title">{{ __('gamification.title') }}</label>
                <select name="title" id="title" class="sl-form-control">
                    @foreach ($titles as $title)
                        <option value="{{ $title->id }}" {{ $datas->title_id === $title->id ? 'selected' : '' }}>
                            {{ $title->title_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:16px; flex-wrap:wrap;">
                <div class="sl-form-group" style="flex:1; min-width:220px;">
                    <label for="level_name">{{ __('gamification.level name') }}</label>
                    {!! Form::text('level_name', $datas->level_name, [
                        'class' => 'sl-form-control',
                        'required' => 'required',
                        'placeholder' => __('gamification.level name'),
                        'id' => 'level_name',
                    ]) !!}
                    <div class="sl-helper">{{ __('gamification.example') }}: Level 1</div>
                </div>

                <div class="sl-form-group" style="flex:1; min-width:220px;">
                    <label for="required_xp">{{ __('gamification.required XP') }}</label>
                    {!! Form::number('required_xp', $datas->require_xp, [
                        'class' => 'sl-form-control',
                        'required' => 'required',
                        'id' => 'required_xp',
                    ]) !!}
                </div>
            </div>

            <div class="sl-actions">
                <button class="sl-btn-save" type="submit">
                    {{ __("save") }}
                </button>
                <a href="{{ route('asesor.gamification.level.index') }}" class="sl-btn-cancel">
                    {{ __("cancel") }}
                </a>
            </div>

        </form>
    </div>

</div>
@endsection