@extends('wellbeing.layouts.employee')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- WELCOME --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Ruang kesejahteraan pribadi Anda
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Hello, {{ auth()->user()->name ?? 'there' }}.
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Luangkan waktu sejenak untuk diri sendiri. Bagaimana perasaan Anda hari ini?
        </p>
    </section>


    {{-- CHECK-IN BANNER --}}
    <section class="relative overflow-hidden bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8">

        <div class="relative z-10 max-w-xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Luangkan waktu untuk diri sendiri
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Bagaimana perasaan Anda hari ini?
            </h2>

            <p class="text-sm text-[#718078] mt-2 leading-relaxed max-w-md">
                Check in with yourself, reflect on your daily wellbeing,
                and discover small steps that may help you feel better.
            </p>

            <a href="{{ route('wellbeing.employee.checkin') }}"
                class="group inline-flex items-center gap-3 mt-6 rounded-xl bg-emerald-800 px-5 py-3 text-xs font-semibold text-white hover:bg-[#345640] transition duration-200 shadow-sm">
                Mulai pemeriksaan kondisi

                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="m13 6 6 6-6 6" />
                </svg>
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
                    Ringkasan kesejahteraan Anda
                </h2>
                <p class="text-xs text-[#929B93] mt-1">
                    Ringkasan aktivitas pribadi Anda.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            {{-- TOTAL CHECK-INS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Pemeriksaan Kondisi
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalCheckins }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Pemeriksaan kondisi yang telah Anda selesaikan
                </p>
            </div>


            {{-- RECOMMENDATIONS --}}
            {{-- RECOMMENDATIONS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Rekomendasi
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z" />
                            <path d="m19 16 .9 2.1L22 19l-2.1.9L19 22l-.9-2.1L16 19l2.1-.9L19 16Z" />
                        </svg>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalRecommendations }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Saran untuk kesejahteraan Anda
                </p>
            </div>


            {{-- WELLBEING ACTIVITY --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5 hover:border-[#C9D8CA] transition">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Aktivitas terbaru
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12h4l3-8 4 16 3-8h4" />
                        </svg>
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
                        Belum ada aktivitas
                    </p>
                @endif

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Aktivitas kesejahteraan terbaru Anda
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
                        Rekomendasi terbaru
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Saran kesejahteraan yang dipersonalisasi untuk Anda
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
                            Rekomendasi dari sesi terbaru Anda
                        </p>

                        <span class="text-xs font-semibold text-[#78947B]">
                            {{ $latestRecommendations->count() }} suggestions
                        </span>
                    </div>

                    <div class="space-y-3">

                        @foreach ($latestRekomendasi as $item)
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F8FAF7]">

                                <div
                                    class="w-8 h-8 shrink-0 rounded-lg bg-[#EDF3EC] flex items-center justify-center text-[#78947B]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z" />
                                    </svg>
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
                            Belum ada rekomendasi
                        </p>

                        <p class="text-xs text-[#89948B] mt-2">
                            Selesaikan pemeriksaan kondisi untuk mendapatkan saran yang dipersonalisasi.
                        </p>
                    </div>

                @endif

            </div>

        </div>


        {{-- RECENT CHECK-INS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-[#263B32]">
                        Pemeriksaan kondisi terbaru
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Riwayat aktivitas pribadi Anda
                    </p>
                </div>

                <a href="{{ route('wellbeing.employee.history') }}"
                    class="group inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#64866B] hover:text-[#426B53] transition whitespace-nowrap">

                    Lihat riwayat

                    <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m13 6 6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if ($recentCheckins->isNotEmpty())

                <div class="mt-5 space-y-1">
                    @foreach ($recentCheckins as $checkin)
                        <div
                            class="flex items-center justify-between gap-3 border-b border-[#F0F2EF] last:border-0 py-3.5">

                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 shrink-0 rounded-xl bg-[#F3F6F2] flex items-center justify-center text-[#78947B]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#526257]">
                                        Pemeriksaan Kondisi
                                    </p>

                                    <p class="text-[10px] text-[#929B93] mt-1">
                                        {{ $checkin->started_at?->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>

                            <span
                                class="text-[10px] font-medium text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5 whitespace-nowrap">
                                {{ ucfirst(str_replace('_', ' ', $checkin->status)) }}
                            </span>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="min-h-[190px] flex flex-col items-center justify-center text-center px-4">

                    <div class="w-12 h-12 rounded-2xl bg-[#F3F6F2] flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-[#78947B]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </div>

                    <p class="text-xs font-semibold text-[#526257]">
                        Belum ada riwayat pemeriksaan kondisi
                    </p>

                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[230px] leading-relaxed">
                        Pemeriksaan kondisi yang telah Anda selesaikan akan ditampilkan di sini.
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
            Jaga diri Anda, satu langkah setiap hari.
        </p>

    </footer>

@endsection
