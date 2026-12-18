<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Collection;

class RecommendationDiversityService
{
    /**
     * Memilih rekomendasi dengan kategori yang bervariasi.
     */
    public function select(
        Collection $rankedRecommendations,
        int $limit = 4
    ): Collection {
        $selected = collect();
        $usedCategories = [];

        // Tahap pertama: prioritaskan satu rekomendasi per kategori.
        foreach ($rankedRecommendations as $recommendation) {
            if ($selected->count() >= $limit) {
                break;
            }

            $categoryId = $recommendation->category_id;

            if ($categoryId === null) {
                continue;
            }

            if (in_array($categoryId, $usedCategories, true)) {
                continue;
            }

            $selected->push($recommendation);
            $usedCategories[] = $categoryId;
        }

        // Tahap kedua: isi slot tersisa jika jumlah kategori terbatas.
        foreach ($rankedRecommendations as $recommendation) {
            if ($selected->count() >= $limit) {
                break;
            }

            if ($selected->contains('id', $recommendation->id)) {
                continue;
            }

            $selected->push($recommendation);
        }

        return $selected->values();
    }
}
