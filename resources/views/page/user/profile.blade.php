@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .lf-root { font-family: 'Inter', sans-serif; }
    .lf-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px; }
    .lf-title { font-size:26px; font-weight:700; color:#16143a; letter-spacing:-0.5px; }
    .lf-card { background:#fff; border:1px solid #ebe8f8; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(83,74,183,.07); }
    .lf-card-body { padding:32px 32px 28px; }
    .lf-alert-danger { display:flex; align-items:flex-start; gap:9px; background:#fef2f2; border:1px solid #fecaca; border-radius:10px; padding:12px 15px; font-size:13px; font-weight:500; color:#dc2626; margin-bottom:22px; }
    .lf-alert-danger ul { margin:0; padding-left:16px; }
    .lf-alert-success { display:flex; align-items:center; gap:9px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:12px 15px; font-size:13px; font-weight:500; color:#15803d; margin-bottom:22px; }
    .lf-form { display:flex; flex-direction:column; gap:18px; }
    .lf-field { display:flex; flex-direction:column; gap:7px; }
    .lf-label { font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#6b7280; }
    .lf-note { font-size:12px; color:#ef4444; margin-top:3px; }
    .lf-form .form-control {
        font-family:'Inter',sans-serif !important; font-size:14px !important; font-weight:400 !important;
        color:#16143a !important; background:#f9fafb !important; border:1.5px solid #e2dff5 !important;
        border-radius:10px !important; padding:10px 14px !important; outline:none !important;
        transition:border-color .18s,box-shadow .18s !important; width:100% !important;
    }
    .lf-form .form-control:focus { border-color:#534ab7 !important; background:#fff !important; box-shadow:0 0 0 3px rgba(83,74,183,.1) !important; }
    /* Password field wrapper */
    .lf-pw-wrap { display:flex; align-items:center; gap:0; position:relative; }
    .lf-pw-wrap .form-control { flex:1; padding-right:44px !important; }
    .lf-pw-toggle { position:absolute; right:13px; background:none; border:none; cursor:pointer; padding:0; display:flex; align-items:center; color:#9d99c4; transition:color .15s; }
    .lf-pw-toggle:hover { color:#534ab7; }
    .lf-pw-toggle img { width:20px; height:auto; }
    .lf-divider { height:1px; background:#f0edfb; margin:4px 0; }
    /* Submit button — disabled by default */
    .lf-btn-save {
        display:inline-flex; align-items:center; justify-content:center; gap:7px;
        background:#534ab7; color:#fff; border:none; border-radius:10px;
        padding:12px 32px; font-family:'Inter',sans-serif; font-size:14px; font-weight:600;
        cursor:pointer; transition:all .2s; width:100%; margin-top:8px;
    }
    .lf-btn-save:hover:not(:disabled) { background:#3f36a0; transform:translateY(-1px); }
    .lf-btn-save:disabled, .lf-btn-save.disabled { background:#c4c0e8; cursor:not-allowed; transform:none; }
</style>

<div class="lf-root">
    <div class="lf-header">
        <div class="lf-title">Profile</div>
    </div>

    <div class="lf-card">
        <div class="lf-card-body">
            <form action="{{ url('/profile/update') }}" method="post" class="lf-form">
                @csrf
                {!! Form::hidden('id', $data->id) !!}

                @if ($errors->any())
                    <div class="lf-alert-danger">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @elseif (session('notif'))
                    <div class="lf-alert-success">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        {{ session('notif') }}
                    </div>
                @endif

                <div class="lf-field">
                    <label class="lf-label" for="email">Email</label>
                    {!! Form::text('email', old('email', $data->email ?? ''), ['class' => 'form-control col-form', 'required' => 'required', 'id' => 'email']) !!}
                </div>

                <div class="lf-field">
                    <label class="lf-label" for="user_password">{{ __("password") }}</label>
                    <div class="lf-pw-wrap">
                        {!! Form::password('password', ['class' => 'form-control col-form', 'id' => 'user_password']) !!}
                        <button type="button" class="lf-pw-toggle" id="show-password"
                            onclick="showHidePassword('hide-password', 'show-password', 'user_password')"
                            hidden style="display:none">
                            <img src="https://account.mekari.com/assets/show_password-3187081faee0a6e4e60e67889f02e22e3856afe99910d633c40b379ff73e33a5.svg" alt="Show Password">
                        </button>
                        <button type="button" class="lf-pw-toggle" id="hide-password"
                            onclick="showHidePassword('hide-password', 'show-password', 'user_password')">
                            <img src="https://account.mekari.com/assets/hide_password-c363e3c3f6fbe8375e00355fa7df99afa9d04f5d9e4a12b476ee2b3ca5664b2c.svg" alt="Hide Password">
                        </button>
                    </div>
                    <span class="lf-note">{{ __("note for change password") }}</span>
                </div>

                <div class="lf-field">
                    <label class="lf-label" for="nama">{{ __("nama") }}</label>
                    {!! Form::text('nama', old('nama', $data->nama ?? ''), ['class' => 'form-control col-form', 'required' => 'required', 'id' => 'nama']) !!}
                </div>

                @if ($data->level != '1' && $data->level != '2')
                    <div class="lf-field">
                        <label class="lf-label" for="nim">{{ __("nim") }}</label>
                        {!! Form::number('nim', old('nim', $data->nomor_induk ?? ''), ['class' => 'form-control col-form', 'required' => 'required', 'id' => 'nim']) !!}
                    </div>
                @endif

                <div class="lf-divider"></div>

                <button class="lf-btn-save disabled" id="btn-submit" type="submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    {{ __("save") }}
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('.col-form').each(function() {
            $(this).on('change', function() {
                $('#btn-submit').removeClass('disabled');
            });
        });
    });

    function showHidePassword(hideId, showId, passwordId) {
        var passwordField = document.getElementById(passwordId);
        var hideIcon = document.getElementById(hideId);
        var showIcon = document.getElementById(showId);

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            showIcon.hidden = false;
            showIcon.style.display = '';
            hideIcon.hidden = true;
            hideIcon.style.display = 'none';
        } else {
            passwordField.type = 'password';
            showIcon.hidden = true;
            showIcon.style.display = 'none';
            hideIcon.hidden = false;
            hideIcon.style.display = '';
        }
    }
</script>
@endsection