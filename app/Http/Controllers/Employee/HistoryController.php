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

        $query = WellbeingCheckin::with([
            'selfAssessment',
            'recommendations.recommendation'
        ])
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->orderBy('started_at', 'desc');

        // Total seluruh check-in
        $totalCheckins = (clone $query)->count();

        // Total seluruh rekomendasi dari semua check-in
        $totalRecommendations = (clone $query)
            ->with('recommendations')
            ->get()
            ->sum(function ($checkin) {
                return $checkin->recommendations->count();
            });

        // Check-in terbaru untuk summary
        $latestCheckin = (clone $query)->first();

        // Pagination riwayat: 8 data per halaman
        $checkins = $query->paginate(8);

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
