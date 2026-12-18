<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Collection;

class WellbeingScoringService
{
    /**
     * Menghitung skor kecocokan setiap rekomendasi
     * berdasarkan hasil self-assessment.
     */
    public function score(
        Collection $recommendations,
        array $ratings
    ): Collection {
        return $recommendations->map(function ($recommendation) use ($ratings) {
            $conditions = $recommendation->target_conditions ?? [];

            // Rekomendasi umum mendapat skor dasar lebih rendah.
            if (empty($conditions)) {
                $recommendation->match_score = 10;

                return $recommendation;
            }

            $score = 0;
            $matchedConditions = 0;
            $totalConditions = count($conditions);

            foreach ($conditions as $field => $range) {
                if (!array_key_exists($field, $ratings)) {
                    continue;
                }

                if (
                    !is_array($range) ||
                    !isset($range['min'], $range['max'])
                ) {
                    continue;
                }

                $value = (int) $ratings[$field];
                $min = (int) $range['min'];
                $max = (int) $range['max'];

                if ($value >= $min && $value <= $max) {
                    $matchedConditions++;

                    // Setiap kondisi yang cocok menyumbang skor.
                    $score += 100;
                }
            }

            // Kondisi harus valid dan minimal satu kondisi cocok.
            if ($totalConditions === 0) {
                $recommendation->match_score = 0;

                return $recommendation;
            }

            // Menghitung persentase kecocokan kondisi.
            $matchPercentage = (
                $matchedConditions / $totalConditions
            ) * 100;

            $recommendation->match_score = $matchedConditions > 0
                ? round($matchPercentage, 2)
                : 0;

            return $recommendation;
        });
    }
}
