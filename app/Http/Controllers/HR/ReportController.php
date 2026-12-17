<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\OrganizationMember;
use App\Models\Wellbeing\WellbeingCheckin;
use Illuminate\Support\Facades\Auth;
use App\Models\Wellbeing\SelfAssessment;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\WellbeingProgram;
use Illuminate\Http\Request;
use App\Models\Wellbeing\WellbeingReport;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        $organizationId = $membership->organization_id;

        $totalEmployees = OrganizationMember::where(
            'organization_id',
            $organizationId
        )
            ->where('role', 'employee')
            ->where('status', 'active')
            ->count();

        $totalCheckins = WellbeingCheckin::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'completed')
            ->count();

        $availableReports = 5;

        $reports = WellbeingReport::where('organization_id', $organizationId)
            ->orderByDesc('generated_at')
            ->get();

        $totalReports = $reports->count();

        $lastGenerated = $reports->first()
            ? $reports->first()->generated_at
            : null;

        return view('wellbeing.hr.report.reports', compact(
            'totalEmployees',
            'totalCheckins',
            'availableReports',
            'totalReports',
            'lastGenerated',
            'reports'
        ));
    }


    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:wellbeing,participation,mood,department,program',
            'period' => 'required|in:monthly,quarterly,yearly',
        ]);

        $membership = Auth::user()->activeWellbeingMembership();
        $organizationId = $membership->organization_id;

        $endDate = Carbon::now();
        $startDate = match ($request->period) {
            'monthly' => $endDate->copy()->subMonth(),
            'quarterly' => $endDate->copy()->subMonths(3),
            'yearly' => $endDate->copy()->subYear(),
        };

        $checkins = WellbeingCheckin::where('organization_id', $organizationId)
            ->where('status', 'completed')
            ->whereBetween('started_at', [$startDate, $endDate]);

        $totalCheckins = $checkins->count();

        $assessments = SelfAssessment::whereHas('checkin', function ($query) use (
            $organizationId,
            $startDate,
            $endDate
        ) {
            $query->where('organization_id', $organizationId)
                ->where('status', 'completed')
                ->whereBetween('started_at', [$startDate, $endDate]);
        });

        $totalAssessments = $assessments->count();

        $reportData = [
            'report_type' => $request->report_type,
            'period' => $request->period,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_checkins' => $totalCheckins,
            'total_assessments' => $totalAssessments,
        ];

        switch ($request->report_type) {
            case 'wellbeing':
                $reportData['average_mood'] = (clone $assessments)->avg('mood_rating');
                $reportData['average_stress'] = (clone $assessments)->avg('stress_rating');
                $reportData['average_energy'] = (clone $assessments)->avg('energy_rating');
                $reportData['average_sleep'] = (clone $assessments)->avg('sleep_quality');
                break;

            case 'participation':
                $reportData['participating_employees'] = (clone $checkins)
                    ->distinct('user_id')
                    ->count('user_id');
                break;

            case 'mood':
                $reportData['mood_distribution'] = (clone $assessments)
                    ->selectRaw('mood_rating, COUNT(*) as total')
                    ->groupBy('mood_rating')
                    ->orderBy('mood_rating')
                    ->get();
                break;

            case 'department':
                $reportData['departments'] = Department::where(
                    'organization_id',
                    $organizationId
                )->withCount('members')->get();
                break;

            case 'program':
                $reportData['programs'] = WellbeingProgram::where(
                    'organization_id',
                    $organizationId
                )->get();
                break;
        }

        $report = WellbeingReport::create([
            'organization_id' => $organizationId,
            'generated_by' => Auth::id(),
            'report_type' => $request->report_type,
            'period' => $request->period,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'report_data' => $reportData,
            'status' => 'completed',
            'generated_at' => now(),
        ]);

        return view('wellbeing.hr.report.generated', compact(
            'reportData',
            'report'
        ));
    }

    public function exportPdf($report)
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership && $membership->role === 'hr', 403);

        $report = WellbeingReport::where('organization_id', $membership->organization_id)
            ->findOrFail($report);

        $reportData = $report->report_data;

        $pdf = Pdf::loadView('wellbeing.hr.report.pdf', compact(
            'report',
            'reportData'
        ));

        return $pdf->download('wellbeing-report-' . $report->id . '.pdf');
    }

    public function show($id)
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership && $membership->role === 'hr', 403);

        $report = WellbeingReport::where('organization_id', $membership->organization_id)
            ->findOrFail($id);

        $reportData = $report->report_data;

        return view('wellbeing.hr.report.generated', compact(
            'report',
            'reportData'
        ));
    }
}
