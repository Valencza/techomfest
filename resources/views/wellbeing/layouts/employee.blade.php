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

<body class="min-h-screen bg-[#F5F7F4] font-sans text-[#263B32]">

    <div class="min-h-screen flex">

        @include('wellbeing.components.employee.sidebar')

        <div class="flex-1 min-w-0">

            @include('wellbeing.components.shared.topbar', [
                'workspaceRole' => 'Employee',
            ])

            <main class="max-w-[1600px] mx-auto p-5 sm:p-8 lg:p-10">
                @yield('content')
            </main>

        </div>

    </div>



    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
