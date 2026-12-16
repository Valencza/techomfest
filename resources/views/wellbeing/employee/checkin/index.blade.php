@extends('wellbeing.layouts.employee')

@section('title', 'Wellbeing Check-in')
@section('page-title', 'Wellbeing Check-in')

@section('content')



    {{-- PAGE INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Daily reflection
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Let's check in with yourself.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            Take a moment to understand how you are feeling today.
            There are no right or wrong answers.
        </p>
    </section>


    {{-- PROGRESS --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-5 sm:p-6 mb-6">

        <div class="flex items-center justify-between mb-3">
            <div>
                <p class="text-xs font-semibold text-[#263B32]">
                    Your check-in progress
                </p>
                <p class="text-[11px] text-[#929B93] mt-1">
                    Step 1 of 4
                </p>
            </div>

            <span class="text-xs font-semibold text-[#64866B]">
                25%
            </span>
        </div>

        <div class="w-full h-1.5 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-1/4 h-full bg-[#78947B] rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 mt-4 gap-2">
            <div class="text-[10px] font-medium text-[#587A60]">Daily Mood</div>
            <div class="text-[10px] text-[#A0A9A1]">Assessment</div>
            <div class="text-[10px] text-[#A0A9A1]">Face Analysis</div>
            <div class="text-[10px] text-[#A0A9A1] text-right">Result</div>
        </div>

    </section>


    {{-- MOOD SELECTION --}}
    <form action="{{ route('wellbeing.employee.checkin.store') }}" method="POST">
        @csrf

        <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-8">

            <div class="mb-7">
                <span
                    class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#EDF3EC] text-[#587A60] text-lg mb-4">
                    ☺
                </span>

                <h2 class="text-lg font-semibold text-[#263B32]">
                    How are you feeling today?
                </h2>

                <p class="text-xs text-[#929B93] mt-2 leading-relaxed">
                    Choose the option that best describes your mood right now.
                </p>
            </div>


            {{-- MOOD OPTIONS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

                {{-- VERY GOOD --}}
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="very_good" class="peer sr-only" required>

                    <div
                        class="h-full min-h-[130px] flex flex-col items-center justify-center text-center border border-[#E9EDE8] rounded-xl p-4 transition-all duration-200 hover:border-[#A8C5AA] hover:bg-[#F8FAF7] peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B]">

                        <span class="text-3xl mb-3">😊</span>

                        <span class="text-xs font-semibold text-[#34443A]">
                            Very Good
                        </span>

                        <span class="text-[10px] text-[#929B93] mt-1">
                            Feeling great
                        </span>
                    </div>
                </label>


                {{-- GOOD --}}
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="good" class="peer sr-only">

                    <div
                        class="h-full min-h-[130px] flex flex-col items-center justify-center text-center border border-[#E9EDE8] rounded-xl p-4 transition-all duration-200 hover:border-[#A8C5AA] hover:bg-[#F8FAF7] peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B]">

                        <span class="text-3xl mb-3">🙂</span>

                        <span class="text-xs font-semibold text-[#34443A]">
                            Good
                        </span>

                        <span class="text-[10px] text-[#929B93] mt-1">
                            Feeling positive
                        </span>
                    </div>
                </label>


                {{-- OKAY --}}
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="okay" class="peer sr-only">

                    <div
                        class="h-full min-h-[130px] flex flex-col items-center justify-center text-center border border-[#E9EDE8] rounded-xl p-4 transition-all duration-200 hover:border-[#A8C5AA] hover:bg-[#F8FAF7] peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B]">

                        <span class="text-3xl mb-3">😐</span>

                        <span class="text-xs font-semibold text-[#34443A]">
                            Okay
                        </span>

                        <span class="text-[10px] text-[#929B93] mt-1">
                            Just alright
                        </span>
                    </div>
                </label>


                {{-- NOT GOOD --}}
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="not_good" class="peer sr-only">

                    <div
                        class="h-full min-h-[130px] flex flex-col items-center justify-center text-center border border-[#E9EDE8] rounded-xl p-4 transition-all duration-200 hover:border-[#A8C5AA] hover:bg-[#F8FAF7] peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B]">

                        <span class="text-3xl mb-3">😔</span>

                        <span class="text-xs font-semibold text-[#34443A]">
                            Not Good
                        </span>

                        <span class="text-[10px] text-[#929B93] mt-1">
                            Feeling low
                        </span>
                    </div>
                </label>


                {{-- BAD --}}
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="bad" class="peer sr-only">

                    <div
                        class="h-full min-h-[130px] flex flex-col items-center justify-center text-center border border-[#E9EDE8] rounded-xl p-4 transition-all duration-200 hover:border-[#A8C5AA] hover:bg-[#F8FAF7] peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B]">

                        <span class="text-3xl mb-3">😞</span>

                        <span class="text-xs font-semibold text-[#34443A]">
                            Bad
                        </span>

                        <span class="text-[10px] text-[#929B93] mt-1">
                            Having a hard day
                        </span>
                    </div>
                </label>

            </div>

            @error('mood')
                <p class="text-xs text-red-500 mt-3">{{ $message }}</p>
            @enderror


            {{-- PRIVACY NOTE --}}
            <div class="flex items-start gap-3 bg-[#F7F9F6] rounded-xl p-4 mt-7">
                <span class="text-[#78947B] text-base">ⓘ</span>

                <p class="text-[11px] text-[#7D897F] leading-relaxed">
                    Your responses are personal and confidential.
                    Your individual mood selection will not be shown to your HR team.
                </p>
            </div>


            {{-- ACTIONS --}}
            <div class="flex items-center justify-between gap-4 mt-8 pt-6 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.employee.dashboard') }}"
                    class="text-xs font-medium text-[#89948B] hover:text-[#263B32] transition">
                    ← Back to dashboard
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-3 rounded-xl bg-[#426B53] px-6 py-3.5 text-xs font-semibold text-white hover:bg-[#345640] transition shadow-sm">
                    Continue
                    <span class="text-base">→</span>
                </button>

            </div>

        </section>

    </form>



@endsection
