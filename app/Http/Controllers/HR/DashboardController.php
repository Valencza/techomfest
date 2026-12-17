<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\OrganizationMember;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\SelfAssessment;
use App\Models\Wellbeing\WellbeingProgram;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership, 403);

        $organizationId = $membership->organization_id;

        // Total karyawan aktif
        $totalEmployees = OrganizationMember::where('organization_id', $organizationId)
            ->where('role', 'employee')
            ->where('status', 'active')
            ->count();

        // Total check-in yang selesai
        $totalCheckins = WellbeingCheckin::where('organization_id', $organizationId)
            ->where('status', 'completed')
            ->count();

        // Karyawan unik yang pernah check-in
        $participatingEmployees = WellbeingCheckin::where('organization_id', $organizationId)
            ->where('status', 'completed')
            ->distinct('user_id')
            ->count('user_id');

        $participationRate = $totalEmployees > 0
            ? round(($participatingEmployees / $totalEmployees) * 100)
            : 0;

        // Total program wellbeing
        $totalPrograms = WellbeingProgram::where('organization_id', $organizationId)
            ->count();

        // Statistik agregat assessment
        $assessmentStats = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->selectRaw('
                AVG(self_assessments.mood_rating) as average_mood,
                AVG(self_assessments.stress_rating) as average_stress,
                AVG(self_assessments.energy_rating) as average_energy,
                AVG(self_assessments.sleep_quality) as average_sleep,
                COUNT(self_assessments.id) as total_assessments
            ')
            ->first();

        $averageMood = round($assessmentStats->average_mood ?? 0, 1);
        $averageStress = round($assessmentStats->average_stress ?? 0, 1);
        $averageEnergy = round($assessmentStats->average_energy ?? 0, 1);
        $averageSleep = round($assessmentStats->average_sleep ?? 0, 1);
        $totalAssessments = (int) ($assessmentStats->total_assessments ?? 0);

        // Distribusi mood 1-5
        $moodCounts = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->select('self_assessments.mood_rating', DB::raw('COUNT(*) as total'))
            ->groupBy('self_assessments.mood_rating')
            ->pluck('total', 'mood_rating');

        $moodDistribution = [
            'Very good' => (int) ($moodCounts[5] ?? 0),
            'Good'      => (int) ($moodCounts[4] ?? 0),
            'Okay'      => (int) ($moodCounts[3] ?? 0),
            'Not good'  => (int) ($moodCounts[2] ?? 0),
            'Bad'       => (int) ($moodCounts[1] ?? 0),
        ];

        $moodPercentages = [];
        foreach ($moodDistribution as $mood => $count) {
            $moodPercentages[$mood] = $totalAssessments > 0
                ? round(($count / $totalAssessments) * 100)
                : 0;
        }

        // Tren rata-rata assessment 6 bulan terakhir
        $monthlyTrends = SelfAssessment::join(
            'wellbeing_checkins',
            'self_assessments.checkin_id',
            '=',
            'wellbeing_checkins.id'
        )
            ->where('wellbeing_checkins.organization_id', $organizationId)
            ->where('wellbeing_checkins.status', 'completed')
            ->where(
                'wellbeing_checkins.started_at',
                '>=',
                now()->subMonths(5)->startOfMonth()
            )
            ->selectRaw("
                DATE_TRUNC('month', wellbeing_checkins.started_at) as month,
                AVG(self_assessments.mood_rating) as mood,
                AVG(self_assessments.stress_rating) as stress,
                AVG(self_assessments.energy_rating) as energy,
                AVG(self_assessments.sleep_quality) as sleep,
                COUNT(self_assessments.id) as total
            ")
            ->groupByRaw("DATE_TRUNC('month', wellbeing_checkins.started_at)")
            ->orderByRaw("DATE_TRUNC('month', wellbeing_checkins.started_at)")
            ->get();

        // Insight berbasis data agregat
        $organizationInsights = [];

        if ($totalAssessments > 0) {
            if ($averageStress >= 4) {
                $organizationInsights[] = [
                    'title' => 'Stress level needs attention',
                    'description' => 'Rata-rata tingkat stres organisasi cukup tinggi. Pertimbangkan program manajemen stres.',
                    'type' => 'warning',
                ];
            }

            if ($averageSleep <= 2.5) {
                $organizationInsights[] = [
                    'title' => 'Sleep quality could improve',
                    'description' => 'Rata-rata kualitas tidur relatif rendah. Edukasi sleep hygiene dapat menjadi program pendukung.',
                    'type' => 'warning',
                ];
            }

            if ($averageMood >= 4) {
                $organizationInsights[] = [
                    'title' => 'Positive mood trend',
                    'description' => 'Rata-rata mood organisasi menunjukkan kondisi yang positif.',
                    'type' => 'success',
                ];
            }

            if ($participationRate < 50) {
                $organizationInsights[] = [
                    'title' => 'Check-in participation is low',
                    'description' => 'Partisipasi check-in masih di bawah 50%. Pertimbangkan meningkatkan awareness dan akses program wellbeing.',
                    'type' => 'info',
                ];
            }
        }

        $programs = WellbeingProgram::where('organization_id', $organizationId)
            ->orderByDesc('start_date')
            ->get();

        return view('wellbeing.hr.dashboard', compact(
            'totalEmployees',
            'participationRate',
            'totalCheckins',
            'totalPrograms',
            'averageMood',
            'averageStress',
            'averageEnergy',
            'averageSleep',
            'totalAssessments',
            'moodDistribution',
            'moodPercentages',
            'monthlyTrends',
            'organizationInsights',
            'programs'
        ));
    }
}
