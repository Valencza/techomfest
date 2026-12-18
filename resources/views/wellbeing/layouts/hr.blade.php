<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HR Workspace') - Wellbeing Assistant</title>

    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
</head>

<body class="bg-[#F7F9F6] antialiased">

    <div class="min-h-screen flex">

        {{-- HR SIDEBAR --}}
        @include('wellbeing.components.hr.sidebar')

        <div class="flex-1 min-w-0 flex flex-col">

            {{-- SHARED TOPBAR --}}
            @include('wellbeing.components.shared.topbar', [
                'workspaceRole' => 'HR',
            ])
            <main class="flex-1 w-full max-w-[1600px] mx-auto p-5 sm:p-8">
                @yield('content')
            </main>

        </div>

    </div>
    {{-- <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ mix('js/app.js') }}"></script> --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>


    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
