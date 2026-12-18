<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Employee Dashboard') | Wellbeing</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#F5F7F4] font-sans text-[#263B32] overflow-x-hidden">

    {{-- DESKTOP SIDEBAR + MAIN --}}
    <div class="min-h-screen lg:flex">

        {{-- SIDEBAR --}}
        @include('wellbeing.components.employee.sidebar')

        {{-- MAIN AREA --}}
        <div class="flex-1 min-w-0 w-full">

            {{-- TOPBAR --}}
            @include('wellbeing.components.shared.topbar', [
                'workspaceRole' => 'Employee',
            ])

            {{-- PAGE CONTENT --}}
            <main class="w-full max-w-[1600px] mx-auto p-5 sm:p-8 lg:p-10">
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


    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>


    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const sidebar = document.getElementById('employeeSidebar');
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
                    closeSidebar();
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });

        });
    </script>

</body>

</html>
