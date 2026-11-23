<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed layout-navbar-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ url('/') }}/assets/" data-template="vertical-menu-template-free">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <input type="hidden" id="userEmail" value="{{ auth()->user()->email }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#fff">
    <meta name="msapplication-navbutton-color" content="#fff">
    <meta name="apple-mobile-web-app-status-bar-style" content="#fff">
    <title>SCRATCH</title>
    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/x-icon" href="{{ url('/') }}/assets/img/favicon-32x32.png" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ url('/') }}/assets/vendor/fonts/boxicons.css" />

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="stylesheet" href="{{ asset('assets\css\style_ujian\style_soal.css') }}">
    @stack('style')

</head>

<body class="bg-white">
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <aside id="layout-menu" class="layout-menu menu-vertical menu d-flex flex-column">
                <div class="d-flex justify-content-start menuBtn pt-3" id="">
                    <button class="btn px-3" id="sidebar-toggle">
                        <i class='bx bx-menu'></i>
                    </button>
                </div>

                <div class="menu-inner-shadow"></div>
                <div id="countdown" class="mx-2 py-2 text-center h3 mb-3 mt-1 align-content-center"></div>
                <hr class="mt-0 mx-auto mb-3" id="lineCountdown" />
                <p class="text-center mb-3 mt-1 fw-500" style="font-size: 1rem" id="titleSidebar">
                    {{ __('nav question') }}</p>
                {{-- <hr class="mt-0" /> --}}
                <div id="navigatorSoal" class="mx-auto"></div>
                @stack('sidebar-bottom')
            </aside>
            <div class="layout-page">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ url('/') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ url('/') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ url('/') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ url('/') }}/assets/js/jquery.countdown.min.js"></script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.rawgit.com/hilios/jQuery.countdown/2.2.0/dist/jquery.countdown.min.js"></script>
    {{-- <script src="{{ url('/') }}/assets/vendor/js/menu.js"></script> --}}
    {{-- <script src="{{ url('/') }}/assets/js/main.js"></script> --}}

    <script src="{{ asset('assets/js/js_ujian/soal_main.js') }}"></script>
    <script src="{{ asset('assets/js/get_translation.js') }}"></script>
    @stack('script')
</body>

</html>
