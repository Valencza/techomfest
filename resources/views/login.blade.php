@extends('layouts.depan')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <div class="lp-root">
        {{-- Background dekoratif --}}
        <div class="lp-bg-blobs">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
        </div>

        <div class="lp-center">
            <div class="lp-card">
                <div class="lp-card-header">
                    <h2 class="lp-title">{{ __('login') }}</h2>
                    <p class="lp-subtitle">{{ __('depan')['login user'] }}</p>
                </div>

                @if (!empty($errors->first()))
                    <div class="lp-alert lp-alert-danger">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $errors->first() }}
                    </div>
                @elseif (!empty(session('notif')))
                    <div class="lp-alert lp-alert-info">{!! session('notif') !!}</div>
                @endif

                <form action="/login" method="POST" class="lp-form">
                    @csrf

                    <div class="lp-field">
                        <label for="email" class="lp-label">{{ __('depan')['alamat email'] }}</label>
                        <div class="lp-input-wrap">
                            <svg class="lp-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="2,4 12,13 22,4"/></svg>
                            <input type="email" class="lp-input" name="email" id="email" required
                                value="{{ old('email') }}" placeholder="{{ __('depan')['alamat email'] }}" autocomplete="email">
                        </div>
                    </div>

                    <div class="lp-field">
                        <label for="password" class="lp-label">{{ __('password') }}</label>
                        <div class="lp-input-wrap">
                            <svg class="lp-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" class="lp-input" name="password" id="password" required
                                placeholder="••••••••" autocomplete="current-password">
                            <button type="button" class="lp-eye-btn" onclick="togglePassword()" tabindex="-1" aria-label="Tampilkan password">
                                <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="lp-btn">
                        {{ __('login') }}
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>

                <p class="lp-footer-text">
                    {{ __('depan')['tidak punya akun'] }}?
                    <a href="/register" class="lp-link">{{ __('depan')['register here'] }}</a>
                </p>
            </div>
        </div>
    </div>

    <style>
        html, body { overflow: hidden !important; height: 100% !important; }
        .content-footer { display: none !important; }
        .layout-wrapper, .layout-container { padding: 0 !important; margin: 0 !important; }
        .layout-page, .content-wrapper { overflow: hidden !important; padding: 0 !important; margin: 0 !important; }
        .container-xxl.flex-grow-1, .container.py-5 { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }

        #layout-navbar {
            position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important;
            width: 100% !important; z-index: 200 !important;
            background: rgba(255,255,255,0.85) !important;
            backdrop-filter: blur(12px) !important;
            box-shadow: 0 1px 0 rgba(0,0,0,0.06) !important;
            border: none !important;
        }
        #layout-navbar .app-brand-text,
        #layout-navbar .nav-item a,
        #layout-navbar .nav-link,
        #layout-navbar a.nav-item { color: #1a1a2e !important; font-weight: 500 !important; }
        #layout-navbar .nav-link:hover, #layout-navbar a.nav-item:hover { color: #534ab7 !important; }
        #layout-navbar .dropdown-menu {
            background: #fff !important; border: 1px solid #e5e7eb !important;
            border-radius: 12px !important; box-shadow: 0 8px 24px rgba(0,0,0,0.10) !important; padding: 6px !important;
        }
        #layout-navbar .dropdown-menu .dropdown-item {
            color: #374151 !important; font-size: 13px !important; font-weight: 500 !important;
            border-radius: 8px !important; padding: 8px 14px !important;
        }
        #layout-navbar .dropdown-menu .dropdown-item:hover { background: #f3f0ff !important; color: #534ab7 !important; }
        #layout-navbar .dropdown-toggle::after { border-color: #6b7280 transparent transparent !important; }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:    #534ab7;
            --accent-hv: #4338ca;
            --accent-lt: #f3f0ff;
            --white:     #ffffff;
            --text:      #1a1a2e;
            --muted:     #6b7280;
            --border:    #e5e7eb;
            --input-bg:  #f9fafb;
        }

        .lp-root {
            font-family: 'Inter', sans-serif;
            position: fixed; inset: 0;
            width: 100vw; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            z-index: 10; overflow: hidden;
            background: #f5f3ff;
        }

        .lp-bg-blobs { position: absolute; inset: 0; overflow: hidden; z-index: 0; }
        .blob { position: absolute; border-radius: 50%; filter: blur(72px); opacity: 0.55; }
        .blob-1 { width: 520px; height: 520px; background: #c4b5fd; top: -140px; left: -120px; }
        .blob-2 { width: 400px; height: 400px; background: #a5b4fc; bottom: -100px; right: -80px; }
        .blob-3 { width: 300px; height: 300px; background: #fbcfe8; top: 40%; left: 55%; }

        .lp-center {
            position: relative; z-index: 2;
            display: flex; flex-direction: column; align-items: center; gap: 16px;
            width: 100%; padding: 0 16px;
            animation: fadeUp .65s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(18px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .lp-card {
            width: 100%; max-width: 400px;
            background: var(--white);
            border: 1px solid rgba(83,74,183,0.10);
            border-radius: 22px;
            padding: 36px 32px 28px;
            box-shadow:
                0 0 0 1px rgba(83,74,183,0.06),
                0 20px 60px rgba(83,74,183,0.12),
                0 4px 16px rgba(0,0,0,0.06);
        }

        .lp-card-header { margin-bottom: 24px; }
        .lp-title {
            font-family: 'Inter', sans-serif;
            font-style: normal;
            font-size: 32px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 5px;
            letter-spacing: -1.5px;
            line-height: 1.06;
        }
        .lp-subtitle { color: var(--muted); font-size: 13px; font-weight: 400; line-height: 1.6; }

        .lp-alert {
            display: flex; align-items: flex-start; gap: 8px;
            border-radius: 10px; padding: 10px 14px;
            font-size: 13px; font-weight: 500; margin-bottom: 18px;
        }
        .lp-alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
        .lp-alert-info   { background: #f3f0ff; border: 1px solid #c4b5fd; color: #534ab7; }

        .lp-form { display: flex; flex-direction: column; gap: 16px; }
        .lp-field { display: flex; flex-direction: column; gap: 7px; }
        .lp-label { font-size: 11.5px; font-weight: 600; color: #374151; letter-spacing: .06em; text-transform: uppercase; }
        .lp-input-wrap { position: relative; display: flex; align-items: center; }
        .lp-input-icon { position: absolute; left: 13px; color: #9ca3af; pointer-events: none; flex-shrink: 0; }
        .lp-input {
            width: 100%; background: var(--input-bg);
            border: 1.5px solid var(--border); border-radius: 11px;
            padding: 11px 42px 11px 38px;
            color: var(--text); font-family: 'Inter', sans-serif;
            font-size: 14px; font-weight: 400; outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .lp-input::placeholder { color: #d1d5db; }
        .lp-input:focus { border-color: var(--accent); background: #fff; box-shadow: 0 0 0 3px rgba(83,74,183,0.12); }
        .lp-input:-webkit-autofill,
        .lp-input:-webkit-autofill:hover,
        .lp-input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--text) !important;
            -webkit-box-shadow: 0 0 0 1000px #f9fafb inset !important;
            caret-color: var(--text);
        }

        .lp-eye-btn {
            position: absolute; right: 13px; background: none; border: none;
            cursor: pointer; color: #9ca3af; padding: 0;
            display: flex; align-items: center; transition: color .15s;
        }
        .lp-eye-btn:hover { color: var(--accent); }

        .lp-btn {
            display: flex; align-items: center; justify-content: center; gap: 9px;
            width: 100%; margin-top: 6px; padding: 13px 24px;
            background: var(--accent); color: var(--white);
            border: none; border-radius: 11px;
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: all .2s cubic-bezier(.22,1,.36,1);
            box-shadow: 0 4px 16px rgba(83,74,183,0.28);
        }
        .lp-btn svg { transition: transform .2s; }
        .lp-btn:hover { background: var(--accent-hv); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(83,74,183,0.38); }
        .lp-btn:hover svg { transform: translateX(3px); }
        .lp-btn:active { transform: translateY(0); }

        .lp-footer-text { margin-top: 22px; text-align: center; font-size: 13px; color: var(--muted); font-weight: 400; }
        .lp-link { color: var(--accent); font-weight: 600; text-decoration: none; transition: color .15s; }
        .lp-link:hover { color: var(--accent-hv); text-decoration: underline; }

        @media (max-width: 480px) {
            .lp-card { padding: 28px 22px 22px; }
            .lp-title { font-size: 26px; }
        }
    </style>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }
    </script>
@endsection