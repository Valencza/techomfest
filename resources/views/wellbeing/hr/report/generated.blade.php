@extends('wellbeing.layouts.hr')

@section('title', 'Generated Wellbeing Report')
@section('page-title', 'Report Result')

@section('content')
    <section class="mb-8 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
                Reporting Center
            </p>

            <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
                {{ ucfirst($reportData['report_type']) }} Report
            </h1>

            <p class="text-sm text-[#89948B] mt-2">
                Organizational wellbeing report for the selected reporting period.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 bg-[#E8F2E6] rounded-full px-4 py-2 w-fit">
            <span class="w-2 h-2 rounded-full bg-[#78947B]"></span>
            <span class="text-[11px] font-semibold text-[#5E805B]">
                Generated Successfully
            </span>
        </div>
    </section>
    <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-6">
        <h2 class="text-sm font-semibold text-[#263B32] mb-5">
            Report Information
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <p class="text-[11px] text-[#929B93]">Report Type</p>
                <p class="text-sm font-medium text-[#526257] mt-1">
                    {{ ucfirst($reportData['report_type']) }}
                </p>
            </div>

            <div>
                <p class="text-[11px] text-[#929B93]">Reporting Period</p>
                <p class="text-sm font-medium text-[#526257] mt-1">
                    {{ ucfirst($reportData['period']) }}
                </p>
            </div>

            <div>
                <p class="text-[11px] text-[#929B93]">Start Date</p>
                <p class="text-sm font-medium text-[#526257] mt-1">
                    {{ $reportData['start_date'] }}
                </p>
            </div>

            <div>
                <p class="text-[11px] text-[#929B93]">End Date</p>
                <p class="text-sm font-medium text-[#526257] mt-1">
                    {{ $reportData['end_date'] }}
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6">
        <h2 class="text-sm font-semibold text-[#263B32] mb-5">
            Report Summary
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-[#F8FAF7] rounded-xl p-5">
                <p class="text-xs text-[#7D897F]">Completed Check-ins</p>
                <p class="text-2xl font-semibold text-[#263B32] mt-3">
                    {{ $reportData['total_checkins'] }}
                </p>
            </div>

            <div class="bg-[#F8FAF7] rounded-xl p-5">
                <p class="text-xs text-[#7D897F]">Self Assessments</p>
                <p class="text-2xl font-semibold text-[#263B32] mt-3">
                    {{ $reportData['total_assessments'] }}
                </p>
            </div>

            @if ($reportData['report_type'] === 'wellbeing')
                @foreach (['average_mood' => 'Average Mood', 'average_stress' => 'Average Stress', 'average_energy' => 'Average Energy', 'average_sleep' => 'Average Sleep'] as $key => $label)
                    <div class="bg-[#F8FAF7] rounded-xl p-5">
                        <p class="text-xs text-[#7D897F]">{{ $label }}</p>
                        <p class="text-2xl font-semibold text-[#263B32] mt-3">
                            {{ $reportData[$key] !== null ? number_format($reportData[$key], 1) . ' / 5' : '—' }}
                        </p>
                    </div>
                @endforeach
            @endif
        </div>
        @if ($reportData['report_type'] === 'wellbeing')
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mt-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">✦</span>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#263B32]">
                            Organizational Insights
                        </h2>

                        <p class="text-[11px] text-[#929B93] mt-1">
                            Key observations based on aggregated wellbeing data.
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    @if (($reportData['average_mood'] ?? 0) >= 4)
                        <div class="bg-[#F3F7F1] border border-[#E6EDE2] rounded-xl p-4">
                            <p class="text-xs font-semibold text-[#526257]">
                                Positive Mood
                            </p>
                            <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                Average employee mood is positive during the selected reporting period.
                            </p>
                        </div>
                    @elseif (($reportData['average_mood'] ?? 0) > 0)
                        <div class="bg-[#F8FAF7] border border-[#E9EDE8] rounded-xl p-4">
                            <p class="text-xs font-semibold text-[#526257]">
                                Mood Improvement Opportunity
                            </p>
                            <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                Average mood indicates an opportunity to strengthen employee wellbeing support.
                            </p>
                        </div>
                    @endif

                    @if (($reportData['average_stress'] ?? 0) >= 4)
                        <div class="bg-[#FAF8F6] border border-[#EDE5DF] rounded-xl p-4">
                            <p class="text-xs font-semibold text-[#526257]">
                                Stress Attention
                            </p>
                            <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                Average stress is elevated. Consider reviewing workplace support and stress management
                                initiatives.
                            </p>
                        </div>
                    @endif

                    @if (($reportData['average_energy'] ?? 0) <= 2.5 && ($reportData['average_energy'] ?? 0) > 0)
                        <div class="bg-[#FAF8F6] border border-[#EDE5DF] rounded-xl p-4">
                            <p class="text-xs font-semibold text-[#526257]">
                                Low Energy Indicator
                            </p>
                            <p class="text-[11px] text-[#7D897E] mt-1 leading-relaxed">
                                Average energy is low. Consider promoting recovery, rest, and healthy work routines.
                            </p>
                        </div>
                    @endif

                    @if (($reportData['total_assessments'] ?? 0) == 0)
                        <div class="bg-[#F8FAF7] rounded-xl p-4">
                            <p class="text-xs text-[#929B93]">
                                No assessment data is available for insight generation in this period.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-3 mt-6 pt-5 border-t border-[#E9EDE8]">

            <a href="{{ route('wellbeing.hr.reports.pdf', $report->id) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-[#78947B] px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#587A60]">

                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />

                </svg>

                Download PDF
            </a>

            <a href="{{ route('wellbeing.hr.reports') }}"
                class="inline-flex items-center rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#354D40]">

                Back to Reports
            </a>

        </div>
    </div>
@endsection
