@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .sl-root { font-family: 'Inter', sans-serif; }

    .sl-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .sl-title {
        font-size: 26px;
        font-weight: 700;
        color: #16143a;
        letter-spacing: -0.5px;
    }

    .sl-card {
        background: #fff;
        border: 1px solid #ebe8f8;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
        padding: 28px;
    }

    .sl-form-group { margin-bottom: 20px; }

    .sl-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #9d99c4;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 6px;
    }

    .sl-form-control {
        width: 100%;
        padding: 10px 14px;
        border-radius: 9px;
        border: 1.5px solid #e2dff5;
        font-size: 14px;
        transition: .15s;
    }

    .sl-form-control:focus {
        outline: none;
        border-color: #534ab7;
        box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.15);
    }

    .sl-alert-danger {
        background: #fff5f5;
        color: #e11d48;
        border: 1px solid #ffe4e6;
        border-radius: 10px;
        padding: 14px 18px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .sl-btn-save {
        background: #534ab7;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 22px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .sl-btn-save:hover { background: #4138a3; }

    .sl-btn-cancel {
        background: transparent;
        border: 1.5px solid #e2dff5;
        color: #9d99c4;
        border-radius: 9px;
        padding: 9px 22px;
        font-size: 14px;
        text-decoration: none;
        font-weight: 600;
    }

    .sl-btn-cancel:hover {
        background: #faf9ff;
        color: #6b68a8;
    }

    .password-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .password-wrapper img {
        width: 20px;
        cursor: pointer;
    }

    .note-text {
        font-size: 12px;
        color: #e11d48;
        margin-top: 4px;
        display: block;
    }
</style>

<div class="sl-root">
    <div class="sl-header">
        <div class="sl-title">{{ __('edit pengguna') }}</div>
    </div>

    <div class="sl-card">
        <form action="{{ route('admin.user.update') }}" method="post">
            @csrf
            {!! Form::hidden('id', $data->id) !!}

            @if ($errors->any())
                <div class="sl-alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="sl-form-group">
                <label>Email</label>
                {!! Form::text('email', $data->email, ['class' => 'sl-form-control', 'disabled' => true]) !!}
            </div>

            <div class="sl-form-group">
                <label>{{ __('nama') }}</label>
                {!! Form::text('nama', $data->nama, ['class' => 'sl-form-control']) !!}
            </div>

            <div class="sl-form-group">
                <label for="user_password">{{ __('password') }}</label>
                <div class="password-wrapper">
                    {!! Form::password('password', [
                        'class' => 'sl-form-control',
                        'id' => 'user_password',
                        'style' => 'flex:1;',
                    ]) !!}

                    <i id="show-password"
                        onclick="showHidePassword('hide-password', 'show-password', 'user_password')"
                        hidden>
                        <img src="https://account.mekari.com/assets/show_password-3187081faee0a6e4e60e67889f02e22e3856afe99910d633c40b379ff73e33a5.svg">
                    </i>

                    <i id="hide-password"
                        onclick="showHidePassword('hide-password', 'show-password', 'user_password')">
                        <img src="https://account.mekari.com/assets/hide_password-c363e3c3f6fbe8375e00355fa7df99afa9d04f5d9e4a12b476ee2b3ca5664b2c.svg">
                    </i>
                </div>
                <span class="note-text">{{ __('note for change password') }}</span>
            </div>

            <div class="sl-form-group">
                <label>{{ __('level') }}</label>
                {!! Form::select('level', [
                    '1' => 'Super Admin',
                    '2' => 'Asesor',
                    '3' => 'Peserta'
                ], $data->level, ['class' => 'sl-form-control']) !!}
            </div>

            <div style="display:flex; gap:12px; margin-top: 28px;">
                <button class="sl-btn-save" type="submit">{{ __('save') }}</button>
                <a href="{{ route('admin.user.index') }}" class="sl-btn-cancel">{{ __('cancel') }}</a>
            </div>

        </form>
    </div>
</div>

@endsection

<script src="{{ asset('assets/js/admin/user/user_js.js') }}"></script>