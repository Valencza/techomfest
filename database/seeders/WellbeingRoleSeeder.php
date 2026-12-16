<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Wellbeing\Organization;
use App\Models\Wellbeing\OrganizationMember;

class WellbeingRoleSeeder extends Seeder
{
    public function run()
    {
        // Membuat organisasi untuk data awal
        $organization = Organization::firstOrCreate(
            ['slug' => 'techomfest-demo'],
            [
                'name' => 'Techomfest Demo',
                'email' => 'demo@techomfest.test',
                'status' => 'active',
            ]
        );

        // Data akun untuk ketiga role
        $accounts = [
            [
                'name' => 'Employee Demo',
                'email' => 'employee@wellbeing.test',
                'role' => 'employee',
            ],
            [
                'name' => 'HR Demo',
                'email' => 'hr@wellbeing.test',
                'role' => 'hr',
            ],
            [
                'name' => 'Admin Demo',
                'email' => 'admin@wellbeing.test',
                'role' => 'admin',
            ],
        ];

        foreach ($accounts as $account) {

            // Membuat akun jika belum tersedia
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make(
                        env('WELLBEING_SEED_PASSWORD', 'password123')
                    ),
                    'email_verified_at' => now(),
                ]
            );

            // Menghubungkan akun dengan organisasi
            OrganizationMember::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'user_id' => $user->id,
                ],
                [
                    'department_id' => null,
                    'role' => $account['role'],
                    'status' => 'active',
                    'joined_at' => now(),
                ]
            );
        }
    }
}
