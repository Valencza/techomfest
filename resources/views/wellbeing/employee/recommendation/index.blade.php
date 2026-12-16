@extends('wellbeing.layouts.employee')

@section('title', 'Recommendations')
@section('page-title', 'Recommendations')

@section('content')

    {{-- INTRODUCTION --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#78947B] mb-2">
            Your personal wellbeing
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            A little care goes a long way.
        </h1>

        <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
            Explore small activities that may support your daily wellbeing.
        </p>
    </section>


    {{-- DAILY INSIGHT --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">
        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#587A60]">
            Your daily insight
        </span>

        <h2 class="text-xl font-semibold text-[#263B32] mt-3">
            Small steps matter.
        </h2>

        <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-xl">
            Taking a moment to pause and recharge can be a meaningful
            part of your everyday wellbeing routine.
        </p>
    </section>


    {{-- RECOMMENDATION HEADER --}}
    <section class="mb-5">
        <h2 class="text-base font-semibold text-[#263B32]">
            Recommended activities
        </h2>

        <p class="text-xs text-[#929B93] mt-1">
            Simple activities you can try throughout your day.
        </p>
    </section>


    {{-- RECOMMENDATION CARDS --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

        {{-- ACTIVITY 1 --}}
        <article class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div class="w-11 h-11 rounded-xl bg-[#EDF3EC] flex items-center justify-center">
                    <span class="text-xl text-[#587A60]">☕</span>
                </div>

                <span class="text-[10px] font-medium text-[#78947B] bg-[#F1F5F0] px-3 py-1.5 rounded-full">
                    5–10 minutes
                </span>
            </div>

            <h3 class="text-sm font-semibold text-[#263B32] mt-5">
                Take a mindful break
            </h3>

            <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                Step away from your current activities for a moment.
                Give yourself time to pause and recharge.
            </p>

            <div class="mt-5 pt-4 border-t border-[#EDF0EC]">
                <p class="text-[10px] text-[#78947B] font-medium">
                    Suggested activity
                </p>
            </div>
        </article>


        {{-- ACTIVITY 2 --}}
        <article class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div class="w-11 h-11 rounded-xl bg-[#F1F0E9] flex items-center justify-center">
                    <span class="text-xl text-[#8B8967]">↗</span>
                </div>

                <span class="text-[10px] font-medium text-[#8B8967] bg-[#F5F4EF] px-3 py-1.5 rounded-full">
                    5–10 minutes
                </span>
            </div>

            <h3 class="text-sm font-semibold text-[#263B32] mt-5">
                Gentle movement
            </h3>

            <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                Try a short walk or gentle stretching to take a break
                from sitting for too long.
            </p>

            <div class="mt-5 pt-4 border-t border-[#EDF0EC]">
                <p class="text-[10px] text-[#78947B] font-medium">
                    Suggested activity
                </p>
            </div>
        </article>


        {{-- ACTIVITY 3 --}}
        <article class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div class="w-11 h-11 rounded-xl bg-[#F3ECE8] flex items-center justify-center">
                    <span class="text-xl text-[#A47E68]">☼</span>
                </div>

                <span class="text-[10px] font-medium text-[#A47E68] bg-[#F8F2EE] px-3 py-1.5 rounded-full">
                    3–5 minutes
                </span>
            </div>

            <h3 class="text-sm font-semibold text-[#263B32] mt-5">
                Mindful breathing
            </h3>

            <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                Take a few comfortable, unhurried breaths.
                Focus on the present moment.
            </p>

            <div class="mt-5 pt-4 border-t border-[#EDF0EC]">
                <p class="text-[10px] text-[#78947B] font-medium">
                    Suggested activity
                </p>
            </div>
        </article>


        {{-- ACTIVITY 4 --}}
        <article class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
            <div class="flex items-start justify-between">
                <div class="w-11 h-11 rounded-xl bg-[#EDF0F3] flex items-center justify-center">
                    <span class="text-xl text-[#72869A]">♡</span>
                </div>

                <span class="text-[10px] font-medium text-[#72869A] bg-[#F0F3F6] px-3 py-1.5 rounded-full">
                    5 minutes
                </span>
            </div>

            <h3 class="text-sm font-semibold text-[#263B32] mt-5">
                Personal reflection
            </h3>

            <p class="text-xs text-[#89948B] mt-2 leading-relaxed">
                Take a moment to recognize something positive
                from your day.
            </p>

            <div class="mt-5 pt-4 border-t border-[#EDF0EC]">
                <p class="text-[10px] text-[#78947B] font-medium">
                    Suggested activity
                </p>
            </div>
        </article>

    </section>


    {{-- FEEDBACK --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">

        <h2 class="text-sm font-semibold text-[#263B32]">
            How helpful are these suggestions?
        </h2>

        <p class="text-[11px] text-[#929B93] mt-1">
            Your feedback helps us improve future recommendations.
        </p>

        <div class="flex flex-wrap gap-3 mt-5">

            <button type="button"
                class="rounded-xl border border-[#E5EAE4] px-4 py-2.5 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                Not helpful
            </button>

            <button type="button"
                class="rounded-xl border border-[#E5EAE4] px-4 py-2.5 text-xs font-medium text-[#718078] hover:bg-[#F7F9F6] transition">
                Somewhat helpful
            </button>

            <button type="button"
                class="rounded-xl border border-[#C9D8CA] bg-[#EDF3EC] px-4 py-2.5 text-xs font-semibold text-[#587A60] hover:bg-[#E3EDE2] transition">
                Helpful
            </button>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8]">
        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>
    </footer>

@endsection
