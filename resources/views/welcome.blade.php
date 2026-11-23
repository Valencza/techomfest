@extends('layouts.depan')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <div class="wp-root">
        <section class="wp-hero">

            {{-- World map watermark background --}}
            <div class="wp-worldmap" aria-hidden="true">
                <svg viewBox="0 0 1200 600" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <filter id="blur-map">
                            <feGaussianBlur stdDeviation="0.8"/>
                        </filter>
                    </defs>
                    <path d="M 80 120 Q 100 90 150 100 Q 200 80 240 120 Q 270 150 260 200 Q 250 250 220 270 Q 180 290 150 260 Q 110 240 90 200 Q 70 160 80 120 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 160 200 Q 180 210 190 240 Q 195 270 175 280 Q 155 285 145 260 Q 135 235 145 215 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 210 310 Q 240 300 265 330 Q 285 360 275 410 Q 265 450 240 460 Q 215 465 200 440 Q 185 415 190 375 Q 192 340 210 310 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 490 80 Q 520 70 550 85 Q 575 100 570 130 Q 565 155 540 160 Q 515 162 500 145 Q 482 125 490 80 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 490 180 Q 530 170 560 195 Q 590 220 590 270 Q 590 330 570 370 Q 550 400 520 405 Q 488 403 470 375 Q 450 345 450 290 Q 450 235 490 180 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 600 60 Q 670 40 750 55 Q 830 70 880 100 Q 920 130 910 180 Q 895 220 850 235 Q 800 245 750 230 Q 700 215 660 185 Q 615 150 600 110 Q 588 85 600 60 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    <path d="M 840 340 Q 890 320 930 340 Q 965 360 960 400 Q 955 435 920 445 Q 885 450 860 425 Q 830 398 835 365 Z" fill="none" stroke="#c8c4e8" stroke-width="1.5" filter="url(#blur-map)"/>
                    @for($r = 0; $r < 12; $r++)
                        @for($c = 0; $c < 24; $c++)
                            <circle cx="{{ 25 + $c * 50 }}" cy="{{ 30 + $r * 50 }}" r="1.5" fill="#d1cdf0" opacity="0.4"/>
                        @endfor
                    @endfor
                </svg>
            </div>

            {{-- Left: text content --}}
            <div class="wp-left">
                <div class="wp-badge">
                    <span class="wp-badge-dot"></span>
                    {{ __('depan')['title2'] }}
                </div>

                <h1 class="wp-title">{{ __('depan')['title'] }}</h1>

                <p class="wp-desc">{{ __('depan')['introduction'] }}</p>

                <a href="{{ url('login') }}" class="wp-cta">
                    {{ __('depan')['mulai'] }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            {{-- Right: single floating image card --}}
            <div class="wp-right" aria-hidden="true">
                <div class="wp-card wp-card--single">
                    <img src="{{ asset('assets/img/bg_homepage.png') }}" alt="" class="wp-card-img">
                </div>
            </div>

        </section>
    </div>

    <style>
        /* ── Reset layout Sneat ── */
        html, body { overflow: hidden !important; height: 100% !important; }
        .content-footer { display: none !important; }
        .layout-wrapper { padding: 0 !important; margin: 0 !important; }
        .layout-container { padding: 0 !important; margin: 0 !important; }
        .layout-page { overflow: hidden !important; padding: 0 !important; margin: 0 !important; }
        .content-wrapper { padding: 0 !important; margin: 0 !important; overflow: hidden !important; }
        .container-xxl.flex-grow-1 { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }

        /* ── Navbar ── */
        #layout-navbar {
            position: fixed !important;
            top: 0 !important; left: 0 !important; right: 0 !important;
            width: 100% !important; z-index: 200 !important;
            background: rgba(255,255,255,0.88) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            box-shadow: 0 1px 0 rgba(0,0,0,0.06) !important;
            border: none !important;
        }
        #layout-navbar .app-brand-text,
        #layout-navbar .nav-item a,
        #layout-navbar .nav-link,
        #layout-navbar a.nav-item {
            color: #1a1a2e !important;
            font-weight: 500 !important;
        }
        #layout-navbar .nav-link:hover,
        #layout-navbar a.nav-item:hover { color: #534ab7 !important; }

        #layout-navbar .dropdown-menu {
            background: #fff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.10) !important;
            padding: 6px !important;
        }
        #layout-navbar .dropdown-menu .dropdown-item {
            color: #374151 !important;
            font-size: 13px !important; font-weight: 500 !important;
            border-radius: 8px !important; padding: 8px 14px !important;
        }
        #layout-navbar .dropdown-menu .dropdown-item:hover {
            background: #f3f0ff !important; color: #534ab7 !important;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:       #534ab7;
            --accent-hover: #4338ca;
            --text:         #111827;
            --text-dim:     #6b7280;
            --bg:           #ffffff;
        }

        /* ── Root ── */
        .wp-root {
            font-family: 'Inter', sans-serif;
            position: fixed; inset: 0;
            width: 100vw; height: 100vh;
            overflow: hidden; z-index: 10;
            background: var(--bg);
        }

        /* ── Hero — split layout ── */
        .wp-hero {
            position: relative;
            width: 100%; height: 100%;
            display: flex;
            align-items: center;
            padding: 0 0 0 6vw;
            gap: 40px;
            overflow: hidden;
        }

        /* ── World map watermark ── */
        .wp-worldmap {
            position: absolute;
            inset: 0;
            z-index: 0;
            opacity: 0.55;
            pointer-events: none;
        }
        .wp-worldmap svg { width: 100%; height: 100%; }

        /* ── LEFT column ── */
        .wp-left {
            position: relative; z-index: 2;
            flex: 0 0 42%;
            max-width: 520px;
            display: flex; flex-direction: column;
            gap: 24px;
        }

        /* ── Badge ── */
        .wp-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: #f3f0ff;
            color: var(--accent);
            font-size: 11px; font-weight: 700;
            letter-spacing: .12em; text-transform: uppercase;
            padding: 7px 16px; border-radius: 100px;
            width: fit-content;
            animation: fadeUp .6s .05s cubic-bezier(.22,1,.36,1) both;
        }
        .wp-badge-dot {
            width: 6px; height: 6px;
            background: var(--accent);
            border-radius: 50%;
            animation: blink 2s ease-in-out infinite;
        }
        @keyframes blink {
            0%,100% { opacity:1; transform:scale(1); }
            50%      { opacity:.35; transform:scale(1.5); }
        }

        /* ── Title ── */
        .wp-title {
            font-size: clamp(36px, 5vw, 68px);
            font-weight: 800;
            color: var(--text);
            line-height: 1.06;
            letter-spacing: -2px;
            animation: fadeUp .7s .12s cubic-bezier(.22,1,.36,1) both;
        }

        /* ── Description ── */
        .wp-desc {
            font-size: clamp(13px, 1.2vw, 15px);
            font-weight: 400;
            color: var(--text-dim);
            line-height: 1.75;
            max-width: 400px;
            animation: fadeUp .7s .2s cubic-bezier(.22,1,.36,1) both;
        }

        /* ── CTA button ── */
        .wp-cta {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--text);
            color: #fff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 100px;
            font-size: 14px; font-weight: 600; letter-spacing: .01em;
            width: fit-content;
            transition: background .2s, transform .2s;
            animation: fadeUp .7s .28s cubic-bezier(.22,1,.36,1) both;
        }
        .wp-cta svg { transition: transform .2s; }
        .wp-cta:hover {
            background: var(--accent);
            transform: translateY(-2px);
            color: #fff;
        }
        .wp-cta:hover svg { transform: translateX(4px); }

        /* ── RIGHT column ── */
        .wp-right {
            position: relative; z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 68vh;
            max-height: 480px;
            padding-right: 6vw;
            animation: fadeUp .8s .1s cubic-bezier(.22,1,.36,1) both;
        }

        /* ── Cards ── */
        .wp-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: #e8e6f0;
            flex-shrink: 0;
        }
        .wp-card-img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Single card */
        .wp-card--single {
            width: 100%;
            height: 100%;
            animation: float1 7s ease-in-out infinite;
        }

        @keyframes float1 {
            0%,100% { transform: translateY(0px); }
            50%      { transform: translateY(-10px); }
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(22px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .wp-hero {
                flex-direction: column;
                justify-content: center;
                padding: 80px 6vw 32px;
                gap: 36px;
            }
            .wp-left { max-width: 100%; flex: none; }
            .wp-right {
                align-self: auto;
                width: 100%;
                height: 36vh;
                padding: 0;
            }
            .wp-card--tall { flex: 0 0 55%; }
        }

        @media (max-width: 580px) {
            .wp-title { letter-spacing: -1px; }
            .wp-cta   { padding: 12px 22px; font-size: 13px; }
            .wp-right { display: none; }
        }
    </style>
@endsection