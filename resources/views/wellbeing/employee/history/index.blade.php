
@extends('wellbeing.layouts.employee')

@section('title', 'My History')
@section('page-title', 'My History')

@section('content')

    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Your wellbeing journey
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Your progress, at a glance.
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Look back at your wellbeing check-ins and personal reflections.
        </p>
    </section>


    {{-- SUMMARY --}}
    <section class="mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- TOTAL CHECK-INS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total check-ins
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">08</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Completed check-in sessions
                </p>
            </div>


            {{-- RECOMMENDATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Recommendations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">✧</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">16</p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Suggestions received
                </p>
            </div>


            {{-- LAST CHECK-IN --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Last check-in
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">⌁</span>
                    </div>
                </div>

                <p class="text-lg font-semibold text-[#263B32] mt-6">
                    15 Dec 2026
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Your latest activity
                </p>
            </div>

        </div>
    </section>


    {{-- HISTORY HEADER --}}
    <section class="mb-5">
        <h2 class="text-base font-semibold text-[#263B32]">
            Check-in history
        </h2>

        <p class="text-xs text-[#929B93] mt-1">
            A record of your previous wellbeing sessions.
        </p>
    </section>


    {{-- HISTORY LIST --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl overflow-hidden mb-8">

        {{-- HISTORY ITEM 1 --}}
        <div class="p-5 sm:p-6 border-b border-[#EDF0EC]">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center">
                        <span class="text-lg text-[#587A60]">◷</span>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#263B32]">
                            Monday, 15 December 2026
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            09:30 AM · Wellbeing check-in
                        </p>

                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-[10px] font-medium bg-[#EDF3EC] text-[#587A60] rounded-full px-3 py-1">
                                Good mood
                            </span>

                            <span class="text-[10px] font-medium bg-[#F1F0E9] text-[#8B8967] rounded-full px-3 py-1">
                                Assessment completed
                            </span>
                        </div>
                    </div>
                </div>

                <div class="sm:text-right">
                    <p class="text-[10px] text-[#A0A9A1]">
                        Session status
                    </p>

                    <span class="inline-flex mt-2 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                        Completed
                    </span>
                </div>

            </div>
        </div>


        {{-- HISTORY ITEM 2 --}}
        <div class="p-5 sm:p-6 border-b border-[#EDF0EC]">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-[#F3ECE8] flex items-center justify-center">
                        <span class="text-lg text-[#A47E68]">◷</span>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#263B32]">
                            Friday, 12 December 2026
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            02:15 PM · Wellbeing check-in
                        </p>

                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-[10px] font-medium bg-[#F8F2EE] text-[#A47E68] rounded-full px-3 py-1">
                                Okay mood
                            </span>

                            <span class="text-[10px] font-medium bg-[#F1F0E9] text-[#8B8967] rounded-full px-3 py-1">
                                Assessment completed
                            </span>
                        </div>
                    </div>
                </div>

                <div class="sm:text-right">
                    <p class="text-[10px] text-[#A0A9A1]">
                        Session status
                    </p>

                    <span class="inline-flex mt-2 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                        Completed
                    </span>
                </div>

            </div>
        </div>


        {{-- HISTORY ITEM 3 --}}
        <div class="p-5 sm:p-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF0F3] flex items-center justify-center">
                        <span class="text-lg text-[#72869A]">◷</span>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#263B32]">
                            Wednesday, 10 December 2026
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            10:00 AM · Wellbeing check-in
                        </p>

                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-[10px] font-medium bg-[#F0F3F6] text-[#72869A] rounded-full px-3 py-1">
                                Very good mood
                            </span>

                            <span class="text-[10px] font-medium bg-[#F1F0E9] text-[#8B8967] rounded-full px-3 py-1">
                                Assessment completed
                            </span>
                        </div>
                    </div>
                </div>

                <div class="sm:text-right">
                    <p class="text-[10px] text-[#A0A9A1]">
                        Session status
                    </p>

                    <span class="inline-flex mt-2 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                        Completed
                    </span>
                </div>

            </div>
        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Every small step is part of your journey.
        </p>

    </footer>

@endsection
