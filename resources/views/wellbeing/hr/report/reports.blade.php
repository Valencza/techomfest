@extends('wellbeing.layouts.hr')

@section('title', 'Wellbeing Reports')
@section('page-title', 'Reports')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="mb-8">
        <p class="text-[11px] font-semibold tracking-[0.14em] uppercase text-[#78947B] mb-2">
            Reporting Center
        </p>

        <h1 class="text-2xl sm:text-[28px] font-semibold tracking-tight text-[#263B32]">
            Wellbeing Reports
        </h1>

        <p class="text-sm text-[#89948B] mt-2">
            Review and prepare organizational wellbeing reports.
        </p>
    </section>

    {{-- REPORT OVERVIEW --}}
    <section class="bg-[#E8EFE7] rounded-2xl p-6 sm:p-8 mb-8 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 bg-white/70 rounded-full px-3 py-1.5 mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#78947B]"></span>
                <span class="text-[10px] font-semibold tracking-wide text-[#587A60] uppercase">
                    Organization reporting
                </span>
            </span>

            <h2 class="text-xl sm:text-2xl font-semibold text-[#263B32]">
                Clear reports for better workplace decisions.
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
                Report overview
            </h2>

            <p class="text-xs text-[#929B93] mt-1">
                Summary of available organizational reports.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Total reports
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF3EC] flex items-center justify-center text-[#587A60]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $totalReports }}
                </p>
                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Generated organization reports
                </p>
            </div>
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Available reports
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#EDF0F3] flex items-center justify-center text-[#72869A]">
                        <span class="text-lg">✓</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $availableReports }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Reports ready to access
                </p>
            </div>
            <div class="bg-white border border-[#E9EDE8] rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-[#7D897F]">
                        Last generated
                    </p>

                    <div class="w-9 h-9 rounded-xl bg-[#F1F0E9] flex items-center justify-center text-[#8B8967]">
                        <span class="text-lg">◷</span>
                    </div>
                </div>

                <p class="text-2xl font-semibold text-[#263B32] mt-5">
                    {{ $lastGenerated ? \Carbon\Carbon::parse($lastGenerated)->format('d M Y') : '—' }}
                </p>

                <p class="text-[11px] text-[#A0A9A1] mt-1">
                    Most recent report date
                </p>
            </div>
        </div>
    </section>
    {{-- REPORT GENERATOR --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-[#263B32]">
                Generate a report
            </h2>

            <p class="text-[11px] text-[#929B93] mt-1">
                Select the report type and reporting period.
            </p>
        </div>
        <form action="{{ route('wellbeing.hr.reports.generate') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-medium text-[#526257] mb-2">
                        Report type
                    </label>
                    <select name="report_type"
                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#526257] focus:outline-none focus:border-[#78947B]">
                        <option value="">Select report type</option>
                        <option value="wellbeing">Wellbeing Summary</option>
                        <option value="participation">Participation Report</option>
                        <option value="mood">Mood Distribution Report</option>
                        <option value="department">Department Comparison Report</option>
                        <option value="program">Wellbeing Program Report</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#526257] mb-2">
                        Reporting period
                    </label>
                    <select name="period"
                        class="w-full rounded-xl border border-[#E3EAE1] bg-[#FAFBF9] px-4 py-3 text-sm text-[#526257] focus:outline-none focus:border-[#78947B]">
                        <option value="">Select reporting period</option>
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 mt-6">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#263B32] px-5 py-3 text-xs font-semibold text-white hover:bg-[#354D40] transition-colors">
                    <span>＋</span>
                    Generate report
                </button>

                <p class="flex items-center text-[11px] text-[#A0A9A1]">
                    Generate an organizational report based on selected type and period.
                </p>
            </div>
        </form>
    </section>
    {{-- REPORT HISTORY --}}
    <section class="bg-white border border-[#E9EDE8] rounded-2xl p-6 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h2 class="text-sm font-semibold text-[#263B32]">
                    Report history
                </h2>

                <p class="text-[11px] text-[#929B93] mt-1">
                    Previously generated organizational reports.
                </p>
            </div>

            <span class="text-[10px] font-medium text-[#78947B] bg-[#EDF3EC] rounded-full px-3 py-1.5 w-fit">
                Recent reports
            </span>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left">
                <thead>
                    <tr class="border-b border-[#EDF0EC]">
                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Report name
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Report type
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Period
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Generated
                        </th>

                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93]">
                            Status
                        </th>
                        <th class="py-3 text-[10px] font-semibold uppercase tracking-wider text-[#929B93] text-right">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E9EDE8]">
                    @forelse ($reports as $report)
                        <tr class="hover:bg-[#F8FAF7] transition-colors">
                            <td class="py-4 text-xs font-medium text-[#526257]">
                                {{ ucfirst($report->report_type) }} Report
                            </td>

                            <td class="py-4 text-xs text-[#7D897F]">
                                {{ ucfirst($report->report_type) }}
                            </td>

                            <td class="py-4 text-xs text-[#7D897F]">
                                {{ ucfirst($report->period) }}
                            </td>

                            <td class="py-4 text-xs text-[#7D897F]">
                                {{ $report->generated_at ? $report->generated_at->format('d M Y') : '—' }}
                            </td>

                            <td class="py-4">
                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-[10px] font-semibold bg-[#E8F2E6] text-[#5E805B]">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <a href="{{ route('wellbeing.hr.reports.show', $report->id) }}"
                                    class="inline-flex items-center gap-2 rounded-lg border border-[#DCE5DA] bg-white px-3 py-2 text-[11px] font-semibold text-[#587A60] transition hover:bg-[#EDF3EC]">

                                    View Details

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div
                                    class="w-12 h-12 rounded-full bg-[#F3F6F2] flex items-center justify-center mx-auto mb-3">
                                    <span class="text-xl text-[#78947B]">▤</span>
                                </div>

                                <p class="text-xs font-semibold text-[#526257]">
                                    No reports available
                                </p>

                                <p class="text-[11px] text-[#9AA39B] mt-2">
                                    Generated reports will appear here.
                                </p>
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
                Privacy and data protection
            </p>

            <p class="text-[11px] text-[#89948B] mt-1 leading-relaxed">
                Reports must contain aggregated organizational information only.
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
            Supporting a healthier workplace, together.
        </p>
    </footer>
@endsection
