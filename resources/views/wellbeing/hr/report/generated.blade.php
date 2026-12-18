@extends('wellbeing.layouts.hr')

@section('title', 'Generated Wellbeing Report')
@section('page-title', 'Report Result')

@section('content')

    {{-- PAGE HEADER --}}
    <section class="mb-8 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-5">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <div class="flex items-center justify-center w-7 h-7 rounded-lg bg-[#EDF3EC] text-[#587A60]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8" />
                        <path d="M8 17h8" />
                        <path d="M8 9h2" />
                    </svg>
                </div>

                <p class="text-[10px] font-semibold tracking-[0.16em] uppercase text-[#78947B]">
                    Pusat Pelaporan
                </p>
            </div>

            <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                {{ ucfirst($reportData['report_type']) }} Report
            </h1>

            <p class="text-[13px] text-[#89948B] mt-2 leading-relaxed">
                Laporan kesejahteraan organisasi untuk periode pelaporan yang dipilih.
            </p>
        </div>

        <div class="inline-flex items-center gap-2.5 bg-[#F1F6EF] border border-[#E3ECE0] rounded-xl px-4 py-3 w-fit">
            <div class="flex items-center justify-center w-6 h-6 rounded-full bg-[#DFEBDD]">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                    stroke="#587A60" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </div>

            <div>
                <p class="text-[11px] font-semibold text-[#526C54]">
                    Berhasil Dibuat
                </p>
                <p class="text-[10px] text-[#829482] mt-0.5">
                    Laporan siap diunduh
                </p>
            </div>
        </div>
    </section>


    {{-- REPORT INFORMATION --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-7 mb-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F0F4EE] text-[#587A60]">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 16v-4" />
                    <path d="M12 8h.01" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Informasi Laporan
                </h2>
                <p class="text-[11px] text-[#929B93] mt-1">
                    Ringkasan laporan yang dibuat beserta cakupannya.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="rounded-xl border border-[#EEF1EC] bg-[#FAFBF9] p-4">
                <p class="text-[10px] font-medium uppercase tracking-wide text-[#929B93]">
                    Jenis Laporan
                </p>
                <p class="text-sm font-semibold text-[#526257] mt-2">
                    {{ ucfirst($reportData['report_type']) }}
                </p>
            </div>

            <div class="rounded-xl border border-[#EEF1EC] bg-[#FAFBF9] p-4">
                <p class="text-[10px] font-medium uppercase tracking-wide text-[#929B93]">
                    Periodee Pelaporan
                </p>
                <p class="text-sm font-semibold text-[#526257] mt-2">
                    {{ ucfirst($reportData['period']) }}
                </p>
            </div>

            <div class="rounded-xl border border-[#EEF1EC] bg-[#FAFBF9] p-4">
                <p class="text-[10px] font-medium uppercase tracking-wide text-[#929B93]">
                    Tanggal Mulai
                </p>
                <div class="flex items-center gap-2 mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="#829482" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4" />
                        <path d="M8 2v4" />
                        <path d="M3 10h18" />
                    </svg>

                    <p class="text-sm font-semibold text-[#526257]">
                        {{ $reportData['start_date'] }}
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-[#EEF1EC] bg-[#FAFBF9] p-4">
                <p class="text-[10px] font-medium uppercase tracking-wide text-[#929B93]">
                    Tanggal Selesai
                </p>
                <div class="flex items-center gap-2 mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="#829482" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4" />
                        <path d="M8 2v4" />
                        <path d="M3 10h18" />
                    </svg>

                    <p class="text-sm font-semibold text-[#526257]">
                        {{ $reportData['end_date'] }}
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- REPORT SUMMARY --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 sm:p-7 mb-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F0F4EE] text-[#587A60]">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3v18h18" />
                    <path d="m19 9-5 5-4-4-5 5" />
                </svg>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Ringkasan Laporan
                </h2>
                <p class="text-[11px] text-[#929B93] mt-1">
                    Metrik utama yang dikumpulkan selama periode pelaporan.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- CHECK-INS --}}
            <div class="relative overflow-hidden rounded-xl border border-[#E8EEE5] bg-[#F8FAF7] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Pemeriksaan Kondisi Selesai
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4" />
                            <path d="M8 2v4" />
                            <path d="M3 10h18" />
                            <path d="m9 16 2 2 4-4" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $reportData['total_checkins'] }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Pemeriksaan kondisi karyawan yang tercatat
                </p>
            </div>

            {{-- ASSESSMENTS --}}
            <div class="relative overflow-hidden rounded-xl border border-[#E8EEE5] bg-[#F8FAF7] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Penilaian Mandiri
                    </p>

                    <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6" />
                            <path d="M8 13h8" />
                            <path d="M8 17h5" />
                        </svg>
                    </div>
                </div>

                <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                    {{ $reportData['total_assessments'] }}
                </p>

                <p class="text-[10px] text-[#929B93] mt-2">
                    Penilaian kesejahteraan yang telah diselesaikan
                </p>
            </div>

            {{-- WELLBEING METRICS --}}
            @if ($reportData['report_type'] === 'wellbeing')
                @foreach ([
            'average_mood' => 'Average Mood',
            'average_stress' => 'Average Stress',
            'average_energy' => 'Average Energy',
            'average_sleep' => 'Average Sleep',
        ] as $key => $label)
                    <div class="rounded-xl border border-[#E8EEE5] bg-[#F8FAF7] p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-medium text-[#7D897F]">
                                {{ $label }}
                            </p>

                            <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3v18" />
                                    <path d="M3 12h18" />
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                            </div>
                        </div>

                        <p class="text-3xl font-semibold tracking-tight text-[#263B32] mt-5">
                            {{ isset($reportData[$key]) && $reportData[$key] !== null ? number_format($reportData[$key], 1) : '—' }}
                            @if (isset($reportData[$key]) && $reportData[$key] !== null)
                                <span class="text-sm font-medium text-[#929B93]">/ 5</span>
                            @endif
                        </p>

                        <p class="text-[10px] text-[#929B93] mt-2">
                            Skor rata-rata untuk periode yang dipilih
                        </p>
                    </div>
                @endforeach
            @endif

        </div>


        {{-- ORGANIZATIONAL INSIGHTS --}}
        @if ($reportData['report_type'] === 'wellbeing')

            <div class="mt-7 pt-6 border-t border-[#EEF1EC]">

                <div class="flex items-center gap-3 mb-5">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#E8EFE7] text-[#587A60]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 3a7 7 0 0 0-4 12v3h8v-3a7 7 0 0 0-4-12Z" />
                            <path d="M9 21h6" />
                            <path d="M10 18v3" />
                            <path d="M14 18v3" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Wawasan Organisasi
                        </h2>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            Key observations based on aggregated wellbeing data.
                        </p>
                    </div>
                </div>

                <div class="space-y-3">

                    @if (($reportData['average_mood'] ?? 0) >= 4)
                        <div class="flex gap-3 rounded-xl border border-[#E2EBDD] bg-[#F5F8F2] p-4">
                            <div
                                class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#E4EDDF] text-[#587A60]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                    <path d="M9 9h.01" />
                                    <path d="M15 9h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    Suasana Hati Positif
                                </p>
                                <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                    Average employee mood is positive during the selected reporting period.
                                </p>
                            </div>
                        </div>
                    @elseif (($reportData['average_mood'] ?? 0) > 0)
                        <div class="flex gap-3 rounded-xl border border-[#E8EEE5] bg-[#F8FAF7] p-4">
                            <div
                                class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 15h8" />
                                    <path d="M9 9h.01" />
                                    <path d="M15 9h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    Peluang Peningkatan Suasana Hati
                                </p>
                                <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                    Rata-rata suasana hati indicates an opportunity to strengthen employee wellbeing support.
                                </p>
                            </div>
                        </div>
                    @endif


                    @if (($reportData['average_stress'] ?? 0) >= 4)
                        <div class="flex gap-3 rounded-xl border border-[#EDE5DF] bg-[#FAF8F6] p-4">
                            <div
                                class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#F1E8E1] text-[#98765D]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M10.3 3.3 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.3a2 2 0 0 0-3.4 0Z" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    Perhatian terhadap Stres
                                </p>
                                <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                    Average stress is elevated. Consider reviewing workplace support and stress management
                                    initiatives.
                                </p>
                            </div>
                        </div>
                    @endif


                    @if (($reportData['average_energy'] ?? 0) <= 2.5 && ($reportData['average_energy'] ?? 0) > 0)
                        <div class="flex gap-3 rounded-xl border border-[#EDE5DF] bg-[#FAF8F6] p-4">
                            <div
                                class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#F1E8E1] text-[#98765D]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-[#526257]">
                                    Indikator Energi Rendah
                                </p>
                                <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                    Average energy is low. Consider promoting recovery, rest, and healthy work routines.
                                </p>
                            </div>
                        </div>
                    @endif


                    @if (($reportData['total_assessments'] ?? 0) == 0)
                        <div class="flex gap-3 rounded-xl border border-[#E8EEE5] bg-[#F8FAF7] p-4">
                            <div
                                class="flex items-center justify-center w-8 h-8 shrink-0 rounded-lg bg-[#E7EFE4] text-[#587A60]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v4" />
                                    <path d="M12 16h.01" />
                                </svg>
                            </div>

                            <div>
                                <p class="text-[11px] text-[#7D897E] leading-relaxed">
                                    No assessment data is available for insight generation in this period.
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        @endif


        {{-- ACTION BUTTONS --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-7 pt-6 border-t border-[#E9EDE8]">

            <p class="text-[11px] text-[#929B93] leading-relaxed">
                Laporan Anda siap. Unduh salinan PDF untuk dokumentasi.
            </p>

            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('wellbeing.hr.reports') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E2E8E0] bg-white px-4 py-3 text-xs font-semibold text-[#526257] transition duration-200 hover:bg-[#F7F9F6] hover:border-[#CCD8C9]">

                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                        <path d="M9 12h12" />
                    </svg>

                    Kembali ke Laporan
                </a>

                <a href="{{ route('wellbeing.hr.reports.pdf', $report->id) }}"
                    class="inline-flex items-center bg-emerald-800 justify-center gap-2 rounded-xl px-5 py-3 text-xs font-semibold text-white transition duration-200 hover:opacity-90 active:scale-[0.98]"
                    style=" box-shadow: 0 3px 10px rgba(53, 77, 64, 0.12);">

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>

                    Unduh PDF

                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M7 17 17 7" />
                        <path d="M7 7h10v10" />
                    </svg>
                </a>

            </div>
        </div>

    </section>

@endsection
