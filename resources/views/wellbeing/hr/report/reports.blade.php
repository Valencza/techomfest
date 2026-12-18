@extends('wellbeing.layouts.hr')

@section('title', 'Wellbeing Reports')
@section('page-title', 'Reports')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Pusat Pelaporan
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Laporan Kesejahteraan
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Tinjau dan siapkan laporan kesejahteraan organisasi.
        </p>
    </section>

    {{-- REPORT OVERVIEW --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Pelaporan Organisasi
                </span>
            </span>

            <h2 class="text-xl sm:text-2xl font-semibold text-[#263B32]">
                Laporan yang jelas untuk mendukung keputusan tempat kerja yang lebih baik.
            </h2>

            <p class="text-sm text-[#718078] mt-3 leading-relaxed max-w-xl">
                Access summarized wellbeing information to evaluate
                organizational participation, trends, and program outcomes.
            </p>
        </div>

        <div class="absolute -right-12 -bottom-24 w-64 h-64 rounded-full border-[35px] border-white/20 hidden sm:block">
        </div>
    </section>
    {{-- REPORT SUMMARY --}}
    <section class="mb-8">
        <div class="mb-5">
            <h2 class="text-base font-semibold text-[#263B32]">
                Ringkasan Laporan
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Ringkasan laporan organisasi yang tersedia.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total Laporan
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalReports }}
                </p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Laporan organisasi yang telah dibuat
                </p>
            </div>
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Laporan Tersedia
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $availableReports }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Laporan yang siap diakses
                </p>
            </div>
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Terakhir Dibuat
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $lastGenerated ? \Carbon\Carbon::parse($lastGenerated)->format('d M Y') : '—' }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Tanggal laporan terbaru
                </p>
            </div>
        </div>
    </section>
    {{-- REPORT GENERATOR --}}
    <section class="bg-white border border-[#E7ECE5] rounded-lg p-6 sm:p-7 mb-8 shadow-[0_4px_18px_rgba(38,59,50,0.025)]">

        {{-- HEADER --}}
        <div class="flex items-start justify-between gap-4 mb-7">
            <div>
                <div class="flex items-center gap-2 mb-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <i data-lucide="file-chart-column" class="w-4 h-4"></i>
                    </div>

                    <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#78947B]">
                        Analitik & Laporan
                    </span>
                </div>

                <h2 class="text-[15px] mt-3 font-semibold tracking-tight text-[#263B32]">
                    Buat Laporan
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1.5 leading-relaxed">
                    Pilih jenis laporan dan periode pelaporan.
                </p>
            </div>

            <div
                class="hidden sm:flex w-10 h-10 rounded-xl bg-[#F7F9F6] border border-[#E9EDE8] items-center justify-center text-[#78947B]">
                <i data-lucide="file-down" class="w-4 h-4"></i>
            </div>
        </div>

        {{-- FORM --}}
        <form action="{{ route('wellbeing.hr.reports.generate') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- REPORT TYPE --}}
                <div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#526257] mb-3">
                        <i data-lucide="layout-list" class="w-3.5 h-3.5 text-[#78947B]"></i>
                        Jenis laporan
                    </label>

                    <div class="relative">
                        <select name="report_type"
                            class="w-full appearance-none rounded-xl border border-[#E3EAE1] bg-[#F8FAF7] px-4 py-3.5 pr-11 text-xs font-medium text-[#526257] transition-all duration-200 hover:border-[#C8D7C4] focus:outline-none focus:bg-white focus:border-[#78947B] focus:ring-4 focus:ring-[#78947B]/10">
                            <option value="">Pilih jenis laporan</option>
                            <option value="wellbeing">Ringkasan Kesejahteraan</option>
                            <option value="participation">Laporan Partisipasi</option>
                            <option value="mood">Laporan Distribusi Suasana Hati</option>
                            <option value="department">Laporan Perbandingan Departemen</option>
                            <option value="program">Laporan Program Kesejahteraan</option>
                        </select>

                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-[#929B93] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <p class="text-[10px] text-[#A0A9A1] mt-2">
                        Pilih data yang ingin disertakan.
                    </p>
                </div>

                {{-- REPORTING PERIOD --}}
                <div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-[#526257] mb-3">
                        <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-[#78947B]"></i>
                        Periodee pelaporan
                    </label>

                    <div class="relative">
                        <select name="period"
                            class="w-full appearance-none rounded-xl border border-[#E3EAE1] bg-[#F8FAF7] px-4 py-3.5 pr-11 text-xs font-medium text-[#526257] transition-all duration-200 hover:border-[#C8D7C4] focus:outline-none focus:bg-white focus:border-[#78947B] focus:ring-4 focus:ring-[#78947B]/10">
                            <option value="">Pilih periode pelaporan</option>
                            <option value="monthly">Bulanan</option>
                            <option value="quarterly">Triwulanan</option>
                            <option value="yearly">Tahunan</option>
                        </select>

                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-[#929B93] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <p class="text-[10px] text-[#A0A9A1] mt-2">
                        Tentukan rentang waktu laporan Anda.
                    </p>
                </div>

            </div>

            {{-- ACTION --}}
            <div
                class="mt-7 pt-5 border-t border-[#EEF1EC] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div class="flex items-start gap-3">
                    <i data-lucide="info" class="w-3.5 h-3.5 text-[#91A28E] shrink-0 mt-0.5"></i>

                    <p class="text-[10px] text-[#9AA39B] leading-relaxed max-w-sm">
                        Laporan are generated from aggregated organizational wellbeing data.
                    </p>
                </div>
                <button type="submit"
                    class="group inline-flex items-center justify-center gap-3 rounded-xl bg-emerald-800 px-6 py-3.5 text-sm font-semibold text-white transition duration-200 hover:bg-green-800 active:scale-[0.98]">

                    <i data-lucide="file-chart-column"
                        class="h-4 w-4 text-green-100 transition-transform duration-200 group-hover:scale-110"></i>

                    <span>Buat Laporan</span>

                    <i data-lucide="arrow-right"
                        class="h-4 w-4 text-green-200 transition-transform duration-200 group-hover:translate-x-1"></i>

                </button>

            </div>

        </form>
    </section>
    {{-- REPORT HISTORY --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-6 mb-8">

        {{-- SECTION HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <div class="flex items-center gap-2.5">
                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-green-50 text-green-900">
                        <i data-lucide="history" class="w-4 h-4"></i>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">
                            Riwayat Laporan
                        </h2>

                        <p class="text-xs text-gray-500 mt-0.5">
                            Laporan organisasi yang pernah dibuat
                        </p>
                    </div>
                </div>
            </div>

            <span
                class="inline-flex items-center gap-2 w-fit rounded-lg bg-gray-50 border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600">
                <span class="w-1.5 h-1.5 rounded-full bg-green-700"></span>
                Laporan Terbaru
            </span>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto rounded-xl border border-gray-100">

            <table class="w-full min-w-[650px] text-left">

                {{-- TABLE HEAD --}}
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Nama Laporan
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Jenis Laporan
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Periode
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Dibuat
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-gray-500 text-right">
                            Tindakan
                        </th>

                    </tr>
                </thead>


                {{-- TABLE BODY --}}
                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse ($reports as $report)
                        <tr class="transition-colors duration-150 hover:bg-gray-50">

                            {{-- REPORT NAME --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex items-center justify-center w-9 h-9 rounded-lg bg-gray-50 border border-gray-100 text-gray-500">
                                        <i data-lucide="file-chart-column" class="w-4 h-4"></i>
                                    </div>

                                    <div>
                                        <p class="text-xs font-semibold text-gray-800">
                                            {{ ucfirst($report->report_type) }} Report
                                        </p>

                                        <p class="text-[11px] text-gray-400 mt-1">
                                            Organisasial report
                                        </p>
                                    </div>

                                </div>
                            </td>


                            {{-- REPORT TYPE --}}
                            <td class="px-5 py-4">
                                <span class="text-xs font-medium text-gray-600">
                                    {{ ucfirst($report->report_type) }}
                                </span>
                            </td>


                            {{-- PERIOD --}}
                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-600">
                                    {{ ucfirst($report->period) }}
                                </span>
                            </td>


                            {{-- GENERATED --}}
                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-500">
                                    {{ $report->generated_at ? $report->generated_at->format('d M Y') : '—' }}
                                </span>
                            </td>


                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                <span
                                    class="inline-flex items-center gap-1.5 rounded-md bg-green-50 border border-green-100 px-2.5 py-1.5 text-[10px] font-semibold text-green-800">

                                    <span class="w-1.5 h-1.5 rounded-full bg-green-700"></span>

                                    {{ ucfirst($report->status) }}

                                </span>

                            </td>


                            {{-- ACTION --}}
                            <td class="px-5 py-4 text-right">

                                <a href="{{ route('wellbeing.hr.reports.show', $report->id) }}"
                                    class="group inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition duration-150 hover:border-green-800 hover:bg-green-900 hover:text-white">

                                    Lihat Detail

                                    <i data-lucide="arrow-right"
                                        class="w-3.5 h-3.5 transition-transform duration-150 group-hover:translate-x-0.5"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">

                                <div class="flex flex-col items-center">

                                    <div
                                        class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gray-50 border border-gray-100 text-gray-400 mb-4">
                                        <i data-lucide="file-search" class="w-6 h-6"></i>
                                    </div>

                                    <p class="text-sm font-semibold text-gray-700">
                                        Belum ada laporan
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1.5">
                                        Dibuat reports will appear here.
                                    </p>

                                </div>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- PRIVACY NOTICE --}}
    <section class="bg-[#F3F6F2] border border-[#E3EAE1] rounded-xl p-4 flex items-start gap-3">

        <div class="w-8 h-8 shrink-0 rounded-lg bg-white flex items-center justify-center text-[#587A60]">
            <span class="text-base">♧</span>
        </div>

        <div>
            <p class="text-xs font-semibold text-[#526257]">
                Privasi dan perlindungan data
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Laporan must contain aggregated organizational information only.
                Individual self-assessments, personal notes, and individual
                face-analysis results must never be included in HR reports.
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
