<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wellbeing\Organization;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\OrganizationMember;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\SelfAssessment;
use App\Models\Wellbeing\FaceAnalysis;
use App\Models\Wellbeing\RecommendationCategory;
use App\Models\Wellbeing\Recommendation;
use App\Models\Wellbeing\CheckinRecommendation;
use App\Models\Wellbeing\RecommendationFeedback;
use App\Models\Wellbeing\WellbeingProgram;
use App\Models\Wellbeing\WellbeingProgramParticipant;
use App\Models\Wellbeing\WellbeingProgramEvaluation;
use App\Models\Wellbeing\WellbeingReport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WellbeingDemoSeeder extends Seeder
{
    /**
     * Membuat data demo Wellbeing secara idempotent.
     * Data face analysis yang dibuat di sini adalah data sintetis untuk demo,
     * bukan hasil inferensi kamera/model sungguhan.
     */
    public function run()
    {
        // Pastikan tiga akun dasar (employee, HR, admin) dan organisasi demo tersedia.
        $this->call(WellbeingRoleSeeder::class);

        $organization = Organization::firstOrCreate(
            ['slug' => 'techomfest-demo'],
            [
                'name' => 'Techomfest Demo',
                'email' => 'demo@techomfest.test',
                'status' => 'active',
            ]
        );

        // Departments
        $departments = [];
        foreach (['Engineering', 'Human Resources', 'Product & Design', 'Operations'] as $name) {
            $departments[$name] = Department::firstOrCreate(
                ['organization_id' => $organization->id, 'name' => $name]
            );
        }

        // Akun dasar dari WellbeingRoleSeeder + akun employee tambahan.
        $accounts = [
            ['name' => 'Employee Demo', 'email' => 'employee@wellbeing.test', 'role' => 'employee', 'department' => 'Engineering'],
            ['name' => 'HR Demo', 'email' => 'hr@wellbeing.test', 'role' => 'hr', 'department' => 'Human Resources'],
            ['name' => 'Admin Demo', 'email' => 'admin@wellbeing.test', 'role' => 'admin', 'department' => null],
            ['name' => 'Alya Putri', 'email' => 'alya@wellbeing.test', 'role' => 'employee', 'department' => 'Engineering'],
            ['name' => 'Bima Pratama', 'email' => 'bima@wellbeing.test', 'role' => 'employee', 'department' => 'Engineering'],
            ['name' => 'Citra Lestari', 'email' => 'citra@wellbeing.test', 'role' => 'employee', 'department' => 'Product & Design'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@wellbeing.test', 'role' => 'employee', 'department' => 'Product & Design'],
            ['name' => 'Eka Wulandari', 'email' => 'eka@wellbeing.test', 'role' => 'employee', 'department' => 'Operations'],
            ['name' => 'Farhan Akbar', 'email' => 'farhan@wellbeing.test', 'role' => 'employee', 'department' => 'Operations'],
            ['name' => 'Gita Maharani', 'email' => 'gita@wellbeing.test', 'role' => 'employee', 'department' => 'Engineering'],
            ['name' => 'Hadi Firmansyah', 'email' => 'hadi@wellbeing.test', 'role' => 'employee', 'department' => 'Operations'],
            ['name' => 'Intan Permata', 'email' => 'intan@wellbeing.test', 'role' => 'employee', 'department' => 'Product & Design'],
        ];

        $users = [];
        foreach ($accounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make(env('WELLBEING_SEED_PASSWORD', 'password123')),
                    'email_verified_at' => now(),
                ]
            );

            // Tidak mengubah password atau nama akun yang sudah ada.
            OrganizationMember::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'user_id' => $user->id,
                ],
                [
                    'department_id' => $account['department'] ? $departments[$account['department']]->id : null,
                    'role' => $account['role'],
                    'status' => 'active',
                    'joined_at' => now()->subDays(30),
                ]
            );

            $users[$account['email']] = $user;
        }

        // Katalog kategori dan rekomendasi yang aman untuk wellbeing umum.
        $catalog = [
            'stress-management' => [
                'name' => 'Stress Management',
                'description' => 'Aktivitas sederhana untuk membantu mengelola tekanan sehari-hari.',
                'recommendations' => [
                    ['Take a Mindful Break', 'Ambil jeda singkat dari pekerjaan dan perhatikan kondisi sekitar.', ['Jauhkan pandangan dari layar.', 'Rilekskan bahu dan rahang.', 'Tarik napas perlahan tanpa memaksakan ritme.'], 5, ['stress_rating' => ['min' => 3, 'max' => 5]], 'Lakukan di tempat yang aman dan hentikan jika terasa tidak nyaman.'],
                    ['Mindful Breathing', 'Latihan napas ringan sebagai jeda singkat.', ['Duduk dengan nyaman.', 'Bernapas secara alami dan perlahan.', 'Berhenti kapan pun jika merasa pusing.'], 5, ['stress_rating' => ['min' => 4, 'max' => 5]], 'Jangan menahan napas atau memaksakan pola napas tertentu.'],
                ],
            ],
            'energy-boost' => [
                'name' => 'Energy Boost',
                'description' => 'Aktivitas ringan untuk menyegarkan diri saat beraktivitas.',
                'recommendations' => [
                    ['Gentle Stretching', 'Peregangan ringan untuk membantu tubuh terasa lebih nyaman.', ['Regangkan tangan perlahan.', 'Putar bahu dengan lembut.', 'Berhenti jika muncul rasa sakit.'], 5, ['energy_rating' => ['min' => 1, 'max' => 2]], 'Hindari gerakan yang menyebabkan nyeri.'],
                    ['Short Walking Break', 'Berjalan santai sejenak jika situasi memungkinkan.', ['Berdiri dari tempat duduk.', 'Berjalan dengan kecepatan nyaman.', 'Kembali bekerja saat siap.'], 10, ['energy_rating' => ['min' => 1, 'max' => 2]], 'Pilih area yang aman dan hentikan jika merasa tidak sehat.'],
                ],
            ],
            'sleep-improvement' => [
                'name' => 'Sleep Improvement',
                'description' => 'Refleksi kebiasaan tidur dan rutinitas istirahat.',
                'recommendations' => [
                    ['Sleep Reflection', 'Refleksikan kebiasaan tidur dan satu perubahan kecil yang mungkin dicoba.', ['Ingat kembali waktu tidur biasanya.', 'Perhatikan hal yang mungkin mengganggu istirahat.', 'Pilih satu kebiasaan kecil untuk dicoba.'], 5, ['sleep_quality' => ['min' => 1, 'max' => 2]], 'Hindari menyalahkan diri sendiri; kebutuhan tidur tiap orang dapat berbeda.'],
                    ['Relaxing Bedtime Routine', 'Susun rutinitas tenang sebelum waktu tidur.', ['Kurangi penggunaan layar sebelum tidur jika memungkinkan.', 'Atur pencahayaan agar nyaman.', 'Luangkan waktu untuk aktivitas santai.'], 10, ['sleep_quality' => ['min' => 1, 'max' => 2]], 'Saran ini bukan pengganti konsultasi profesional terkait gangguan tidur.'],
                ],
            ],
            'mood-support' => [
                'name' => 'Mood Support',
                'description' => 'Aktivitas refleksi ringan untuk mendukung kesejahteraan emosional.',
                'recommendations' => [
                    ['Positive Reflection', 'Luangkan waktu untuk mengenali hal kecil yang berjalan baik.', ['Ingat satu hal yang Anda hargai hari ini.', 'Kenali usaha yang sudah dilakukan.', 'Tidak perlu memaksakan diri untuk selalu positif.'], 5, ['mood_rating' => ['min' => 1, 'max' => 2]], 'Lewati aktivitas ini jika terasa tidak sesuai dengan kebutuhan Anda.'],
                ],
            ],
            'general-wellbeing' => [
                'name' => 'General Wellbeing',
                'description' => 'Aktivitas sederhana untuk membangun kebiasaan wellbeing harian.',
                'recommendations' => [
                    ['Daily Wellbeing Reflection', 'Refleksi singkat untuk mengenali kebutuhan diri saat ini.', ['Berhenti sejenak dan perhatikan kondisi diri.', 'Identifikasi hal yang dibutuhkan saat ini.', 'Pilih satu tindakan kecil yang realistis.'], 5, [], 'Aktivitas ini opsional dan dapat dilewati kapan saja.'],
                ],
            ],
        ];

        $recommendations = [];
        foreach ($catalog as $slug => $data) {
            $category = RecommendationCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $data['name'], 'description' => $data['description']]
            );

            foreach ($data['recommendations'] as $item) {
                $recommendations[] = Recommendation::firstOrCreate(
                    ['category_id' => $category->id, 'title' => $item[0]],
                    [
                        'description' => $item[1],
                        'instructions' => $item[2],
                        'duration_minutes' => $item[3],
                        'target_conditions' => $item[4],
                        'safety_notes' => $item[5],
                        'is_active' => true,
                    ]
                );
            }
        }

        // Program demo.
        $programDefinitions = [
            ['Mindful Monday', 'Sesi singkat untuk membangun kebiasaan jeda sadar selama hari kerja.', -7, 21, 'active'],
            ['Healthy Movement Week', 'Rangkaian aktivitas gerak ringan yang dapat dilakukan sesuai kemampuan.', 3, 10, 'upcoming'],
            ['Work-Life Balance Sharing', 'Sesi berbagi praktik sederhana menjaga keseimbangan aktivitas dan istirahat.', -20, -5, 'completed'],
        ];

        $programs = [];
        foreach ($programDefinitions as $definition) {
            $programs[] = WellbeingProgram::firstOrCreate(
                ['organization_id' => $organization->id, 'title' => $definition[0]],
                [
                    'description' => $definition[1],
                    'start_date' => now()->addDays($definition[2])->toDateString(),
                    'end_date' => now()->addDays($definition[3])->toDateString(),
                    'status' => $definition[4],
                ]
            );
        }

        // Buat beberapa check-in historis untuk tiap employee.
        $employeeEmails = array_values(array_filter(array_keys($users), function ($email) use ($accounts) {
            foreach ($accounts as $account) {
                if ($account['email'] === $email) return $account['role'] === 'employee';
            }
            return false;
        }));

        $ratings = [
            [4, 2, 3, 3],
            [3, 3, 2, 4],
            [2, 4, 4, 4],
        ];

        foreach ($employeeEmails as $index => $email) {
            $user = $users[$email];

            for ($day = 1; $day <= 3; $day++) {
                $startedAt = now()->startOfDay()->subDays($day * 3 + ($index % 3))->addHours(9 + ($index % 4))->addMinutes(15);
                $checkin = WellbeingCheckin::firstOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'user_id' => $user->id,
                        'started_at' => $startedAt,
                    ],
                    [
                        'status' => 'completed',
                        'camera_enabled' => (($index + $day) % 2 === 0),
                        'completed_at' => (clone $startedAt)->addMinutes(5),
                    ]
                );

                $rating = $ratings[($index + $day - 1) % count($ratings)];
                SelfAssessment::firstOrCreate(
                    ['checkin_id' => $checkin->id],
                    [
                        'stress_rating' => $rating[0],
                        'energy_rating' => $rating[1],
                        'sleep_quality' => $rating[2],
                        'mood_rating' => $rating[3],
                        'notes' => null,
                    ]
                );

                // Data sintetis ditandai jelas agar tidak dianggap hasil kamera nyata.
                if ($checkin->camera_enabled) {
                    FaceAnalysis::firstOrCreate(
                        ['checkin_id' => $checkin->id],
                        [
                            'dominant_expression' => 'neutral',
                            'confidence' => 0.72,
                            'expression_scores' => [
                                'angry' => 0.03, 'disgust' => 0.01, 'fear' => 0.04,
                                'happy' => 0.08, 'neutral' => 0.72, 'sad' => 0.09, 'surprise' => 0.03,
                            ],
                            'sample_count' => 3,
                            'model_version' => 'demo-synthetic-not-real-inference',
                            'analyzed_at' => (clone $startedAt)->addMinutes(2),
                        ]
                    );
                }

                // Pilih dua rekomendasi berbeda untuk setiap check-in.
                $firstRecommendation = $recommendations[($index + $day) % count($recommendations)];
                $secondRecommendation = $recommendations[($index + $day + 2) % count($recommendations)];

                foreach ([$firstRecommendation, $secondRecommendation] as $rank => $recommendation) {
                    $pivot = CheckinRecommendation::firstOrCreate(
                        [
                            'checkin_id' => $checkin->id,
                            'recommendation_id' => $recommendation->id,
                        ],
                        [
                            'explanation' => 'Contoh data demo berdasarkan konteks self-assessment; bukan diagnosis.',
                            'rank' => $rank + 1,
                            'generated_at' => (clone $startedAt)->addMinutes(5),
                        ]
                    );

                    if ($day === 1 && $index % 2 === 0 && $rank === 0) {
                        RecommendationFeedback::firstOrCreate(
                            ['checkin_recommendation_id' => $pivot->id],
                            [
                                'rating' => 'helpful',
                                'comment' => 'Aktivitas ini mudah dicoba selama jeda kerja.',
                            ]
                        );
                    }
                }
            }
        }

        // Pendaftaran dan evaluasi program (employee only).
        foreach ($programs as $programIndex => $program) {
            foreach ($employeeEmails as $index => $email) {
                // Sebagian anggota ikut tiap program agar status bervariasi.
                if (($index + $programIndex) % 3 === 0 || $index < 3) {
                    $user = $users[$email];
                    $attended = (($index + $programIndex) % 2 === 0);
                    $participant = WellbeingProgramParticipant::firstOrCreate(
                        ['program_id' => $program->id, 'user_id' => $user->id],
                        [
                            'status' => $attended ? 'attended' : 'registered',
                            'registered_at' => now()->subDays(5),
                            'attended_at' => $attended ? now()->subDays(2) : null,
                        ]
                    );

                    if ($participant->status === 'attended') {
                        WellbeingProgramEvaluation::firstOrCreate(
                            ['program_id' => $program->id, 'user_id' => $user->id],
                            [
                                'rating' => 4 + ($index % 2),
                                'feedback' => 'Program mudah diikuti dan materinya relevan.',
                                'submitted_at' => now()->subDay(),
                            ]
                        );
                    }
                }
            }
        }

        // Laporan contoh dibuat hanya jika belum ada laporan demo.
        if (!WellbeingReport::where('organization_id', $organization->id)
            ->where('report_type', 'wellbeing')
            ->where('period', 'monthly')
            ->exists()) {
            WellbeingReport::create([
                'organization_id' => $organization->id,
                'generated_by' => $users['hr@wellbeing.test']->id,
                'report_type' => 'wellbeing',
                'period' => 'monthly',
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->toDateString(),
                'report_data' => [
                    'total_checkins' => count($employeeEmails) * 3,
                    'total_assessments' => count($employeeEmails) * 3,
                    'note' => 'Seeded demo aggregate. Do not interpret as clinical or diagnostic data.',
                ],
                'status' => 'completed',
                'generated_at' => now(),
            ]);
        }

        $this->command->info('Wellbeing demo data berhasil dibuat/diperiksa.');
        $this->command->info('Password akun baru: ' . env('WELLBEING_SEED_PASSWORD', 'password123'));
        $this->command->warn('Face analysis dengan model_version demo-synthetic-not-real-inference adalah data simulasi.');
    }
}
