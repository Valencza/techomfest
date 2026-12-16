@extends('wellbeing.layouts.hr')

@section('title', 'Organization Insights')
@section('page-title', 'Organization Insights')

@section('content')

    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Data & Analytics
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Organization Insights
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Understand workplace wellbeing through aggregated organizational data.
                </p>
            </div>

            <div
                class="flex items-center gap-2 text-xs text-[#718078] bg-white border border-[#E9EDE8] rounded-xl px-4 py-3">
                <span class="text-[#78947B]">◷</span>
                <span>Reporting period:</span>
                <span class="font-semibold text-[#526257]">Last 30 days</span>
            </div>
        </div>
    </section>


    {{-- INSIGHT SUMMARY --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8 relative overflow-hidden">

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Organizational wellbeing
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Turning workplace data into meaningful insights.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Explore aggregated wellbeing patterns, employee participation,
                and department-level trends to support healthier workplace initiatives.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>

    </section>


    {{-- KEY METRICS --}}
    <section class="mb-8">

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Key indicators
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Overview of organizational wellbeing indicators.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- WELLBEING SCORE --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Wellbeing index
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✧</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Aggregated indicator
                </p>
            </div>


            {{-- PARTICIPATION --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Participation rate
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Employee check-in participation
                </p>
            </div>


            {{-- POSITIVE MOOD --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Positive mood
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">☼</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Aggregated mood distribution
                </p>
            </div>


            {{-- DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Active departments
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">▦</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">—</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Departments with available data
                </p>
            </div>

        </div>

    </section>


    {{-- MOOD AND PARTICIPATION --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">

        {{-- MOOD TRENDS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Mood trends
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Changes in aggregated mood patterns
                    </p>
                </div>

                <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                    Monthly
                </span>
            </div>

            <div class="h-[220px] flex flex-col items-center justify-center text-center px-4 bg-[#F8FAF7] rounded-xl">

                <div class="w-12 h-12 rounded-full bg-[#EDF3EC] flex items-center justify-center mb-3">
                    <span class="text-xl text-[#78947B]">⌁</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    No mood trend data available
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                    Mood trends will be displayed when sufficient
                    aggregated check-in data is available.
                </p>

            </div>

        </div>


        {{-- PARTICIPATION ANALYSIS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="mb-6">
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Participation analysis
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Employee engagement with wellbeing check-ins
                </p>
            </div>

            <div class="h-[220px] flex flex-col items-center justify-center text-center px-4 bg-[#F8FAF7] rounded-xl">

                <div class="w-12 h-12 rounded-full bg-[#F1F0E9] flex items-center justify-center mb-3">
                    <span class="text-xl text-[#8B8967]">◷</span>
                </div>

                <p class="text-xs font-semibold text-[#526257]">
                    No participation data available
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                    Participation statistics will appear here
                    once check-in records are available.
                </p>

            </div>

        </div>

    </section>


    {{-- DEPARTMENT COMPARISON --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Department comparison
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Compare aggregated wellbeing indicators across departments.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5 w-fit">
                Organization-wide
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[560px] text-left">

                <thead>
                    <tr class="border-b border-[#EDF0EC]">
                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Department
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Participation
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Wellbeing index
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $departments = ['Human Resources', 'Information Technology', 'Finance', 'Operations'];
                    @endphp

                    @foreach ($departments as $department)
                        <tr class="border-b border-[#F0F2EF] last:border-0">

                            <td class="py-4 text-xs font-medium text-[#526257]">
                                {{ $department }}
                            </td>

                            <td class="py-4 text-xs text-[#929B93]">
                                —
                            </td>

                            <td class="py-4 text-xs text-[#929B93]">
                                —
                            </td>

                            <td class="py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 text-[10px] text-[#929B93] bg-[#F3F5F2] rounded-full px-3 py-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#AAB3AA]"></span>
                                    No data
                                </span>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <p class="text-[10px] text-[#A0A9A1] mt-4">
            Department-level information is displayed only in aggregated form.
        </p>

    </section>


    {{-- KEY INSIGHTS --}}
    <section class="mb-8">

        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Key insights
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Organizational observations and areas for attention.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- POSITIVE OBSERVATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center gap-3 mb-4">

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✓</span>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-[#526257]">
                            Positive observations
                        </h3>

                        <p class="text-[10px] text-[#A0A9A1] mt-0.5">
                            Organizational strengths
                        </p>
                    </div>

                </div>

                <div class="bg-[#F8FAF7] rounded-xl p-4">
                    <p class="text-xs font-medium text-[#526257]">
                        No insights available yet
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                        Positive organizational patterns will be identified
                        from aggregated wellbeing data.
                    </p>
                </div>

            </div>


            {{-- AREAS FOR ATTENTION --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">

                <div class="flex items-center gap-3 mb-4">

                    <div class="w-9 h-9 rounded-xl bg-[#F5EEE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">!</span>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-[#526257]">
                            Areas for attention
                        </h3>

                        <p class="text-[10px] text-[#A0A9A1] mt-0.5">
                            Potential improvement areas
                        </p>
                    </div>

                </div>

                <div class="bg-[#FAF8F6] rounded-xl p-4">
                    <p class="text-xs font-medium text-[#526257]">
                        No areas identified yet
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                        Areas that may require organizational attention
                        will appear when sufficient data is available.
                    </p>
                </div>

            </div>

        </div>

    </section>


    {{-- PRIVACY NOTICE --}}
    <section class="bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">

        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Privacy-first organizational insights
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                All insights on this page are intended to represent
                aggregated organizational patterns. Individual self-assessments,
                personal notes, and individual face-analysis results remain private
                and are not accessible to HR.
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
