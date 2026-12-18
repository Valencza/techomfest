@extends('wellbeing.layouts.employee')

@section('title', 'My History')
@section('page-title', 'My History')

@section('content')

    {{-- PAGE INTRO --}}
    <section class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#587A60]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#78947B]">
                        Perjalanan kesejahteraan Anda
                    </p>
                </div>

                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#263B32]">
                    Riwayat Saya
                </h1>

                <p class="text-sm text-[#89948B] mt-2 leading-relaxed">
                    Lihat kembali pemeriksaan kondisi dan refleksi pribadi Anda.
                </p>
            </div>

            <a href="{{ route('wellbeing.employee.checkin') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-semibold hover:bg-[#304F3C] transition duration-200 shadow-sm shrink-0">

                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>

                Pemeriksaan Kondisi Baru
            </a>
        </div>
    </section>


    {{-- SUMMARY CARDS --}}
    <section class="mb-9">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- TOTAL CHECK-INS --}}
            <div
                class="group bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 hover:border-[#C8D8C8] hover:shadow-[0_8px_24px_rgba(38,59,50,0.04)] transition duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Pemeriksaan Kondisi
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-end gap-2 mt-5">
                    <p class="text-3xl font-semibold tracking-tight text-[#263B32]">
                        {{ str_pad($totalCheckins, 2, '0', STR_PAD_LEFT) }}
                    </p>
                    <span class="text-[10px] text-[#9AA49B] mb-1.5">sessions</span>
                </div>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Perjalanan kesejahteraan yang telah Anda jalani
                </p>
            </div>


            {{-- RECOMMENDATIONS --}}
            <div
                class="group bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 hover:border-[#D8D5C3] hover:shadow-[0_8px_24px_rgba(38,59,50,0.04)] transition duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Rekomendasi
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z" />
                            <path d="m19 16 1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2Z" />
                        </svg>
                    </div>
                </div>

                <div class="flex items-end gap-2 mt-5">
                    <p class="text-3xl font-semibold tracking-tight text-[#263B32]">
                        {{ str_pad($totalRecommendations, 2, '0', STR_PAD_LEFT) }}
                    </p>
                    <span class="text-[10px] text-[#9AA49B] mb-1.5">suggestions</span>
                </div>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Rekomendasi kesejahteraan yang diterima
                </p>
            </div>


            {{-- LAST CHECK-IN --}}
            <div
                class="group bg-white border border-[#E8EDE7] rounded-2xl p-5 sm:p-6 hover:border-[#DCCFC6] hover:shadow-[0_8px_24px_rgba(38,59,50,0.04)] transition duration-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Pemeriksaan kondisi terakhir
                    </p>

                    <div class="w-10 h-10 rounded-xl bg-[#F3ECE8] flex items-center justify-center text-[#A47E68]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M8 3v3M16 3v3" />
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M3 10h18" />
                            <path d="m9 15 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <p class="text-xl font-semibold tracking-tight text-[#263B32] mt-6">
                    {{ $latestCheckin ? \Carbon\Carbon::parse($latestCheckin->started_at)->format('d M Y') : 'No activity yet' }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-2">
                    Sesi terbaru Anda
                </p>
            </div>

        </div>
    </section>


    {{-- HISTORY SECTION HEADER --}}
    <section class="mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-[#263B32]">
                    Riwayat pemeriksaan kondisi
                </h2>

                <p class="text-xs text-[#929B93] mt-1.5">
                    Catatan sesi kesejahteraan Anda sebelumnya.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 text-[10px] text-[#8A968B]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                Catatan aktivitas pribadi
            </div>
        </div>
    </section>


    {{-- HISTORY LIST --}}
    <section class="bg-white border border-[#E8EDE7] rounded-2xl overflow-hidden mb-8">

        @forelse($checkins as $checkin)
            @php
                $moodRating = optional($checkin->selfAssessment)->mood_rating;

                $moodLabels = [
                    1 => [
                        'label' => 'Bad mood',
                        'class' => 'bg-[#F8F0EC] text-[#A47E68]',
                    ],
                    2 => [
                        'label' => 'Not good mood',
                        'class' => 'bg-[#F8F0EC] text-[#A47E68]',
                    ],
                    3 => [
                        'label' => 'Okay mood',
                        'class' => 'bg-[#F3F1E8] text-[#898568]',
                    ],
                    4 => [
                        'label' => 'Good mood',
                        'class' => 'bg-[#EDF3EC] text-[#587A60]',
                    ],
                    5 => [
                        'label' => 'Very good mood',
                        'class' => 'bg-[#EEF2F6] text-[#72869A]',
                    ],
                ];

                $mood = $moodLabels[$moodRating] ?? null;

                $isCompleted = $checkin->status === 'completed';

                $hasAssessment = $checkin->selfAssessment !== null;
            @endphp

            {{-- HISTORY ITEM --}}
            <div class="p-5 sm:p-6 border-b border-[#EDF0EC] last:border-b-0 hover:bg-[#FCFDFC] transition duration-200">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                    {{-- LEFT CONTENT --}}
                    <div class="flex items-start gap-4 min-w-0">

                        {{-- SESSION ICON --}}
                        <div
                            class="w-11 h-11 shrink-0 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </div>

                        {{-- SESSION INFORMATION --}}
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#263B32]">
                                {{ \Carbon\Carbon::parse($checkin->started_at)->format('l, d F Y') }}
                            </p>

                            <p class="text-[11px] text-[#929B93] mt-1.5">
                                {{ \Carbon\Carbon::parse($checkin->started_at)->format('h:i A') }}
                                <span class="mx-1 text-[#C6CEC6]">•</span>
                                Pemeriksaan kondisi
                            </p>

                            {{-- MOOD & ASSESSMENT BADGES --}}
                            <div class="flex flex-wrap items-center gap-2 mt-3">

                                @if ($mood)
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[10px] font-medium {{ $mood['class'] }} rounded-full px-3 py-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                        {{ $mood['label'] }}
                                    </span>
                                @endif

                                @if ($hasPenilaian)
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[10px] font-medium bg-[#F1F0E9] text-[#8B8967] rounded-full px-3 py-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 12 2 2 4-4" />
                                            <circle cx="12" cy="12" r="9" />
                                        </svg>
                                        Penilaian selesai
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>


                    {{-- RIGHT CONTENT --}}
                    <div class="flex items-center justify-between sm:justify-end gap-5 sm:gap-8 pl-[60px] sm:pl-0">

                        {{-- STATUS --}}
                        <div class="sm:text-right">
                            <p class="text-[9px] text-[#A0A9A1]">
                                Status sesi
                            </p>

                            @if ($isSelesai)
                                <span
                                    class="inline-flex items-center gap-1.5 mt-2 text-[10px] font-semibold text-[#587A60] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                    Selesai
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 mt-2 text-[10px] font-semibold text-[#A47E68] bg-[#F8F2EE] rounded-full px-3 py-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    Sedang berlangsung
                                </span>
                            @endif
                        </div>


                        {{-- VIEW DETAILS --}}
                        <a href="{{ route('wellbeing.employee.history.show', $checkin->id) }}"
                            class="group inline-flex items-center gap-2 whitespace-nowrap text-[11px] font-semibold text-[#587A60] hover:text-[#263B32] transition duration-200">

                            Lihat detail

                            <span
                                class="w-7 h-7 rounded-lg flex items-center justify-center group-hover:bg-[#EDF3EC] group-hover:border-[#D6E2D5] transition duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </span>
                        </a>

                    </div>

                </div>


            </div>

        @empty

            {{-- EMPTY STATE --}}
            <div class="px-6 py-16 sm:py-20 text-center">

                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60] mb-5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </div>

                <h3 class="text-sm font-semibold text-[#263B32]">
                    Belum ada riwayat pemeriksaan kondisi
                </h3>

                <p class="text-xs text-[#929B93] mt-2 max-w-sm mx-auto leading-relaxed">
                    Perjalanan kesejahteraan Anda starts with your first check-in.
                    Complete a session to see your progress here.
                </p>

                <a href="{{ route('wellbeing.employee.checkin') }}"
                    class="inline-flex items-center justify-center gap-2 mt-6 px-5 py-3 rounded-xl bg-[#426B53] text-white text-xs font-semibold hover:bg-[#304F3C] transition duration-200 shadow-sm">

                    Mulai pemeriksaan kondisi

                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>

            </div>
        @endforelse

        @if ($checkins->hasPages())
            <div class="px-6 pb-6">
                <div class="mt-6 border-t border-[#E9EDE8] pt-5">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                        {{-- Pagination Info --}}
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-800" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-[#263B32]">
                                    Showing {{ $checkins->firstItem() }}–{{ $checkins->lastItem() }}
                                    <span class="text-[#829087] font-normal">
                                        of {{ $checkins->total() }} records
                                    </span>
                                </p>
                                <p class="text-[10px] text-[#9AA59C] mt-0.5">
                                    Ringkasan riwayat pemeriksaan kondisi
                                </p>
                            </div>
                        </div>

                        {{-- Pagination Controls --}}
                        <div class="flex items-center justify-between sm:justify-end gap-1.5">

                            {{-- Previous --}}
                            @if ($checkins->onFirstPage())
                                <span
                                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-[#E9EDE8] text-[#C2CBC3] cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $checkins->previousPageUrl() }}"
                                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-[#DCE5DB] bg-white text-emerald-800 hover:bg-emerald-50 hover:border-emerald-200 transition"
                                    aria-label="Sebelumnya page">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($checkins->getUrlRange(max(1, $checkins->currentPage() - 2), min($checkins->lastPage(), $checkins->currentPage() + 2)) as $page => $url)
                                @if ($page == $checkins->currentPage())
                                    <span
                                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-emerald-800 text-white text-xs font-semibold shadow-sm shadow-emerald-900/15">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-xl text-xs font-medium text-[#647568] hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if ($checkins->hasMorePages())
                                <a href="{{ $checkins->nextPageUrl() }}"
                                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-[#DCE5DB] bg-white text-emerald-800 hover:bg-emerald-50 hover:border-emerald-200 transition"
                                    aria-label="Berikutnya page">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            @else
                                <span
                                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-[#E9EDE8] text-[#C2CBC3] cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        @endif

    </section>


    {{-- FOOTER --}}
    <footer
        class="mt-9 pt-5 pb-3 border-t border-[#E9EDE8] flex flex-col sm:flex-row sm:items-center justify-between gap-2">

        <p class="text-[10px] text-[#A0A9A1]">
            © {{ date('Y') }} Wellbeing Assistant
        </p>

        <p class="text-[10px] text-[#A0A9A1]">
            Setiap langkah kecil merupakan bagian dari perjalanan Anda.
        </p>

    </footer>

@endsection
