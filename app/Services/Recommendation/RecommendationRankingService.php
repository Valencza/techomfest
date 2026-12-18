<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Collection;

class RecommendationRankingService
{
    /**
     * Mengurutkan rekomendasi berdasarkan skor kecocokan
     * dan feedback pengguna sebelumnya.
     */
    public function rank(
        Collection $recommendations,
        Collection $previousFeedback
    ): Collection {
        return $recommendations
            ->map(function ($recommendation) use ($previousFeedback) {
                $score = (float) ($recommendation->match_score ?? 0);

                // Cari feedback sebelumnya untuk aktivitas ini.
                $feedback = $previousFeedback->firstWhere(
                    'recommendation_id',
                    $recommendation->id
                );

                if ($feedback) {
                    switch ($feedback->rating) {
                        case 'helpful':
                            $score += 15;
                            break;

                        case 'partial':
                            $score += 5;
                            break;

                        case 'not_helpful':
                            $score -= 20;
                            break;

                        case 'not_tried':
                            // Tidak diberi penalti.
                            break;
                    }
                } else {
                    // Aktivitas yang belum pernah mendapat feedback
                    // mendapat sedikit prioritas eksplorasi.
                    $score += 5;
                }

                $recommendation->ranking_score = $score;

                return $recommendation;
            })
            ->sortByDesc('ranking_score')
            ->values();
    }
}
