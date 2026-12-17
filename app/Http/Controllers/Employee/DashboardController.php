<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $userId = Auth::id();
        $organizationId = $membership->organization_id;

        // Ambil seluruh check-in milik pengguna
        $checkins = WellbeingCheckin::with([
            'selfAssessment',
            'recommendations.recommendation'
        ])
            ->withCount('recommendations')
            ->where('user_id', $userId)
            ->where('organization_id', $organizationId)
            ->orderByDesc('started_at')
            ->get();

        // Total check-in yang sudah selesai
        $totalCheckins = $checkins
            ->where('status', 'completed')
            ->count();

        // Total rekomendasi yang diterima
        $totalRecommendations = $checkins
            ->sum('recommendations_count');

        // Aktivitas check-in terbaru
        $latestCheckin = $checkins->first();

        // Rekomendasi terbaru
        $latestRecommendation = $checkins
            ->flatMap(function ($checkin) {
                return $checkin->recommendations;
            })
            ->sortByDesc('generated_at')
            ->first();

        // Tiga check-in terakhir
        $recentCheckins = $checkins->take(3);

        return view('wellbeing.employee.dashboard', compact(
            'totalCheckins',
            'totalRecommendations',
            'latestCheckin',
            'latestRecommendation',
            'recentCheckins'
        ));
    }
}
