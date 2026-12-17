<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\OrganizationMember;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\SelfAssessment;
use App\Models\Wellbeing\Department;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InsightController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        $organizationId = $membership->organization_id;

        $startDate = Carbon::now()->subDays(30);

        // Total karyawan aktif dalam organisasi
        $totalEmployees = OrganizationMember::where('organization_id', $organizationId)
            ->where('role', 'employee')
            ->where('status', 'active')
            ->count();

        // Check-in selesai selama 30 hari terakhir
        $checkins = WellbeingCheckin::where('organization_id', $organizationId)
            ->where('status', 'completed')
            ->where('started_at', '>=', $startDate);

        $totalCheckins = (clone $checkins)->count();

        // Karyawan unik yang berpartisipasi
        $participatingEmployees = (clone $checkins)
            ->distinct()
            ->count('user_id');

        $participationRate = $totalEmployees > 0
            ? round(($participatingEmployees / $totalEmployees) * 100, 1)
            : 0;

        // Statistik self-assessment agregat
        $assessmentStats = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->where('wellbeing_checkins.started_at', '>=', $startDate)
            ->selectRaw('
                AVG(mood_rating) as average_mood,
                AVG(stress_rating) as average_stress,
                AVG(energy_rating) as average_energy,
                AVG(sleep_quality) as average_sleep,
                COUNT(self_assessments.id) as total_assessments
            ')
            ->first();

        $averageMood = round($assessmentStats->average_mood ?? 0, 1);
        $averageStress = round($assessmentStats->average_stress ?? 0, 1);
        $averageEnergy = round($assessmentStats->average_energy ?? 0, 1);
        $averageSleep = round($assessmentStats->average_sleep ?? 0, 1);
        $totalAssessments = $assessmentStats->total_assessments ?? 0;

        // Wellbeing index: mood, energy, sleep, dan stress terbalik
        $wellbeingIndex = $totalAssessments > 0
            ? round((
                $averageMood +
                $averageEnergy +
                $averageSleep +
                (6 - $averageStress)
            ) / 4 * 20, 1)
            : 0;

        // Persentase mood positif (rating 4 dan 5)
        $positiveMoodCount = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->where('wellbeing_checkins.started_at', '>=', $startDate)
            ->where('mood_rating', '>=', 4)
            ->count();

        $positiveMoodRate = $totalAssessments > 0
            ? round(($positiveMoodCount / $totalAssessments) * 100, 1)
            : 0;

        // Jumlah departemen
        $activeDepartments = Department::where('organization_id', $organizationId)
            ->count();

        // Tren mood berdasarkan tanggal check-in
        $moodTrends = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->where('wellbeing_checkins.started_at', '>=', $startDate)
            ->selectRaw("
                DATE(wellbeing_checkins.started_at) as date,
                AVG(mood_rating) as mood,
                COUNT(self_assessments.id) as total
            ")
            ->groupBy(DB::raw('DATE(wellbeing_checkins.started_at)'))
            ->orderBy('date')
            ->get();

        // Perbandingan agregat antar-departemen
        $departmentComparison = Department::where('departments.organization_id', $organizationId)
            ->leftJoin(
                'organization_members',
                'departments.id',
                '=',
                'organization_members.department_id'
            )
            ->leftJoin('wellbeing_checkins', function ($join) use ($startDate, $organizationId) {
                $join->on('organization_members.user_id', '=', 'wellbeing_checkins.user_id')
                    ->where('wellbeing_checkins.organization_id', '=', $organizationId)
                    ->where('wellbeing_checkins.status', '=', 'completed')
                    ->where('wellbeing_checkins.started_at', '>=', $startDate);
            })
            ->leftJoin('self_assessments', 'wellbeing_checkins.id', '=', 'self_assessments.checkin_id')
            ->select(
                'departments.id',
                'departments.name'
            )
            ->selectRaw('
                COUNT(DISTINCT organization_members.user_id) as total_employees,
                COUNT(DISTINCT wellbeing_checkins.user_id) as participants,
                AVG(mood_rating) as mood,
                AVG(stress_rating) as stress,
                AVG(energy_rating) as energy,
                AVG(sleep_quality) as sleep
            ')
            ->where('organization_members.role', 'employee')
            ->where('organization_members.status', 'active')
            ->groupBy('departments.id', 'departments.name')
            ->get()
            ->map(function ($department) {
                $department->participation = $department->total_employees > 0
                    ? round(($department->participants / $department->total_employees) * 100, 1)
                    : 0;

                $department->wellbeing_index = $department->mood !== null
                    ? round((
                        $department->mood +
                        $department->energy +
                        $department->sleep +
                        (6 - $department->stress)
                    ) / 4 * 20, 1)
                    : null;

                return $department;
            });

        // Insight berbasis aturan dari data agregat
        $positiveInsights = [];
        $attentionInsights = [];

        if ($totalAssessments > 0) {
            if ($positiveMoodRate >= 60) {
                $positiveInsights[] = [
                    'title' => 'Positive mood patterns',
                    'description' => $positiveMoodRate . '% of aggregated mood responses were positive.'
                ];
            }

            if ($averageEnergy >= 4) {
                $positiveInsights[] = [
                    'title' => 'Good energy levels',
                    'description' => 'Average employee energy rating is ' . $averageEnergy . ' out of 5.'
                ];
            }

            if ($averageStress >= 4) {
                $attentionInsights[] = [
                    'title' => 'Elevated stress levels',
                    'description' => 'Average stress rating is ' . $averageStress . ' out of 5.'
                ];
            }

            if ($averageSleep <= 2.5) {
                $attentionInsights[] = [
                    'title' => 'Sleep quality needs attention',
                    'description' => 'Average sleep quality rating is ' . $averageSleep . ' out of 5.'
                ];
            }
        }

        if ($participationRate < 50 && $totalEmployees > 0) {
            $attentionInsights[] = [
                'title' => 'Low participation',
                'description' => 'Check-in participation is currently ' . $participationRate . '%.'
            ];
        }

        return view('wellbeing.hr.insight.insights', compact(
            'totalEmployees',
            'totalCheckins',
            'participatingEmployees',
            'participationRate',
            'averageMood',
            'averageStress',
            'averageEnergy',
            'averageSleep',
            'totalAssessments',
            'wellbeingIndex',
            'positiveMoodRate',
            'activeDepartments',
            'moodTrends',
            'departmentComparison',
            'positiveInsights',
            'attentionInsights'
        ));
    }
}
