@extends('wellbeing.layouts.employee')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- WELCOME --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Your personal wellbeing space
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Hello, {{ auth()->user()->name ?? 'there' }}.
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Take a moment for yourself. How are you feeling today?
        </p>
    </section>


    {{-- CHECK-IN BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Make time for yourself
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                How are you feeling today?
            </h2>

            <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-md">
                Check in with yourself, reflect on your daily wellbeing,
                and discover small steps that may help you feel better.
            </p>

            <a href="{{ route('wellbeing.employee.checkin') }}"
                class="inline-flex items-center gap-3 mt-6 rounded-xl bg-[#426B53] px-5 py-3 text-xs font-semibold text-white hover:bg-[#345640] transition duration-200 shadow-sm">
                Start wellbeing check-in
                <span class="text-base">→</span>
            </a>
        </div>

        <div class="absolute -right-10 -bottom-20 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
        <div class="absolute right-16 -bottom-16 w-40 h-40 rounded-full bg-white/20 hidden sm:block"></div>

    </section>


    {{-- WELLBEING OVERVIEW --}}
    <section class="mb-8">

        <div class="flex items-end justify-between mb-5">
            <div>
                <h2 class="text-base font-semibold text-[#263B32]">
                    Your wellbeing overview
                </h2>
                <p class="text-xs text-[#929B93] mt-1">
                    A personal summary of your activity.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            {{-- TOTAL CHECK-INS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total check-ins
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalCheckins }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Your completed check-ins
                </p>
            </div>


            {{-- RECOMMENDATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Recommendations
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">✧</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalRecommendations }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Suggestions for your wellbeing
                </p>
            </div>


            {{-- WELLBEING ACTIVITY --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Latest activity
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <span class="text-lg">⌁</span>
                    </div>
                </div>
                @if ($latestCheckin)
                    <p class="text-sm font-semibold text-[#263B32] mt-6">
                        {{ ucfirst(str_replace('_', ' ', $latestCheckin->status)) }}
                    </p>

                    <p class="text-[11px] text-[#A0A9A1] mt-1">
                        {{ $latestCheckin->started_at?->format('d M Y, H:i') }}
                    </p>
                @else
                    <p class="text-sm font-semibold text-[#263B32] mt-6">
                        No activity yet
                    </p>
                @endif

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Your latest wellbeing activity
                </p>
            </div>

        </div>
    </section>


    {{-- LOWER CONTENT --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        {{-- LATEST RECOMMENDATION --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Latest recommendation
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Your personalized wellbeing suggestions
                    </p>
                </div>

                <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                    <span class="text-lg">✧</span>
                </div>
            </div>

           <div class="mt-5">

            @if ($latestRecommendations->isNotEmpty())

                <div class="mb-4 flex items-center justify-between">
                    <p class="text-xs text-[#929B93]">
                        Recommendations from your latest session
                    </p>

                    <span class="text-xs font-semibold text-[#78947B]">
                        {{ $latestRecommendations->count() }} suggestions
                    </span>
                </div>

                <div class="space-y-3">

                    @foreach ($latestRecommendations as $item)
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F8FAF7]">

                            <div class="w-8 h-8 shrink-0 rounded-lg bg-[#EDF3EC] flex items-center justify-center">
                                <span class="text-sm text-[#78947B]">✧</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-[#526257]">
                                    {{ $item->recommendation->title }}
                                </p>

                                <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                                    {{ $item->recommendation->description }}
                                </p>
                            </div>

                            <span class="text-[10px] font-semibold text-[#78947B]">
                                {{ $item->rank }}
                            </span>

                        </div>
                    @endforeach

                </div>

                <p class="text-[10px] text-[#929B93] mt-4">
                    Session #{{ $latestRecommendationSession->id }}
                    ·
                    {{ $latestRecommendationSession->started_at->format('d M Y, H:i') }}
                </p>

            @else

                <div class="min-h-[170px] flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mb-4">
                        <span class="text-xl text-[#78947B]">✧</span>
                    </div>

                    <p class="text-sm font-semibold text-[#526257]">
                        No recommendations yet
                    </p>

                    <p class="text-xs text-[#89948B] mt-2">
                        Complete a wellbeing check-in to receive personalized suggestions.
                    </p>
                </div>

            @endif

        </div>

        </div>


        {{-- RECENT CHECK-INS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Recent check-ins
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Your personal activity history
                    </p>
                </div>

                <a href="{{ route('wellbeing.employee.history') }}"
                    class="text-[11px] font-semibold text-[#64866B] hover:text-[#426B53] transition">
                    View history →
                </a>
            </div>

            @if ($recentCheckins->isNotEmpty())

                <div class="mt-5 space-y-3">
                    @foreach ($recentCheckins as $checkin)
                        <div class="flex items-center justify-between gap-3 border-b border-[#F0F2EF] pb-3">

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    Wellbeing Check-in
                                </p>

                                <p class="text-[10px] text-[#929B93] mt-1">
                                    {{ $checkin->started_at?->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <span class="text-[10px] font-medium text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1">
                                {{ ucfirst(str_replace('_', ' ', $checkin->status)) }}
                            </span>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="min-h-[170px] flex flex-col items-center justify-center text-center px-4">

                    <div class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mb-4">
                        <span class="text-xl text-[#78947B]">◷</span>
                    </div>

                    <p class="text-xs font-semibold text-[#526257]">
                        No check-in history
                    </p>

                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[230px] leading-relaxed">
                        Your completed wellbeing check-ins will appear here.
                    </p>

                </div>

            @endif

        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Take care of yourself, one day at a time.
        </p>

    </footer>

@endsection
