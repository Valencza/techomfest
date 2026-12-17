<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\Recommendation;
use App\Models\Wellbeing\CheckinRecommendation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $checkinId = session('wellbeing_checkin_id');

        $query = WellbeingCheckin::with([
            'selfAssessment',
            'faceAnalysis',
            'recommendations.recommendation.category',
        ])
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id);

        if ($checkinId) {
            $checkin = (clone $query)
                ->where('id', $checkinId)
                ->first();
        }

        if (!isset($checkin) || !$checkin) {
            $checkin = (clone $query)
                ->where('status', 'completed')
                ->whereHas('selfAssessment')
                ->orderByDesc('completed_at')
                ->first();
        }

        if (!$checkin) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Silakan lakukan check-in terlebih dahulu.');
        }

        if (!$checkin->selfAssessment) {
            return redirect()
                ->route('wellbeing.employee.assessment')
                ->with('error', 'Selesaikan assessment terlebih dahulu.');
        }

        // Buat rekomendasi hanya jika belum pernah dibuat.
        if ($checkin->recommendations->isEmpty()) {
            DB::transaction(function () use ($checkin) {
                $assessment = $checkin->selfAssessment;

                $ratings = [
                    'mood_rating' => (int) $assessment->mood_rating,
                    'stress_rating' => (int) $assessment->stress_rating,
                    'energy_rating' => (int) $assessment->energy_rating,
                    'sleep_quality' => (int) $assessment->sleep_quality,
                ];

                $activeRecommendations = Recommendation::where(
                    'is_active',
                    true
                )->get();

                $matched = $activeRecommendations->filter(
                    function ($recommendation) use ($ratings) {
                        $conditions = $recommendation->target_conditions;

                        // Rekomendasi tanpa target khusus adalah rekomendasi umum.
                        if (empty($conditions)) {
                            return false;
                        }

                        // Semua kondisi yang ditentukan harus terpenuhi.
                        foreach ($conditions as $field => $range) {
                            if (!array_key_exists($field, $ratings)) {
                                return false;
                            }

                            $value = $ratings[$field];

                            if (
                                !is_array($range) ||
                                !isset($range['min'], $range['max']) ||
                                $value < $range['min'] ||
                                $value > $range['max']
                            ) {
                                return false;
                            }
                        }

                        return true;
                    }
                );

                // Isi sisa slot dengan rekomendasi umum jika diperlukan.
                $general = $activeRecommendations->filter(
                    function ($recommendation) {
                        return empty($recommendation->target_conditions);
                    }
                );

                $selected = $matched
                    ->take(4)
                    ->concat(
                        $general->take(max(0, 4 - $matched->take(4)->count()))
                    )
                    ->unique('id')
                    ->take(4)
                    ->values();

                // Jika tidak ada rekomendasi yang cocok maupun umum,
                // biarkan daftar kosong. Jangan memilih aktivitas secara acak.
                foreach ($selected as $index => $recommendation) {
                    CheckinRecommendation::create([
                        'checkin_id' => $checkin->id,
                        'recommendation_id' => $recommendation->id,
                        'explanation' => 'Dipilih berdasarkan hasil wellbeing assessment Anda.',
                        'rank' => $index + 1,
                        'generated_at' => now(),
                    ]);
                }

                // Check-in selesai setelah proses rekomendasi berhasil.
                $checkin->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            });
        }

        // Ambil hasil rekomendasi yang sudah tersimpan.
        $recommendations = CheckinRecommendation::with([
            'recommendation.category',
            'feedback',
        ])
            ->where('checkin_id', $checkin->id)
            ->orderBy('rank')
            ->get();

        return view(
            'wellbeing.employee.recommendation.index',
            compact('checkin', 'recommendations')
        );
    }
}
