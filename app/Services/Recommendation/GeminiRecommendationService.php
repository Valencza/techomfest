<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiRecommendationService
{
    /**
     * Membuat penjelasan personal untuk rekomendasi.
     *
     * @param array $ratings Hasil self-assessment.
     * @param array $recommendations Rekomendasi yang sudah dipilih Laravel.
     * @return array
     */
    public function personalize(
        array $ratings,
        array $recommendations
    ): array {
        // Siapkan fallback terlebih dahulu.
        $fallback = $this->fallbackExplanations($recommendations);

        if (empty($recommendations)) {
            return [];
        }

        $type = env('TYPE_SERVER_CLOUD', 'external');

        // Jika konfigurasi bukan external, gunakan fallback.
        // Integrasi lokal akan ditambahkan jika endpoint lokal sudah dikonfirmasi.
        if ($type !== 'external') {
            return $fallback;
        }

        $baseUrl = rtrim((string) env('SERVER_AI_URL'), '/');
        $apiKey = (string) env('TOKEN_SERVER_AI_KEY');

        if ($baseUrl === '' || $apiKey === '') {
            return $fallback;
        }

        try {
            $prompt = $this->buildPrompt($ratings, $recommendations);

            $models = [
                'gemini-3.5-flash-lite',
                'gemini-3.8-flash',
            ];

            foreach ($models as $model) {
                $response = Http::timeout(20)
                    ->post(
                        "{$baseUrl}/{$model}:generateContent?key={$apiKey}",
                        [
                            'contents' => [
                                [
                                    'parts' => [
                                        ['text' => $prompt],
                                    ],
                                ],
                            ],
                            'generationConfig' => [
                                'temperature' => 0.4,
                                'responseMimeType' => 'application/json',
                            ],
                        ]
                    );

                // Coba model berikutnya hanya jika quota habis.
                if (in_array($response->status(), [404, 429, 503], true)) {
                    Log::warning(
                        'Gemini model unavailable or temporarily busy.',
                        [
                            'model' => $model,
                            'status' => $response->status(),
                        ]
                    );

                    continue;
                }

                if (!$response->successful()) {
                    Log::warning(
                        'Recommendation AI request failed.',
                        [
                            'model' => $model,
                            'status' => $response->status(),
                            'provider_message' => $response->json('error.message'),
                        ]
                    );

                    return $fallback;
                }

                $raw = $response->json(
                    'candidates.0.content.parts.0.text'
                );

                if (!is_string($raw) || trim($raw) === '') {
                    return $fallback;
                }

                $decoded = json_decode($raw, true);

                $validated = $this->validateExplanations(
                    $decoded,
                    $recommendations
                );

                return $validated ?? $fallback;
            }

            Log::warning(
                'Recommendation AI quota exhausted.'
            );

            return $fallback;

        } catch (Throwable $exception) {
            Log::warning(
                'Recommendation AI unavailable.',
                [
                    'exception' => get_class($exception),
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]
            );

            return $fallback;
        }
    }

    /**
     * Membuat prompt dengan data yang diperlukan saja.
     */
    private function buildPrompt(
        array $ratings,
        array $recommendations
    ): string {
        $data = [
            'assessment' => $ratings,
            'recommendations' => array_map(
                function ($item) {
                    return [
                        'id' => $item['id'],
                        'title' => $item['title'],
                        'description' => $item['description'],
                        'duration_minutes' => $item['duration_minutes'],
                    ];
                },
                $recommendations
            ),
        ];

        return <<<PROMPT
Anda adalah asisten wellbeing yang memberikan penjelasan
singkat dan empatik terhadap aktivitas wellbeing.

Tugas:
1. Buat alasan personal mengapa setiap aktivitas dipilih.
2. Hubungkan alasan dengan hasil assessment secara wajar.
3. Gunakan Bahasa Indonesia yang sederhana dan suportif.
4. Maksimal 2 kalimat untuk setiap alasan.
5. Jangan membuat diagnosis medis atau psikologis.
6. Jangan menyimpulkan kondisi mental seseorang secara pasti.
7. Jangan mengubah judul, aktivitas, atau instruksi.
8. Gunakan hanya ID rekomendasi yang diberikan.

Kembalikan JSON valid dengan format:
{
  "explanations": [
    {
      "id": 1,
      "explanation": "Alasan personal..."
    }
  ]
}

Data:
PROMPT . json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );
    }

    /**
     * Memvalidasi respons Gemini agar hanya menerima
     * penjelasan untuk rekomendasi yang diberikan.
     */
    private function validateExplanations(
        $decoded,
        array $recommendations
    ): ?array {
        if (
            !is_array($decoded) ||
            !isset($decoded['explanations']) ||
            !is_array($decoded['explanations'])
        ) {
            return null;
        }

        $allowedIds = array_map(
            fn ($item) => (int) $item['id'],
            $recommendations
        );

        $result = [];

        foreach ($decoded['explanations'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['id'], $item['explanation'])
            ) {
                continue;
            }

            $id = (int) $item['id'];
            $explanation = trim((string) $item['explanation']);

            if (
                !in_array($id, $allowedIds, true) ||
                $explanation === '' ||
                mb_strlen($explanation) > 500
            ) {
                continue;
            }

            $result[$id] = $explanation;
        }

        // Seluruh rekomendasi harus memiliki penjelasan.
        if (count($result) !== count($allowedIds)) {
            return null;
        }

        return $result;
    }

    /**
     * Penjelasan fallback ketika AI tidak tersedia.
     */
    private function fallbackExplanations(
        array $recommendations
    ): array {
        $result = [];

        foreach ($recommendations as $item) {
            $result[(int) $item['id']] =
                'Aktivitas ini dipilih berdasarkan hasil wellbeing assessment Anda. '
                . 'Cobalah sesuai kenyamanan dan kebutuhan Anda.';
        }

        return $result;
    }
}
