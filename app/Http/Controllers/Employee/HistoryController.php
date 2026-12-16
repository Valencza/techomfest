<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    /**
     * Menampilkan riwayat check-in Employee.
     */
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        $checkins = WellbeingCheckin::with([
                'selfAssessment',
                'recommendations.recommendation'
            ])
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->orderBy('started_at', 'desc')
            ->get();

        $totalCheckins = $checkins->count();

        $totalRecommendations = $checkins->sum(function ($checkin) {
            return $checkin->recommendations->count();
        });

        $latestCheckin = $checkins->first();

        return view('wellbeing.employee.history.index', compact(
            'checkins',
            'totalCheckins',
            'totalRecommendations',
            'latestCheckin'
        ));
    }

    /**
     * Menampilkan detail satu sesi check-in.
     */
    public function show($id)
    {
        $membership = Auth::user()->activeWellbeingMembership();

        $checkin = WellbeingCheckin::with([
                'selfAssessment',
                'faceAnalysis',
                'recommendations.recommendation.category'
            ])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->firstOrFail();

        return view('wellbeing.employee.history.show', compact(
            'checkin'
        ));
    }
}
