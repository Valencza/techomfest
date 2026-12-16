@extends('wellbeing.layouts.employee')

@section('title', 'Self Assessment')
@section('page-title', 'Wellbeing Check-in')

@section('content')



    {{-- PAGE INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Daily reflection
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Let's understand how you're doing.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            Reflect on your stress, energy, and sleep. Answer based on how
            you have been feeling recently.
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
                    Step 2 of 4
                </p>
            </div>

            <span class="text-xs font-semibold text-[#64866B]">50%</span>
        </div>

        <div class="w-full h-1.5 bg-[#EDF1EC] rounded-full overflow-hidden">
            <div class="w-1/2 h-full bg-[#78947B] rounded-full"></div>
        </div>

        <div class="grid grid-cols-4 mt-4 gap-2">
            <div class="text-[10px] text-[#78947B]">Daily Mood</div>
            <div class="text-[10px] font-semibold text-[#587A60]">Assessment</div>
            <div class="text-[10px] text-[#A0A9A1]">Face Analysis</div>
            <div class="text-[10px] text-[#A0A9A1] text-right">Result</div>
        </div>

    </section>


    <form action="{{ route('wellbeing.employee.assessment.store') }}" method="POST">
        @csrf

        {{-- ASSESSMENT CARD --}}
        <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-8">

            {{-- STRESS LEVEL --}}
            <div class="pb-7 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-lg">
                        ◌
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Stress Level
                        </h2>
                        <p class="text-[11px] text-[#929B93] mt-1">
                            How stressed have you been feeling recently?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
        ] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="stress_level" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[65px] flex flex-col items-center justify-center gap-1 rounded-xl border border-[#E9EDE8] text-center transition peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B] hover:border-[#A8C5AA]">
                                <span class="text-sm font-semibold text-[#34443A]">{{ $value }}</span>
                                <span class="text-[9px] sm:text-[10px] text-[#929B93]">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] text-[#A0A9A1]">
                    <span>Very low stress</span>
                    <span>Very high stress</span>
                </div>

                @error('stress_level')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

            </div>


            {{-- ENERGY LEVEL --}}
            <div class="py-7 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-lg">
                        ⚡
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Energy Level
                        </h2>
                        <p class="text-[11px] text-[#929B93] mt-1">
                            How would you describe your energy today?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
        ] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="energy_level" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[65px] flex flex-col items-center justify-center gap-1 rounded-xl border border-[#E9EDE8] text-center transition peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B] hover:border-[#A8C5AA]">
                                <span class="text-sm font-semibold text-[#34443A]">{{ $value }}</span>
                                <span class="text-[9px] sm:text-[10px] text-[#929B93]">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] text-[#A0A9A1]">
                    <span>Very low energy</span>
                    <span>Very high energy</span>
                </div>

                @error('energy_level')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

            </div>


            {{-- SLEEP QUALITY --}}
            <div class="py-7 border-b border-[#EDF0EC]">

                <div class="flex items-start gap-3 mb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#F0EEF5] flex items-center justify-center text-lg">
                        ☾
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Sleep Quality
                        </h2>
                        <p class="text-[11px] text-[#929B93] mt-1">
                            How well did you sleep last night?
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-3">
                    @foreach ([
            1 => 'Very Poor',
            2 => 'Poor',
            3 => 'Fair',
            4 => 'Good',
            5 => 'Excellent',
        ] as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="sleep_quality" value="{{ $value }}" class="peer sr-only"
                                required>

                            <div
                                class="min-h-[65px] flex flex-col items-center justify-center gap-1 rounded-xl border border-[#E9EDE8] text-center transition peer-checked:border-[#64866B] peer-checked:bg-[#EDF3EC] peer-checked:ring-1 peer-checked:ring-[#64866B] hover:border-[#A8C5AA]">
                                <span class="text-sm font-semibold text-[#34443A]">{{ $value }}</span>
                                <span class="text-[9px] sm:text-[10px] text-[#929B93]">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="flex justify-between mt-3 text-[10px] text-[#A0A9A1]">
                    <span>Very poor sleep</span>
                    <span>Excellent sleep</span>
                </div>

                @error('sleep_quality')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

            </div>


            {{-- PERSONAL NOTE --}}
            <div class="pt-7">

                <div class="flex items-start gap-3 mb-4">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-[#F5F1E9] flex items-center justify-center text-lg">
                        ✎
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Personal Note
                            <span class="text-[10px] font-normal text-[#A0A9A1]">(Optional)</span>
                        </h2>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            Is there anything else you'd like to share?
                        </p>
                    </div>
                </div>

                <textarea name="personal_note" rows="4" maxlength="1000"
                    placeholder="Write down anything that might be affecting how you feel today..."
                    class="w-full resize-none rounded-xl border border-[#E5EAE4] bg-[#FCFDFC] px-4 py-3 text-xs text-[#34443A] placeholder:text-[#AAB2AA] focus:border-[#78947B] focus:ring-2 focus:ring-[#78947B]/10 outline-none transition">{{ old('personal_note') }}</textarea>

                @error('personal_note')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                @enderror

            </div>


            {{-- PRIVACY NOTE --}}
            <div class="flex items-start gap-3 bg-[#F7F9F6] rounded-xl p-4 mt-7">
                <span class="text-[#78947B] text-base">ⓘ</span>

                <p class="text-[11px] text-[#7D897F] leading-relaxed">
                    Your assessment is private and intended to support
                    your personal wellbeing reflection. Individual responses
                    are not visible to your HR team.
                </p>
            </div>

            {{-- ACTIONS --}}
            <div class="flex items-center justify-between gap-4 mt-8 pt-6 border-t border-[#EDF0EC]">

                <a href="{{ route('wellbeing.employee.checkin') }}"
                    class="text-xs font-medium text-[#89948B] hover:text-[#263B32] transition">
                    ← Back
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
