@extends('wellbeing.layouts.hr')

@section('title', 'HR Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- WELCOME --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Organization wellbeing
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Welcome to your HR workspace.
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Monitor organizational wellbeing and employee participation.
        </p>
    </section>


    {{-- OVERVIEW BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-xl">

            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Organization overview
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Building a healthier workplace.
            </h2>

            <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-md">
                Understand employee participation, observe organizational
                wellbeing trends, and support a healthier work environment.
            </p>

        </div>

        <div class="absolute -right-10 -bottom-20 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
        <div class="absolute right-16 -bottom-16 w-40 h-40 rounded-full bg-white/20 hidden sm:block"></div>

    </section>


    {{-- ORGANIZATION OVERVIEW --}}
    <section class="mb-8">

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Organization overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                A summary of organizational wellbeing activities.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- TOTAL EMPLOYEES --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total employees
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">♙</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Registered organization members
                </p>
            </div>


            {{-- PARTICIPATION --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Check-in participation
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Participation rate
                </p>
            </div>


            {{-- TOTAL CHECK-INS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total check-ins
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">⌁</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Recorded check-in sessions
                </p>
            </div>


            {{-- WELLBEING PROGRAMS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Wellbeing programs
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">✧</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Available organization programs
                </p>
            </div>

        </div>

    </section>


    {{-- ANALYTICS --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">

        {{-- WELLBEING TRENDS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between mb-6">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Wellbeing trends
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Aggregated self-assessment trends
                    </p>
                </div>

                <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                    Monthly
                </span>

            </div>

            <div class="h-[190px] flex flex-col items-center justify-center text-center px-4 bg-[#F8FAF7] rounded-xl">

                <div class="w-11 h-11 rounded-full bg-[#EDF3EC] flex items-center justify-center mb-3">
                    <span class="text-xl text-[#78947B]">⌁</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    No trend data available
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[230px] leading-relaxed">
                    Organizational trends will appear here when sufficient
                    aggregated check-in data is available.
                </p>

            </div>

        </div>


        {{-- MOOD DISTRIBUTION --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between mb-6">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Mood distribution
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Aggregated employee mood check-ins
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                    <span class="text-lg">☼</span>
                </div>

            </div>

            @php
                $moods = [
                    ['label' => 'Very good', 'color' => 'bg-[#78947B]'],
                    ['label' => 'Good', 'color' => 'bg-[#A4B99F]'],
                    ['label' => 'Okay', 'color' => 'bg-[#C5B98D]'],
                    ['label' => 'Not good', 'color' => 'bg-[#C59B83]'],
                    ['label' => 'Bad', 'color' => 'bg-[#B77F7F]'],
                ];
            @endphp

            <div class="space-y-5">

                @foreach ($moods as $mood)
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <p class="text-xs text-[#718078]">
                                {{ $mood['label'] }}
                            </p>

                            <p class="text-[10px] text-[#A0A9A1]">
                                —
                            </p>

                        </div>

                        <div class="w-full h-2 rounded-full bg-[#EDF0EC] overflow-hidden">
                            <div class="h-full w-0 {{ $mood['color'] }} rounded-full"></div>
                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </section>


    {{-- LOWER CONTENT --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        {{-- ORGANIZATION INSIGHTS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Organization insights
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Key observations from organizational data
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                    <span class="text-lg">✧</span>
                </div>

            </div>

            <div class="min-h-[160px] flex flex-col items-center justify-center text-center px-4">

                <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mb-4">
                    <span class="text-xl text-[#78947B]">⌁</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    Insights are not available yet
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                    Organization-level insights will be generated
                    when sufficient aggregated data is available.
                </p>

            </div>

        </div>


        {{-- WELLBEING PROGRAMS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between">

                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Wellbeing programs
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Organization wellbeing initiatives
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                    <span class="text-lg">✧</span>
                </div>

            </div>

            <div class="min-h-[160px] flex flex-col items-center justify-center text-center px-4">

                <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mb-4">
                    <span class="text-xl text-[#78947B]">＋</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    No programs available
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                    Organization wellbeing programs will appear here
                    once they have been created.
                </p>

            </div>

        </div>

    </section>


    {{-- PRIVACY NOTICE --}}
    <section class="mt-8 bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">

        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>

        <div>

            <p class="text-xs font-semibold text-[#526257]">
                Employee privacy matters
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                This dashboard displays aggregated organizational information.
                Individual self-assessments, personal notes, and facial expression
                analysis are private and are not accessible through the HR dashboard.
            </p>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Supporting a healthier workplace, together.
        </p>

    </footer>

@endsection
