@extends('wellbeing.layouts.employee')

@section('title', 'Check-in Details')
@section('page-title', 'Check-in Details')

@section('content')

    {{-- HEADER --}}
    <section class="mb-8">

        <a href="{{ route('employee.history') }}"
            class="inline-flex items-center gap-2 text-xs font-medium text-[#78947B] hover:text-[#426B53] transition mb-5">
            <span>←</span>
            Back to history
        </a>

        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Your wellbeing journey
        </p>

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">

            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Check-in details
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Review your wellbeing session and personal reflections.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full bg-[#EDF3EC] px-3 py-1.5 text-[10px] font-semibold text-[#587A60]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                Completed
            </span>

        </div>
    </section>


    {{-- SESSION INFORMATION --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-7 mb-6">

        <p class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
            Session information
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mt-5">

            <div>
                <p class="text-[11px] text-[#718078]">Session ID</p>
                <p class="text-sm font-semibold text-[#263B32] mt-1">
                    #{{ $id }}
                </p>
            </div>

            <div>
                <p class="text-[11px] text-[#718078]">Date</p>
                <p class="text-sm font-semibold text-[#263B32] mt-1">
                    15 December 2026
                </p>
            </div>

            <div>
                <p class="text-[11px] text-[#718078]">Time</p>
                <p class="text-sm font-semibold text-[#263B32] mt-1">
                    09:30 AM
                </p>
            </div>

        </div>

    </section>


    {{-- MOOD CHECK-IN --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-5">

        <div class="flex items-center gap-3 mb-5">

            <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                <span class="text-lg">☼</span>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Daily mood
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    How you felt during this check-in
                </p>
            </div>

        </div>

        <div class="rounded-xl bg-[#F3F6F2] p-5">

            <p class="text-[10px] text-[#89948B] mb-2">
                Selected mood
            </p>

            <div class="flex items-center gap-3">
                <span class="text-2xl">😊</span>

                <div>
                    <p class="text-sm font-semibold text-[#426B53]">
                        Good
                    </p>

                    <p class="text-[11px] text-[#89948B] mt-1">
                        Your recorded mood for this session.
                    </p>
                </div>
            </div>

        </div>

    </section>


    {{-- SELF ASSESSMENT --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-5">

        <div class="flex items-center gap-3 mb-6">

            <div class="w-10 h-10 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                <span class="text-lg">▤</span>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Self-assessment
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Your personal wellbeing assessment
                </p>
            </div>

        </div>

        <div class="space-y-6">

            {{-- STRESS --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-[#526257]">
                        Stress level
                    </p>

                    <p class="text-xs font-semibold text-[#263B32]">
                        2 / 5
                    </p>
                </div>

                <div class="w-full h-2 rounded-full bg-[#EDF0EC] overflow-hidden">
                    <div class="h-full w-[40%] rounded-full bg-[#A4B99F]"></div>
                </div>

                <p class="text-[10px] text-[#A0A9A1] mt-2">
                    Self-reported stress level
                </p>
            </div>


            {{-- ENERGY --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-[#526257]">
                        Energy level
                    </p>

                    <p class="text-xs font-semibold text-[#263B32]">
                        4 / 5
                    </p>
                </div>

                <div class="w-full h-2 rounded-full bg-[#EDF0EC] overflow-hidden">
                    <div class="h-full w-[80%] rounded-full bg-[#78947B]"></div>
                </div>

                <p class="text-[10px] text-[#A0A9A1] mt-2">
                    Self-reported energy level
                </p>
            </div>


            {{-- SLEEP --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-[#526257]">
                        Sleep quality
                    </p>

                    <p class="text-xs font-semibold text-[#263B32]">
                        3 / 5
                    </p>
                </div>

                <div class="w-full h-2 rounded-full bg-[#EDF0EC] overflow-hidden">
                    <div class="h-full w-[60%] rounded-full bg-[#B5AA83]"></div>
                </div>

                <p class="text-[10px] text-[#A0A9A1] mt-2">
                    Self-reported sleep quality
                </p>
            </div>

        </div>

        {{-- PERSONAL NOTE --}}
        <div class="mt-7 pt-5 border-t border-[#EDF0EC]">

            <p class="text-xs font-semibold text-[#526257] mb-2">
                Personal reflection
            </p>

            <div class="rounded-xl bg-[#F7F9F6] p-4">
                <p class="text-xs leading-relaxed text-[#718078]">
                    I had a fairly good day and felt comfortable with my activities.
                </p>
            </div>

        </div>

    </section>


    {{-- FACE ANALYSIS --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-5">

        <div class="flex items-center gap-3 mb-5">

            <div class="w-10 h-10 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                <span class="text-lg">◎</span>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Face analysis
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Optional facial expression analysis
                </p>
            </div>

        </div>

        <div class="rounded-xl bg-[#F7F9F6] p-5">

            <div class="flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs font-semibold text-[#526257]">
                        Analysis recorded
                    </p>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Facial expression metadata was available for this session.
                    </p>
                </div>

                <span class="shrink-0 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                    Available
                </span>

            </div>

            <div class="grid grid-cols-2 gap-4 mt-5 pt-5 border-t border-[#E9EDE8]">

                <div>
                    <p class="text-[10px] text-[#929B93]">
                        Detected expression
                    </p>

                    <p class="text-sm font-semibold text-[#263B32] mt-1">
                        Happy
                    </p>
                </div>

                <div>
                    <p class="text-[10px] text-[#929B93]">
                        Model
                    </p>

                    <p class="text-sm font-semibold text-[#263B32] mt-1">
                        face-api.js
                    </p>
                </div>

            </div>

        </div>

        <p class="text-[10px] text-[#A0A9A1] mt-4 leading-relaxed">
            Facial expression analysis is optional and does not determine
            or diagnose a person's mental health or wellbeing condition.
        </p>

    </section>


    {{-- RECOMMENDATIONS --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">

        <div class="flex items-center gap-3 mb-5">

            <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                <span class="text-lg">✧</span>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Recommendations received
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Suggestions associated with this session
                </p>
            </div>

        </div>

        <div class="space-y-3">

            <div class="flex items-start gap-3 p-4 rounded-xl bg-[#F7F9F6]">
                <div class="w-8 h-8 shrink-0 rounded-lg bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                    ☕
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#263B32]">
                        Take a mindful break
                    </p>

                    <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                        Take a few minutes away from your current activities
                        to pause and recharge.
                    </p>
                </div>
            </div>


            <div class="flex items-start gap-3 p-4 rounded-xl bg-[#F7F9F6]">
                <div class="w-8 h-8 shrink-0 rounded-lg bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                    ↗
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#263B32]">
                        Gentle movement
                    </p>

                    <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                        Try a short walk or gentle stretching during your day.
                    </p>
                </div>
            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <a href="{{ route('employee.history') }}"
            class="text-[10px] font-semibold text-[#64866B] hover:text-[#426B53] transition">
            Back to my history ↑
        </a>

    </footer>

@endsection
