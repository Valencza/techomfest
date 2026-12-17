<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\CheckinRecommendation;
use App\Models\Wellbeing\RecommendationFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request, $recommendation)
    {
        $validated = $request->validate([
            'rating' => 'required|in:helpful,partial,not_helpful,not_tried',
            'comment' => 'nullable|string|max:1000',
        ]);

        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        // Pastikan rekomendasi benar-benar milik check-in pengguna.
        $checkinRecommendation = CheckinRecommendation::where('id', $recommendation)
            ->whereHas('checkin', function ($query) use ($membership) {
                $query->where('user_id', Auth::id())
                    ->where('organization_id', $membership->organization_id);
            })
            ->firstOrFail();

        // Satu feedback terbaru untuk setiap rekomendasi pada check-in.
        RecommendationFeedback::updateOrCreate(
            [
                'checkin_recommendation_id' => $checkinRecommendation->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with(
            'success',
            'Terima kasih! Feedback Anda berhasil disimpan.'
        );
    }
}
