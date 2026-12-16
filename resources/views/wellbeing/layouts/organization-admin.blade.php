<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Organization Admin') - Wellbeing Assistant</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="bg-[#F7F9F6] antialiased">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('wellbeing.components.organization-admin.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- TOPBAR --}}
            @include('wellbeing.components.shared.topbar', [
                'workspaceRole' => 'Organization Admin',
                'accountLabel' => 'Organization Administrator',
            ])

            {{-- PAGE CONTENT --}}
            <main class="flex-1 w-full max-w-[1600px] mx-auto p-5 sm:p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>

</html>
