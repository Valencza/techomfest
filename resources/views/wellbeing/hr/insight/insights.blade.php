@extends('wellbeing.layouts.hr')

@section('title', 'Organization Insights')
@section('page-title', 'Organization Insights')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Data & Analitik
        </p>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                    Wawasan Organisasi
                </h1>

                <p class="text-sm text-[#89948B] mt-2">
                    Understand workplace wellbeing through aggregated organizational data.
                </p>
            </div>

            <div
                class="flex items-center gap-2 text-xs text-[#718078] bg-white border border-[#E9EDE8] rounded-xl px-4 py-3">
                <span class="text-[#78947B]">◷</span>
                <span>Periodee pelaporan:</span>
                <span class="font-semibold text-[#526257]">30 hari terakhir</span>
            </div>
        </div>
    </section>
    {{-- INSIGHT SUMMARY --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>

                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Kesejahteraan Organisasi
                </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#263B32]">
                Mengubah data lingkungan kerja menjadi wawasan yang bermakna.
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
                Indikator Utama
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Ringkasan indikator kesejahteraan organisasi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- WELLBEING SCORE --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Indeks Kesejahteraan
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✧</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalAssessments > 0 ? $wellbeingIndex : '—' }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Indikator gabungan
                </p>
            </div>


            {{-- PARTICIPATION --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Tingkat Partisipasi
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $participationRate }}%
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Partisipasi pemeriksaan kondisi karyawan
                </p>
            </div>


            {{-- POSITIVE MOOD --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Suasana hati positif
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">☼</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalAssessments > 0 ? $positiveMoodRate . '%' : '—' }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Distribusi suasana hati secara gabungan
                </p>
            </div>


            {{-- DEPARTMENTS --}}
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Departemen Aktif
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">▦</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $activeDepartments }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Departemen dengan data tersedia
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
                        Tren Suasana Hati
                    </h2>

                    <p class="text-[11px] text-[#929B93] mt-1">
                        Perubahan pola suasana hati secara gabungan
                    </p>
                </div>

                <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5">
                    Bulanan
                </span>
            </div>
            <div class="h-[220px] overflow-y-auto px-4 py-3 bg-[#F8FAF7] rounded-xl">
                @if ($moodTrends->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($moodTrends as $trend)
                            <div
                                class="flex items-center justify-between gap-4 p-3 rounded-lg bg-white border border-[#E9EDE8]">
                                <div>
                                    <p class="text-xs font-semibold text-[#526257]">
                                        {{ \Carbon\Carbon::parse($trend->date)->format('d M Y') }}
                                    </p>
                                    <p class="text-[10px] text-[#929B93] mt-1">
                                        {{ $trend->total }} assessments
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-[10px] text-[#929B93]">Rata-rata suasana hati</p>
                                    <p class="text-sm font-semibold text-[#78947B]">
                                        {{ number_format($trend->mood, 1) }} / 5
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-center">
                        <div class="w-12 h-12 rounded-full bg-[#EDF3EC] flex items-center justify-center mb-3">
                            <span class="text-xl text-[#78947B]">⌁</span>
                        </div>

                        <p class="text-xs font-semibold text-[#526257]">
                            Data tren suasana hati belum tersedia
                        </p>

                        <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                            Tren Suasana Hati will be displayed when sufficient
                            aggregated check-in data is available.
                        </p>
                    </div>
                @endif
            </div>
        </div>


        {{-- PARTICIPATION ANALYSIS --}}
        <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
            <div class="mb-6">
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Analisis Partisipasi
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Keterlibatan karyawan dalam pemeriksaan kondisi
                </p>
            </div>
            <div class="h-[220px] flex flex-col items-center justify-center px-5 bg-[#F8FAF7] rounded-xl">
                <div class="w-12 h-12 rounded-full bg-[#F1F0E9] flex items-center justify-center mb-3">
                    <span class="text-xl text-[#8B8967]">◷</span>
                </div>

                <p class="text-2xl font-semibold text-[#263B32]">
                    {{ $participationRate }}%
                </p>

                <p class="text-xs font-semibold text-[#526257] mt-2">
                    Partisipasi Karyawan
                </p>

                <p class="text-[11px] text-[#9AA39B] mt-2 text-center leading-relaxed">
                    {{ $participatingEmployees }} of {{ $totalEmployees }} active employees
                    participated in wellbeing check-ins during the last 30 days.
                </p>

                <div class="w-full max-w-[250px] h-2 rounded-full bg-[#E5EAE3] overflow-hidden mt-4">
                    <div class="h-full bg-[#A4B99F] rounded-full transition-all duration-500"
                        style="width: {{ min($participationRate, 100) }}%">
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- DEPARTMENT COMPARISON --}}
    <section
        class="bg-white border border-[#E7ECE5] rounded-lg p-6 sm:p-7 mb-8 shadow-[0_4px_18px_rgba(38,59,50,0.025)]">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-7 h-7 rounded-lg bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    </div>

                    <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#78947B]">
                        Ringkasan Departemen
                    </span>
                </div>

                <h2 class="text-[15px] font-semibold tracking-tight text-[#263B32]">
                    Perbandingan Departemen
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1.5 leading-relaxed">
                    Bandingkan indikator kesejahteraan gabungan antar departemen.
                </p>
            </div>

            <div
                class="inline-flex items-center gap-2.5 bg-[#F5F8F4] border border-[#E7ECE5] rounded-xl px-3.5 py-2.5 w-fit">
                <i data-lucide="layers-3" class="w-3.5 h-3.5 text-[#78947B]"></i>

                <span class="text-[10px] font-semibold text-[#587A60]">
                    Seluruh Organisasi
                </span>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto rounded-2xl border border-[#E9EDE8]">
            <table class="w-full min-w-[600px] text-left">

                <thead>
                    <tr class="bg-[#F7F9F6] border-b border-[#E9EDE8]">
                        <th class="px-5 py-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93]">
                            Departemen
                        </th>

                        <th
                            class="px-5 py-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93] text-center">
                            Partisipasi
                        </th>

                        <th
                            class="px-5 py-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93] text-center">
                            Indeks Kesejahteraan
                        </th>

                        <th
                            class="px-5 py-4 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#929B93] text-center">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#EEF1EC] bg-white">
                    @forelse ($departmentComparison as $department)
                        @php
                            $index = $department->wellbeing_index;
                        @endphp

                        <tr class="group hover:bg-[#F9FBF8] transition-colors duration-200">

                            {{-- DEPARTMENT --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 shrink-0 rounded-xl bg-[#F1F5EF] border border-[#E8EEE5] flex items-center justify-center text-[#78947B] group-hover:bg-[#E8EFE7] transition-colors">
                                        <i data-lucide="building-2" class="w-4 h-4"></i>
                                    </div>

                                    <p class="text-xs font-semibold text-[#263B32]">
                                        {{ $department->name }}
                                    </p>
                                </div>
                            </td>

                            {{-- PARTICIPATION --}}
                            <td class="px-5 py-4">
                                <div class="flex flex-col items-center gap-2">
                                    <p class="text-xs font-semibold text-[#526257] tabular-nums">
                                        {{ number_format($department->participation, 1) }}%
                                    </p>

                                    <div class="w-20 h-1.5 rounded-full bg-[#E9EDE7] overflow-hidden">
                                        <div class="h-full rounded-full bg-[#A4B99F] transition-all duration-500"
                                            style="width: {{ min(max($department->participation, 0), 100) }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- WELLBEING INDEX --}}
                            <td class="px-5 py-4 text-center">
                                @if ($index !== null)
                                    <span
                                        class="inline-flex items-center justify-center min-w-[48px] px-2.5 py-1.5 rounded-lg bg-[#F1F5EF] text-xs font-semibold text-[#587A60] tabular-nums">
                                        {{ number_format($index, 1) }}
                                    </span>
                                @else
                                    <span class="text-xs text-[#A0A9A1]">—</span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="px-5 py-4 text-center">
                                @if ($index !== null && $index >= 75)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#EAF3E7] text-[#5E805B] border border-[#DCE9D7]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#7DA176]"></span>
                                        Positif
                                    </span>
                                @elseif ($index !== null && $index >= 50)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#F4F2E8] text-[#8B8967] border border-[#EAE6D8]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#AAA47B]"></span>
                                        Sedang
                                    </span>
                                @elseif ($index !== null)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#F8EEE9] text-[#B17A68] border border-[#F0DED5]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#C58B75]"></span>
                                        Perlu Perhatian
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-semibold bg-[#F3F4F1] text-[#929B93] border border-[#E8EBE5]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#B0B6AE]"></span>
                                        Tidak Ada Data
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-14 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div
                                        class="w-12 h-12 rounded-2xl bg-[#F1F5EF] border border-[#E8EEE5] flex items-center justify-center mb-4">
                                        <i data-lucide="building-2" class="w-5 h-5 text-[#78947B]"></i>
                                    </div>

                                    <p class="text-xs font-semibold text-[#526257]">
                                        Belum ada data departemen
                                    </p>

                                    <p class="text-[11px] text-[#9AA39B] mt-2 max-w-[250px] leading-relaxed">
                                        Perbandingan Departemens will appear when aggregated wellbeing data becomes available.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PRIVACY FOOTNOTE --}}
        <div class="flex items-start gap-2.5 mt-4 px-1">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#91A28E] shrink-0 mt-0.5"></i>

            <p class="text-[10px] text-[#9AA39B] leading-relaxed">
                Informasi tingkat departemen hanya ditampilkan dalam bentuk gabungan.
            </p>
        </div>
    </section>
    {{-- KEY INSIGHTS --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Wawasan Utama
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Temuan organisasi dan hal-hal yang perlu diperhatikan.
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
                            Temuan Positif
                        </h3>

                        <p class="text-[10px] text-[#A0A9A1] mt-0.5">
                            Kekuatan Organisasi
                        </p>
                    </div>
                </div>


                <div class="bg-[#F8FAF7] rounded-xl p-4">
                    @forelse ($positiveInsights as $insight)
                        <div
                            class="flex items-start gap-3 {{ !$loop->first ? 'mt-3 pt-3 border-t border-[#E9EDE8]' : '' }}">
                            <span class="text-sm text-[#78947B]">✓</span>

                            <div>
                                <p class="text-xs font-medium text-[#526257]">
                                    {{ $insight['title'] }}
                                </p>
                                <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                                    {{ $insight['description'] }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs font-medium text-[#526257]">
                            Belum ada wawasan
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                            Positif organizational patterns will be identified
                            from aggregated wellbeing data.
                        </p>
                    @endforelse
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
                            Hal yang Perlu Diperhatikan
                        </h3>

                        <p class="text-[10px] text-[#A0A9A1] mt-0.5">
                            Area yang berpotensi ditingkatkan
                        </p>
                    </div>
                </div>
                <div class="bg-[#FAF8F6] rounded-xl p-4">
                    @forelse ($attentionInsights as $insight)
                        <div
                            class="flex items-start gap-3 {{ !$loop->first ? 'mt-3 pt-3 border-t border-[#EDE5DF]' : '' }}">
                            <span class="text-sm text-[#A47E68]">!</span>

                            <div>
                                <p class="text-xs font-medium text-[#526257]">
                                    {{ $insight }}
                                </p>

                                <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                                    Potential improvement area identified from aggregated wellbeing data.
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs font-medium text-[#526257]">
                            Belum ada area yang teridentifikasi
                        </p>

                        <p class="text-[11px] text-[#929B93] mt-1 leading-relaxed">
                            Areas that may require organizational attention
                            will appear when sufficient data is available.
                        </p>
                    @endforelse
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
                Wawasan organisasi yang mengutamakan privasi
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
            Bersama-sama mendukung lingkungan kerja yang lebih sehat.
        </p>
    </footer>
@endsection
