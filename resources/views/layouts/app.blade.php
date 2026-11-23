<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ url('/') }}/assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="description" content="{{ env('APP_NAME') }}">
    <meta name="author" content="{{ env('APP_NAME') }} Author">
    <meta name="keyword" content="{{ env('APP_NAME') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#fff">
    <meta name="msapplication-navbutton-color" content="#fff">
    <meta name="apple-mobile-web-app-status-bar-style" content="#fff">

    <title>VIAT MAP</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ url('/') }}/assets/img/favicon-32x32.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Core CSS -->
    @if (session('themes') == 'dark')
        <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/css/core-dark.css"
            class="template-customizer-core-css" />
        <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/css/theme-default-dark.css"
            class="template-customizer-theme-css" />
    @else
        <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/css/core.css"
            class="template-customizer-core-css" />
        <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/css/theme-default.css"
            class="template-customizer-theme-css" />
    @endif

    <link rel="stylesheet" href="{{ url('/') }}/assets/css/demo.css" />
    <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/select2/select2.min.css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="{{ url('/') }}/assets/vendor/js/helpers.js"></script>
    <script src="{{ url('/') }}/assets/js/config.js"></script>

    <style>
        #layout-menu.layout-menu {
            background: #1e1844 !important;
            border-right: none;
            display: flex;
            flex-direction: column;
            width: 268px !important;
        }

        /* Brand */
        #layout-menu .app-brand {
            padding: 22px 20px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        #layout-menu .app-brand-text {
            font-size: 25px !important;
            font-weight: 700 !important;
            color: #fff !important;
            letter-spacing: -.4px;
        }

        /* Scroll nav */
        #layout-menu .menu-inner {
            flex: 1;
            overflow-y: auto;
            padding: 10px 12px !important;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, .12) transparent;
        }

        #layout-menu .menu-inner::-webkit-scrollbar {
            width: 3px;
        }

        #layout-menu .menu-inner::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .12);
            border-radius: 99px;
        }

        /* Menu items */
        #layout-menu .menu-item .menu-link {
            border-radius: 9px !important;
            padding: 9px 12px !important;
            margin-bottom: 2px;
            color: rgba(255, 255, 255, .6) !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            transition: background .13s, color .13s !important;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        #layout-menu .menu-item .menu-link:hover {
            background: rgba(255, 255, 255, .07) !important;
            color: rgba(255, 255, 255, .92) !important;
        }

        #layout-menu .menu-item.active>.menu-link,
        #layout-menu .menu-item .menu-link.active {
            background: #534ab7 !important;
            color: #fff !important;
            font-weight: 600 !important;
        }

        /* Icons */
        #layout-menu .menu-icon {
            color: inherit !important;
            font-size: 17px !important;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Sub-menu group — rata kiri sejajar item utama */
        #layout-menu .menu-sub {
            background: transparent !important;
            border-radius: 0 !important;
            overflow: visible !important;
            margin-bottom: 2px;
            padding: 0 !important;
        }

        #layout-menu .menu-sub .menu-item .menu-link {
            border-radius: 9px !important;
            padding: 9px 12px 9px 43px !important;
            font-size: 13.5px !important;
            font-weight: 400 !important;
            color: rgba(255, 255, 255, .48) !important;
            margin-bottom: 2px;
        }

        #layout-menu .menu-sub .menu-item .menu-link:hover {
            background: rgba(255, 255, 255, .07) !important;
            color: rgba(255, 255, 255, .88) !important;
        }

        #layout-menu .menu-sub .menu-item.active .menu-link {
            background: rgba(83, 74, 183, .55) !important;
            color: #fff !important;
            font-weight: 500 !important;
        }

        /* Toggle chevron */
        #layout-menu .menu-link.menu-toggle::after {
            filter: brightness(10) opacity(.25) !important;
        }

        #layout-menu .menu-item.open>.menu-link.menu-toggle::after {
            filter: brightness(10) opacity(.55) !important;
        }

        /* Divider / header */
        #layout-menu .menu-divider {
            margin: 8px 12px !important;
        }

        #layout-menu li.menu-header {
            font-size: 10.5px !important;
            font-weight: 700 !important;
            letter-spacing: .09em !important;
            color: rgba(255, 255, 255, .22) !important;
            padding: 12px 0 4px !important;
            text-transform: uppercase;
        }

        /* Shadow scrim */
        #layout-menu .menu-inner-shadow {
            background: linear-gradient(#1e1844 30%, transparent) !important;
        }

        /* ---- BOTTOM BAR ---- */
        .sidebar-bottom {
            border-top: 1px solid rgba(255, 255, 255, .08) !important;
            padding: 8px 12px !important;
            /* sama dengan nav padding horizontal */
            background: transparent !important;
        }

        /* User profile — sama struktur & padding dengan menu item */
        .sidebar-user-wrapper {
            position: relative;
        }

        .sidebar-bottom .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            /* sama dengan gap menu item */
            padding: 9px 12px;
            /* sama dengan padding menu item */
            border-radius: 9px;
            cursor: pointer;
            transition: background .13s;
            margin-bottom: 2px;
        }

        .sidebar-bottom .user-info:hover {
            background: rgba(255, 255, 255, .07);
        }

        .sidebar-bottom .user-avatar {
            width: 20px;
            /* sama lebar dengan .menu-icon */
            height: 20px;
            border-radius: 6px;
            background: #534ab7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #fff;
            flex-shrink: 0;
            border: none !important;
        }

        .sidebar-bottom .user-name {
            font-size: 13.5px;
            font-weight: 600;
            color: rgba(255, 255, 255, .9);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 140px;
            line-height: 1.3;
        }

        .sidebar-bottom .user-level {
            font-size: 12px;
            color: rgba(255, 255, 255, .38);
        }

        .sidebar-bottom .user-info>.bx-chevron-up {
            font-size: 15px;
            color: rgba(255, 255, 255, .25);
            margin-left: auto;
        }

        /* Language — padding & gap IDENTIK dengan user-info */
        .sidebar-lang {
            display: flex;
            align-items: center;
            gap: 11px;
            /* sama */
            padding: 9px 12px;
            /* sama */
            border-radius: 9px;
            cursor: pointer;
            transition: background .13s;
            margin-bottom: 2px;
            position: relative;
        }

        .sidebar-lang:hover {
            background: rgba(255, 255, 255, .07);
        }

        /* flag icon ukuran setara avatar (20px area) */
        .sidebar-lang .fi {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-lang>span:not(.fi) {
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, .6);
            flex: 1;
        }

        .sidebar-lang>.bx {
            font-size: 15px;
            color: rgba(255, 255, 255, .25);
            margin-left: auto;
        }

        /* Language dropdown */
        .sidebar-lang-dropdown {
            position: absolute;
            bottom: calc(100% + 4px);
            left: 0;
            right: 0;
            background: #2a2160;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 10px;
            display: none;
            z-index: 9999;
            padding: 4px;
            box-shadow: 0 -8px 28px rgba(0, 0, 0, .35);
        }

        .sidebar-lang-dropdown.show {
            display: block;
        }

        .sidebar-lang-dropdown a {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 7px;
            color: rgba(255, 255, 255, .65);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background .12s;
        }

        .sidebar-lang-dropdown a:hover {
            background: rgba(255, 255, 255, .09);
            color: #fff;
        }

        /* User dropdown */
        .sidebar-user-dropdown {
            position: absolute;
            bottom: calc(100% + 4px);
            left: 0;
            right: 0;
            background: #2a2160;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 10px;
            display: none;
            z-index: 9999;
            padding: 4px;
            box-shadow: 0 -8px 28px rgba(0, 0, 0, .35);
        }

        .sidebar-user-dropdown.show {
            display: block;
        }

        .sidebar-user-dropdown a {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border-radius: 7px;
            color: rgba(255, 255, 255, .65);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background .12s;
        }

        .sidebar-user-dropdown a:hover {
            background: rgba(255, 255, 255, .09);
            color: #fff;
        }

        .sidebar-user-dropdown a i {
            font-size: 16px;
            color: rgba(255, 255, 255, .38);
        }

        .sidebar-user-dropdown .dropdown-divider {
            margin: 3px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        /* Camera toggle peserta */
        #layout-menu .menu-item .menu-link.d-flex span {
            color: rgba(255, 255, 255, .55);
            font-size: 13.5px;
        }

        #layout-menu .form-check-input:checked {
            background-color: #534ab7;
            border-color: #534ab7;
        }

        /* Mobile toggle */
        #layout-menu .layout-menu-toggle {
            color: rgba(255, 255, 255, .4) !important;
        }

        #layout-menu .layout-menu-toggle:hover {
            color: rgba(255, 255, 255, .8) !important;
        }

        /* ===== Mobile Menu Trigger (floating hamburger) ===== */
        .mobile-menu-trigger {
            display: none;
        }

        @media (max-width: 1199.98px) {
            .mobile-menu-trigger {
                display: flex;
                align-items: center;
                justify-content: center;
                position: fixed;
                top: 14px;
                left: 14px;
                width: 42px;
                height: 42px;
                background: #534ab7;
                border-radius: 10px;
                color: #fff;
                font-size: 20px;
                box-shadow: 0 4px 14px rgba(83, 74, 183, .35);
                z-index: 1090;
                cursor: pointer;
                border: none;
                transition: background .15s;
            }

            .mobile-menu-trigger:hover,
            .mobile-menu-trigger:active {
                background: #3f36a0;
            }

            /* pastikan sidebar tampil di atas konten saat dibuka di mobile */
            .layout-menu-expanded #layout-menu.layout-menu {
                z-index: 1091 !important;
            }

            /* sidebar harus di atas overlay saat terbuka */
            html.layout-menu-expanded #layout-menu.layout-menu {
                position: fixed !important;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1091 !important;
            }

            /* overlay harus di BAWAH sidebar, jadi hanya menutup konten, bukan menu */
            html.layout-menu-expanded .layout-overlay {
                z-index: 1080 !important;
                pointer-events: auto;
            }

            /* pastikan menu-link & sub item benar-benar bisa di-klik, tidak ketiban elemen lain */
            #layout-menu .menu-inner,
            #layout-menu .menu-item,
            #layout-menu .menu-link {
                position: relative;
                z-index: 2;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Mobile Menu Trigger -->
    <a href="javascript:void(0);" class="layout-menu-toggle mobile-menu-trigger d-xl-none">
        <i class='bx bx-menu'></i>
    </a>

    <!-- Toast -->
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div id="toastPlacement" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9000"></div>
    </div>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Menu / Sidebar -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

                <!-- Brand -->
                <div class="app-brand demo">
                    <a href="{{ URL::to('/') }}" class="app-brand-link">
                        <span class="app-brand-text demo menu-text fw-bolder ms-2 text-capitalize">
                            {{ 'Viat Map' }}
                        </span>
                    </a>
                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <!-- Nav Items -->
                <ul class="menu-inner py-1">
                    @if (Auth::user()->level == 1)
                        <li class="menu-item @if ($menu_aktif == 'admin.dashboard') active @endif">
                            <a href="{{ URL::to('/admin/dashboard') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                                <div>{{ __('dashboard') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.user') active @endif">
                            <a href="{{ URL::to('/admin/user') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-user"></i>
                                <div>{{ __('user application') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.peserta') active @endif">
                            <a href="{{ URL::to('/admin/peserta') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bxs-user-badge"></i>
                                <div>{{ __('siswa') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/admin/camera')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-camera"></i>
                                <div>{{ __('camera') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'admin.camera.settings') active @endif">
                                    <a href="{{ URL::to('/admin/camera/settings') }}" class="menu-link">
                                        <div>{{ __('settings') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.camera.storage') active @endif">
                                    <a href="{{ URL::to('/admin/camera/storage') }}" class="menu-link">
                                        <div>{{ __('storage') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.lesson') active @endif">
                            <a href="{{ URL::to('/admin/lesson') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bookmark"></i>
                                <div>{{ __('lesson') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.material') active @endif">
                            <a href="{{ URL::to('/admin/material') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-book"></i>
                                <div>{{ __('materials') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.soal') active @endif">
                            <a href="{{ URL::to('/admin/soal') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-question-mark"></i>
                                <div>{{ __('argument') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.ujian') active @endif">
                            <a href="{{ URL::to('/admin/ujian') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div>{{ __('group experiment') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/admin/jenisTest')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
                                <div>{{ __('Tes') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'admin.jenisTest') active @endif">
                                    <a href="{{ URL::to('/admin/jenisTest') }}" class="menu-link">
                                        <div>{{ __('Tipe Tes') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.jenisTest.soalTest') active @endif">
                                    <a href="{{ URL::to('/admin/jenisTest/soalTest') }}" class="menu-link">
                                        <div>{{ __('Formulir Tes') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.adaptive') active @endif">
                            <a href="{{ URL::to('/admin/adaptive') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-brain"></i>
                                <div>{{ __('adaptive learning') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/admin/result')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-check-circle"></i>
                                <div>{{ __('result exam') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'admin.result') active @endif">
                                    <a href="{{ URL::to('/admin/result') }}" class="menu-link">
                                        <div>{{ __('result viat map') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.scratch1') active @endif">
                                    <a href="{{ URL::to('/admin/result/scratch-exam-1') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 1') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.scratch2') active @endif">
                                    <a href="{{ URL::to('/admin/result/scratch-exam-2') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 2') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.adaptive-learning') active @endif">
                                    <a href="{{ URL::to('/admin/result/adaptive-learning') }}" class="menu-link">
                                        <div>{{ __('Result Adaptive Learning') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.summary') active @endif">
                                    <a href="{{ URL::to('/admin/result/summary') }}" class="menu-link">
                                        <div>{{ __('Result Summary') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.logExpressions') active @endif">
                                    <a href="{{ URL::to('/admin/result/log-expression') }}" class="menu-link">
                                        <div>{{ __('Result Log Expressions') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.result.resultTest') active @endif">
                                    <a href="{{ URL::to('/admin/result/resultTest') }}" class="menu-link">
                                        <div>{{ __('Result Test') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'admin.gamification') active @endif">
                            <a href="{{ URL::to('/admin/gamification') }}" class="menu-link">
                                <i class='menu-icon tf-icons bx bx-joystick-alt'></i>
                                <div>{{ __('gamification') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'promptsConfiguration' || $menu_aktif == 'admin.marker') active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-comment"></i>
                                <div>{{ __('Chatbot Configuration') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'promptsConfiguration') active @endif">
                                    <a href="{{ URL::to('/admin/chatconfiguration') }}" class="menu-link">
                                        <div>{{ __('Prompts') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.marker') active @endif">
                                    <a href="{{ URL::to('/admin/marker') }}" class="menu-link">
                                        <div>{{ __('Markers') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/admin/eksternal')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                                <div>{{ __('Nilai Eksternal') }}</div>
                            </a>
                            <ul class="menu-sub">
                                {{-- <li class="menu-item @if ($menu_aktif == 'admin.eksternal') active @endif">
                                    <a href="{{ URL::to('/admin/eksternal') }}" class="menu-link">
                                        <div>{{ __('Initial Test') }}</div>
                                    </a>
                                </li> --}}
                                <li class="menu-item @if ($menu_aktif == 'admin.eksternal.pretest') active @endif">
                                    <a href="{{ URL::to('/admin/eksternal/pretest') }}" class="menu-link">
                                        <div>{{ __('Pre Test') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'admin.eksternal.posttest') active @endif">
                                    <a href="{{ URL::to('/admin/eksternal/posttest') }}" class="menu-link">
                                        <div>{{ __('Post Test') }}</div>
                                    </a>
                                </li>
                                {{-- <li class="menu-item @if ($menu_aktif == 'admin.eksternal.marsi') active @endif">
                                    <a href="{{ URL::to('/admin/eksternal/marsi') }}" class="menu-link">
                                        <div>{{ __('MARSI') }}</div>
                                    </a>
                                </li> --}}
                            </ul>
                        </li>
                    @elseif(Auth::user()->level == 2)
                        <li class="menu-item @if ($menu_aktif == 'asesor.dashboard') active @endif">
                            <a href="{{ URL::to('/asesor/dashboard') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                                <div>{{ __('dashboard') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.peserta') active @endif">
                            <a href="{{ URL::to('/asesor/peserta') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bxs-user-badge"></i>
                                <div>{{ __('siswa') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.lesson') active @endif">
                            <a href="{{ URL::to('/asesor/lesson') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-bookmark"></i>
                                <div>{{ __('lesson') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.material') active @endif">
                            <a href="{{ URL::to('/asesor/material') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-book"></i>
                                <div>{{ __('material') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.soal') active @endif">
                            <a href="{{ URL::to('/asesor/soal') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-question-mark"></i>
                                <div>{{ __('argument') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.ujian') active @endif">
                            <a href="{{ URL::to('/asesor/ujian') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div>{{ __('group experiment') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/asesor/jenisTest')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
                                <div>{{ __('Tes') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'asesor.jenisTest') active @endif">
                                    <a href="{{ URL::to('/asesor/jenisTest') }}" class="menu-link">
                                        <div>{{ __('Tipe Tes') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if (Str::startsWith($menu_aktif, 'asesor.jenisTest.soalTest')) active @endif">
                                    <a href="{{ URL::to('/asesor/jenisTest/soalTest') }}" class="menu-link">
                                        <div>{{ __('Formulir Tes') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.adaptive') active @endif">
                            <a href="{{ URL::to('/asesor/adaptive') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-brain"></i>
                                <div>{{ __('adaptive learning') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/asesor/result')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-check-circle"></i>
                                <div>{{ __('result exam') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'asesor.result') active @endif">
                                    <a href="{{ URL::to('/asesor/result') }}" class="menu-link">
                                        <div>{{ __('result viat map') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.scratch1') active @endif">
                                    <a href="{{ URL::to('/asesor/result/scratch-exam-1') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 1') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.scratch2') active @endif">
                                    <a href="{{ URL::to('/asesor/result/scratch-exam-2') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 2') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.adaptive-learning') active @endif">
                                    <a href="{{ URL::to('/asesor/result/adaptive-learning') }}" class="menu-link">
                                        <div>{{ __('Result Adaptive Learning') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.summary') active @endif">
                                    <a href="{{ URL::to('/asesor/result/summary') }}" class="menu-link">
                                        <div>{{ __('Result Summary') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.logExpressions') active @endif">
                                    <a href="{{ URL::to('/asesor/result/log-expression') }}" class="menu-link">
                                        <div>{{ __('Result Log Expressions') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.result.resultTest') active @endif">
                                    <a href="{{ URL::to('/asesor/result/resultTest') }}" class="menu-link">
                                        <div>{{ __('Result Test') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'asesor.gamification') active @endif">
                            <a href="{{ URL::to('/asesor/gamification') }}" class="menu-link">
                                <i class='menu-icon tf-icons bx bx-joystick-alt'></i>
                                <div>{{ __('gamification') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'promptsConfiguration') active @endif">
                            <a href="{{ URL::to('/asesor/chatconfiguration') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-comment"></i>
                                <div>{{ __('Chatbot Configuration') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/asesor/eksternal')) active open @endif">
                            <a href="javascript:void(0)" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                                <div>{{ __('Nilai Eksternal') }}</div>
                            </a>
                            <ul class="menu-sub">
                                {{-- <li class="menu-item @if ($menu_aktif == 'asesor.eksternal') active @endif">
                                    <a href="{{ URL::to('/asesor/eksternal') }}" class="menu-link">
                                        <div>{{ __('Initial Test') }}</div>
                                    </a>
                                </li> --}}
                                <li class="menu-item @if ($menu_aktif == 'asesor.eksternal.pretest') active @endif">
                                    <a href="{{ URL::to('/asesor/eksternal/pretest') }}" class="menu-link">
                                        <div>{{ __('Pre Test') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'asesor.eksternal.posttest') active @endif">
                                    <a href="{{ URL::to('/asesor/eksternal/posttest') }}" class="menu-link">
                                        <div>{{ __('Post Test') }}</div>
                                    </a>
                                </li>
                                {{-- <li class="menu-item @if ($menu_aktif == 'asesor.eksternal.marsi') active @endif">
                                    <a href="{{ URL::to('/asesor/eksternal/marsi') }}" class="menu-link">
                                        <div>{{ __('MARSI') }}</div>
                                    </a>
                                </li> --}}
                            </ul>
                        </li>
                    @elseif (Auth::user()->level !== 1 || Auth::user()->level !== 2)
                        <li class="menu-item @if ($menu_aktif == 'peserta.dashboard') active @endif">
                            <a href="{{ URL::to('/peserta/dashboard') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                                <div>{{ __('dashboard') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'peserta.camera') active @endif">
                            <a href="{{ URL::to('/peserta/camera') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-camera"></i>
                                <div>{{ ucwords(__('camera setup')) }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'peserta.ujian') active @endif">
                            <a href="{{ URL::to('/peserta/ujian') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-file"></i>
                                <div>{{ __('SVM Test') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if ($menu_aktif == 'peserta.test') active @endif">
                            <a href="{{ URL::to('/peserta/test') }}" class="menu-link">
                                <i class="menu-icon tf-icons bx bx-clipboard"></i>
                                <div>{{ __('test') }}</div>
                            </a>
                        </li>
                        <li class="menu-item @if (Str::contains(request()->url(), '/peserta/result')) active open @endif">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon tf-icons bx bx-check-circle"></i>
                                <div>{{ __('result exam') }}</div>
                            </a>
                            <ul class="menu-sub">
                                <li class="menu-item @if ($menu_aktif == 'peserta.result') active @endif">
                                    <a href="{{ URL::to('/peserta/result') }}" class="menu-link">
                                        <div>{{ __('result viat map') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'peserta.result.scratch1') active @endif">
                                    <a href="{{ URL::to('/peserta/result/scratch-exam-1') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 1') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'peserta.result.scratch2') active @endif">
                                    <a href="{{ URL::to('/peserta/result/scratch-exam-2') }}" class="menu-link">
                                        <div>{{ __('result scratch exam 2') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'peserta.result.adaptive') active @endif">
                                    <a href="{{ URL::to('/peserta/result/adaptive') }}" class="menu-link">
                                        <div>{{ __('Result Adaptive Learning') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'peserta.result.summary') active @endif">
                                    <a href="{{ URL::to('/peserta/result/summary') }}" class="menu-link">
                                        <div>{{ __('Result Summary') }}</div>
                                    </a>
                                </li>
                                <li class="menu-item @if ($menu_aktif == 'peserta.result.resultTest') active @endif">
                                    <a href="{{ URL::to('/peserta/result/resultTest') }}" class="menu-link">
                                        <div>{{ __('Result Test') }}</div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- Camera Toggle --}}
                        <li class="menu-item">
                            <div class="menu-link d-flex justify-content-between align-items-center">
                                <span>{{ __('Use Camera') }}</span>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" style="transform: scale(1.5)" type="checkbox"
                                        id="cameraSwitch">
                                </div>
                            </div>
                        </li>
                    @endif
                </ul>
                <!-- / Nav Items -->

                <!-- ===== SIDEBAR BOTTOM: Language + Profile ===== -->
                <div class="sidebar-bottom">

                    {{-- User Profile --}}
                    <div class="sidebar-user-wrapper" style="position: relative;">
                        <div class="user-info" id="sidebarUserToggle">
                            <div class="user-avatar">
                                <i class='bx bxs-user'></i>
                            </div>
                            <div class="flex-grow-1" style="overflow: hidden;">
                                @php
                                    if (Auth::user()->level == '1') {
                                        $level = 'Super Admin';
                                    } elseif (Auth::user()->level == '2') {
                                        $level = 'Asessor';
                                    } else {
                                        $level = Auth::user()->level;
                                    }
                                @endphp
                                <div class="user-name">{{ Auth::user()->nama }}</div>
                                <div class="user-level">{{ $level }}</div>
                            </div>
                            <i class="bx bx-chevron-up ms-1"></i>
                        </div>

                        <div class="sidebar-user-dropdown" id="sidebarUserDropdown">
                            <a href="{{ url('/profile') }}">
                                <i class='bx bxs-user'></i> {{ Auth::user()->nama }}
                            </a>

                            @if (Auth::user()->level !== '1' && Auth::user()->level !== '2' && Auth::user()->isInGamificationExperiment())
                                <a href="/peserta/exp-point/">
                                    <i class='bx bx-medal'></i> XP Points
                                </a>
                                <a href="/peserta/leaderboard">
                                    <i class='bx bx-trophy'></i> {{ __('gamification.leaderboard') }}
                                </a>
                                <a href="/peserta/battle-exam/">
                                    <i class='bx bxs-bullseye'></i> Battle Exam
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif

                            @if (Auth::user()->level == '1')
                                <a href="{{ URL::to('admin/dashboard') }}">
                                    <i class="bx bx-home"></i> Dashboard
                                </a>
                            @elseif (Auth::user()->level == '2')
                                <a href="{{ URL::to('asesor/dashboard') }}">
                                    <i class="bx bx-home"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ URL::to('peserta/dashboard') }}">
                                    <i class="bx bx-home"></i> Dashboard
                                </a>
                            @endif

                            <a href="{{ URL::to('logout') }}">
                                <i class="bx bx-power-off"></i> {{ __('logout') }}
                            </a>
                        </div>
                    </div>

                    {{-- Language Switcher --}}
                    <div class="sidebar-lang" id="sidebarLangToggle">
                        @if (app()->getLocale() == 'id')
                            <span class="fi fi-id"></span>
                            <span>{{ __('indonesian') }}</span>
                            <i class="bx bx-chevron-up ms-auto"></i>
                        @else
                            <span class="fi fi-us"></span>
                            <span>{{ __('english') }}</span>
                            <i class="bx bx-chevron-up ms-auto"></i>
                        @endif

                        <div class="sidebar-lang-dropdown" id="sidebarLangDropdown">
                            @if (app()->getLocale() == 'id')
                                <a href="{{ url('locale/en') }}">
                                    <span class="fi fi-us"></span> {{ __('english') }}
                                </a>
                            @else
                                <a href="{{ url('/locale/id') }}">
                                    <span class="fi fi-id"></span> {{ __('indonesian') }}
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
                <!-- ===== / SIDEBAR BOTTOM ===== -->

            </aside>
            <!-- / Menu -->

            <!-- Layout page (NO navbar) -->
            <div class="layout-page">

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-md-12 col-12 mb-md-0 mb-4">
                                @yield('content')
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div
                            class="container-fluid d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                Application
                                <a href="https://github.com/RizFad" target="_blank"
                                    class="footer-link fw-bolder">VIAT MAP</a>
                            </div>
                        </div>
                    </footer>
                </div>
                <!-- / Content wrapper -->

            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    @yield('modal')

    <script src="{{ url('/') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ url('/') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ url('/') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ url('/') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="{{ url('/') }}/assets/vendor/js/menu.js"></script>
    <script src="{{ url('/') }}/assets/js/main.js"></script>
    <script src="{{ url('/') }}/assets/vendor/select2/select2.full.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/get_translation.js') }}"></script>

    @if (Auth::user()->level === '1' || Auth::user()->level === '2')
        @yield('js_admin')
    @endif

    @if (!empty($editor_aktif))
        <script src="{{ url('/') }}/assets/vendor/tinymce/tinymce.min.js"></script>
    @endif
    @stack('scripts')

    <script type="text/javascript">
        const base_url = "{{ URL::to('') }}/";

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function notif(tipe, title, body) {
            let bg_type = "";
            let icon = "bx-bell";
            if (tipe == "success") {
                bg_type = "bg-success";
                icon = "bx-check-circle";
            } else if (tipe == "warning") {
                bg_type = "bg-warning";
                icon = "bx-info-circle";
            } else if (tipe == "danger") {
                bg_type = "bg-danger";
                icon = "bx-error-circle";
            }

            let htm = '<div class="bs-toast toast m-3 top-0 end-0 ' + bg_type +
                '" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">' +
                '<div class="toast-header"><i class="bx ' + icon + ' me-2"></i>' +
                '<div class="me-auto fw-semibold">' + title + '</div>' +
                '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div>' +
                '<div class="toast-body">' + body + '</div></div>';
            $("#toastPlacement").prepend(htm);
            const t = document.querySelector(".bs-toast");
            new bootstrap.Toast(t).show();
        }
    </script>

    <script>
        // Sidebar dropdowns
        document.getElementById('sidebarUserToggle').addEventListener('click', function(e) {
            e.stopPropagation();
            const dd = document.getElementById('sidebarUserDropdown');
            const langDd = document.getElementById('sidebarLangDropdown');
            langDd.classList.remove('show');
            dd.classList.toggle('show');
        });

        document.getElementById('sidebarLangToggle').addEventListener('click', function(e) {
            e.stopPropagation();
            const dd = document.getElementById('sidebarLangDropdown');
            const userDd = document.getElementById('sidebarUserDropdown');
            userDd.classList.remove('show');
            dd.classList.toggle('show');
        });

        document.addEventListener('click', function() {
            document.getElementById('sidebarUserDropdown').classList.remove('show');
            document.getElementById('sidebarLangDropdown').classList.remove('show');
        });

        // Camera toggle
        function notif(icon, title, text) {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                timer: 1500,
                showConfirmButton: false
            });
        }

        const cameraSwitch = document.getElementById('cameraSwitch');
        if (cameraSwitch) {
            if (localStorage.getItem('useCamera') === null) {
                localStorage.setItem('useCamera', '1');
            }
            cameraSwitch.checked = localStorage.getItem('useCamera') === '1';
            cameraSwitch.addEventListener('change', function() {
                const newState = this.checked;
                const previousState = !newState;
                Swal.fire({
                    icon: 'question',
                    title: newState ? 'Enable Camera?' : 'Disable Camera?',
                    text: newState ? 'Are you sure want to enable camera?' :
                        'Are you sure want to disable camera?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.setItem('useCamera', newState ? '1' : '0');
                        notif(newState ? 'success' : 'warning', 'Camera State Changed',
                            newState ? 'Your camera will be used during the exam' :
                            'Your camera will not be used');
                    } else {
                        cameraSwitch.checked = previousState;
                    }
                });
            });
        }
    </script>

    @yield('js')

</body>

</html>
