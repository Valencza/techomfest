<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Organisasi Administrator') - Wellbeing Assistant</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        wellbeing: {
                            primary: '#426B53',
                            dark: '#263B32',
                            sage: '#E8EFE7',
                            background: '#F5F7F4',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        ::selection {
            background-color: #DCE8DC;
            color: #263B32;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #F5F7F4;
        }

        ::-webkit-scrollbar-thumb {
            background: #D5DED4;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #AAB9A9;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F5F7F4] font-sans text-[#263B32] overflow-x-hidden">

    {{-- ORGANIZATION ADMIN WORKSPACE --}}
    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR --}}
        @include('wellbeing.components.organization-admin.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 min-w-0 w-full">

            {{-- SHARED TOPBAR --}}
            @include('wellbeing.components.shared.topbar', [
                'workspaceRole' => 'Organization Admin',
                'accountLabel' => 'Organization Administrator',
            ])

            {{-- PAGE CONTENT --}}
            <main class="w-full max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-10">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- MOBILE SIDEBAR OVERLAY --}}
    <div id="sidebarOverlay"
        class="fixed inset-0 z-40 bg-black/40 backdrop-blur-[2px]
        opacity-0 invisible pointer-events-none
        transition-all duration-300 lg:hidden">
    </div>

    {{-- LUCIDE ICONS --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- PROJECT JAVASCRIPT --}}
    <script src="{{ asset('js/app.js') }}"></script>

    {{-- INITIALIZE ICONS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    {{-- MOBILE SIDEBAR SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const sidebar = document.getElementById('organizationAdminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            if (!sidebar || !toggle || !overlay) return;

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');

                overlay.classList.remove(
                    'opacity-0',
                    'invisible',
                    'pointer-events-none'
                );

                overlay.classList.add(
                    'opacity-100',
                    'visible',
                    'pointer-events-auto'
                );

                toggle.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');

                overlay.classList.remove(
                    'opacity-100',
                    'visible',
                    'pointer-events-auto'
                );

                overlay.classList.add(
                    'opacity-0',
                    'invisible',
                    'pointer-events-none'
                );

                toggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            }

            toggle.addEventListener('click', function() {
                const isOpen =
                    toggle.getAttribute('aria-expanded') === 'true';

                if (isOpen) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            overlay.addEventListener('click', closeSidebar);

            sidebar.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('-translate-x-full');

                    overlay.classList.remove(
                        'opacity-100',
                        'visible',
                        'pointer-events-auto'
                    );

                    overlay.classList.add(
                        'opacity-0',
                        'invisible',
                        'pointer-events-none'
                    );

                    toggle.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('overflow-hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });

        });
    </script>

</body>

</html>
