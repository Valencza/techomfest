<?php

namespace App\Services\Recommendation;

use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\Recommendation;
use App\Models\Wellbeing\CheckinRecommendation;
use App\Models\Wellbeing\RecommendationFeedback;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecommendationEngine
{
    public function __construct(
        private WellbeingScoringService $scoringService,
        private RecommendationRankingService $rankingService,
        private RecommendationDiversityService $diversityService,
        private GeminiRecommendationService $geminiService
    ) {
    }

    /**
     * Menghasilkan dan menyimpan rekomendasi untuk satu check-in.
     */
    public function generate(WellbeingCheckin $checkin): Collection
    {
        // Jangan membuat rekomendasi kedua kali untuk check-in yang sama.
        $existing = CheckinRecommendation::with([
            'recommendation.category',
            'feedback',
        ])
            ->where('checkin_id', $checkin->id)
            ->orderBy('rank')
            ->get();

        if ($existing->isNotEmpty()) {
            return $existing;
        }

        $assessment = $checkin->selfAssessment;

        if (!$assessment) {
            return collect();
        }

        $ratings = [
            'mood_rating' => (int) $assessment->mood_rating,
            'stress_rating' => (int) $assessment->stress_rating,
            'energy_rating' => (int) $assessment->energy_rating,
            'sleep_quality' => (int) $assessment->sleep_quality,
        ];

        $candidates = Recommendation::with('category')
            ->where('is_active', true)
            ->get();

        if ($candidates->isEmpty()) {
            return collect();
        }

        // 1. Hitung kecocokan dengan hasil assessment.
        $scored = $this->scoringService->score(
            $candidates,
            $ratings
        );

        // 2. Ambil feedback pengguna dari check-in sebelumnya.
        $previousFeedback = $this->getPreviousFeedback($checkin);

        // 3. Urutkan berdasarkan kecocokan dan feedback.
        $ranked = $this->rankingService->rank(
            $scored,
            $previousFeedback
        );

        // 4. Pilih maksimal empat rekomendasi yang beragam.
        $selected = $this->diversityService->select(
            $ranked,
            4
        );

        if ($selected->isEmpty()) {
            return collect();
        }

        // 5. Minta Gemini mempersonalisasi penjelasan.
        $recommendationData = $selected->map(function ($item) {
            return [
                'id' => (int) $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'duration_minutes' => $item->duration_minutes,
            ];
        })->values()->all();

        $explanations = $this->geminiService->personalize(
            $ratings,
            $recommendationData
        );

        // 6. Simpan hasil rekomendasi.
        foreach ($selected->values() as $index => $recommendation) {
            CheckinRecommendation::create([
                'checkin_id' => $checkin->id,
                'recommendation_id' => $recommendation->id,
                'explanation' => $explanations[$recommendation->id]
                    ?? 'Aktivitas ini dipilih berdasarkan hasil wellbeing assessment Anda.',
                'rank' => $index + 1,
                'generated_at' => now(),
            ]);
        }

        return CheckinRecommendation::with([
            'recommendation.category',
            'feedback',
        ])
            ->where('checkin_id', $checkin->id)
            ->orderBy('rank')
            ->get();
    }

    /**
     * Mengambil feedback terbaru pengguna untuk setiap rekomendasi
     * dari sesi check-in sebelumnya dalam organisasi yang sama.
     */
    private function getPreviousFeedback(
        WellbeingCheckin $checkin
    ): Collection {
        $feedback = RecommendationFeedback::query()
            ->join(
                'checkin_recommendations as cr',
                'cr.id',
                '=',
                'recommendation_feedback.checkin_recommendation_id'
            )
            ->join(
                'wellbeing_checkins as wc',
                'wc.id',
                '=',
                'cr.checkin_id'
            )
            ->where('wc.user_id', $checkin->user_id)
            ->where('wc.organization_id', $checkin->organization_id)
            ->where('wc.id', '!=', $checkin->id)
            ->orderByDesc('recommendation_feedback.created_at')
            ->select([
                'cr.recommendation_id as recommendation_id',
                'recommendation_feedback.rating',
                'recommendation_feedback.created_at',
            ])
            ->get();

        // Ambil feedback terbaru untuk setiap recommendation_id.
        return $feedback
            ->unique('recommendation_id')
            ->values();
    }
}
