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

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ str_pad($totalCheckins, 2, '0', STR_PAD_LEFT) }}
                </p>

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

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ str_pad($totalRecommendations, 2, '0', STR_PAD_LEFT) }}
                </p>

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
                    {{ $latestCheckin ? \Carbon\Carbon::parse($latestCheckin->started_at)->format('d M Y') : 'No activity yet' }}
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

        @forelse($checkins as $checkin)
            @php
                $moodRating = optional($checkin->selfAssessment)->mood_rating;

                $moodLabels = [
                    1 => [
                        'label' => 'Bad mood',
                        'class' => 'bg-[#F8F2EE] text-[#A47E68]',
                    ],
                    2 => [
                        'label' => 'Not good mood',
                        'class' => 'bg-[#F8F2EE] text-[#A47E68]',
                    ],
                    3 => [
                        'label' => 'Okay mood',
                        'class' => 'bg-[#F1F0E9] text-[#8B8967]',
                    ],
                    4 => [
                        'label' => 'Good mood',
                        'class' => 'bg-[#EDF3EC] text-[#587A60]',
                    ],
                    5 => [
                        'label' => 'Very good mood',
                        'class' => 'bg-[#F0F3F6] text-[#72869A]',
                    ],
                ];

                $mood = $moodLabels[$moodRating] ?? null;

                $isCompleted = $checkin->status === 'completed';

                $hasAssessment = $checkin->selfAssessment !== null;
            @endphp

            <div class="p-5 sm:p-6 border-b border-[#EDF0EC] last:border-b-0">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                    <div class="flex items-start gap-4">

                        <div class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center">
                            <span class="text-lg text-[#587A60]">◷</span>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-[#263B32]">
                                {{ \Carbon\Carbon::parse($checkin->started_at)->format('l, d F Y') }}
                            </p>

                            <p class="text-[11px] text-[#929B93] mt-1">
                                {{ \Carbon\Carbon::parse($checkin->started_at)->format('h:i A') }}
                                · Wellbeing check-in
                            </p>

                            <div class="flex flex-wrap gap-2 mt-3">

                                @if ($mood)
                                    <span class="text-[10px] font-medium {{ $mood['class'] }} rounded-full px-3 py-1">
                                        {{ $mood['label'] }}
                                    </span>
                                @endif

                                @if ($hasAssessment)
                                    <span
                                        class="text-[10px] font-medium bg-[#F1F0E9] text-[#8B8967] rounded-full px-3 py-1">
                                        Assessment completed
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>


                    <div class="sm:text-right">

                        <p class="text-[10px] text-[#A0A9A1]">
                            Session status
                        </p>

                        @if ($isCompleted)
                            <span
                                class="inline-flex mt-2 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                                Completed
                            </span>
                        @else
                            <span
                                class="inline-flex mt-2 text-[10px] font-semibold text-[#A47E68] bg-[#F8F2EE] rounded-full px-3 py-1.5">
                                In progress
                            </span>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('wellbeing.employee.history.show', $checkin->id) }}"
                                class="group inline-flex items-center gap-1.5 whitespace-nowrap text-[11px] font-semibold text-[#587A60] hover:text-[#263B32] transition">

                                View details

                                <i data-lucide="arrow-right" class="w-3 h-3"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>

        @empty

            {{-- EMPTY STATE --}}
            <div class="px-6 py-16 text-center">

                <div class="w-14 h-14 mx-auto rounded-2xl bg-[#EDF3EC] flex items-center justify-center mb-4">
                    <span class="text-2xl text-[#587A60]">◷</span>
                </div>

                <h3 class="text-sm font-semibold text-[#263B32]">
                    No check-in history yet
                </h3>

                <p class="text-xs text-[#929B93] mt-2 max-w-sm mx-auto">
                    Your wellbeing journey starts with your first check-in.
                    Complete a session to see your progress here.
                </p>

                <a href="{{ route('wellbeing.employee.checkin') }}"
                    class="inline-flex items-center mt-5 px-5 py-2.5 rounded-xl bg-[#426B53] text-white text-xs font-semibold hover:bg-[#263B32] transition">
                    Start a check-in
                </a>

            </div>
        @endforelse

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
