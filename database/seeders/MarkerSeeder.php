<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Marker;

class MarkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $markers = [
            // Strong markers (high confidence Indonesian indicators)
            ['name' => 'yang', 'description' => 'strong'],
            ['name' => 'dalam', 'description' => 'strong'],
            ['name' => 'dengan', 'description' => 'strong'],
            ['name' => 'bahasa', 'description' => 'strong'],
            ['name' => 'tidak', 'description' => 'strong'],
            ['name' => 'bukan', 'description' => 'strong'],
            ['name' => 'saya', 'description' => 'strong'],
            ['name' => 'aku', 'description' => 'strong'],
            ['name' => 'kamu', 'description' => 'strong'],
            ['name' => 'anda', 'description' => 'strong'],
            ['name' => 'kami', 'description' => 'strong'],
            ['name' => 'kita', 'description' => 'strong'],
            ['name' => 'apakah', 'description' => 'strong'],
            ['name' => 'bagaimana', 'description' => 'strong'],
            ['name' => 'kenapa', 'description' => 'strong'],
            ['name' => 'mengapa', 'description' => 'strong'],
            ['name' => 'hubungannya', 'description' => 'strong'],
            ['name' => 'sulit', 'description' => 'strong'],
            ['name' => 'pahami', 'description' => 'strong'],
            ['name' => 'maksud', 'description' => 'strong'],
            ['name' => 'arti', 'description' => 'strong'],
            ['name' => 'gimana', 'description' => 'strong'],
            ['name' => 'bagian', 'description' => 'strong'],
            ['name' => 'bagain', 'description' => 'strong'],
            ['name' => 'mana', 'description' => 'strong'],
            ['name' => 'bingung', 'description' => 'strong'],
            ['name' => 'kesulitan', 'description' => 'strong'],
            ['name' => 'mengalami', 'description' => 'strong'],
            ['name' => 'jelaskan', 'description' => 'strong'],
            ['name' => 'jelasin', 'description' => 'strong'],
            ['name' => 'tolong', 'description' => 'strong'],

            // Weak markers (low confidence indicators)
            ['name' => 'dan', 'description' => 'weak'],
            ['name' => 'atau', 'description' => 'weak'],
            ['name' => 'untuk', 'description' => 'weak'],
            ['name' => 'dari', 'description' => 'weak'],
            ['name' => 'pada', 'description' => 'weak'],
            ['name' => 'ini', 'description' => 'weak'],
            ['name' => 'itu', 'description' => 'weak'],
            ['name' => 'adalah', 'description' => 'weak'],
            ['name' => 'apa', 'description' => 'weak'],
            ['name' => 'mau', 'description' => 'weak'],
            ['name' => 'kok', 'description' => 'weak'],
            ['name' => 'bisa', 'description' => 'weak'],
            ['name' => 'boleh', 'description' => 'weak'],
            ['name' => 'inggris', 'description' => 'weak'],
            ['name' => 'di', 'description' => 'weak'],
            ['name' => 'ke', 'description' => 'weak'],

            // Strict markers (common Indonesian words requiring 2+ matches for strict detection)
            ['name' => 'yang', 'description' => 'strict'],
            ['name' => 'adalah', 'description' => 'strict'],
            ['name' => 'dan', 'description' => 'strict'],
            ['name' => 'atau', 'description' => 'strict'],
            ['name' => 'untuk', 'description' => 'strict'],
            ['name' => 'dari', 'description' => 'strict'],
            ['name' => 'pada', 'description' => 'strict'],
            ['name' => 'dalam', 'description' => 'strict'],
            ['name' => 'dengan', 'description' => 'strict'],
            ['name' => 'apa', 'description' => 'strict'],
            ['name' => 'apakah', 'description' => 'strict'],
            ['name' => 'bagaimana', 'description' => 'strict'],
            ['name' => 'kenapa', 'description' => 'strict'],
            ['name' => 'mengapa', 'description' => 'strict'],
            ['name' => 'tidak', 'description' => 'strict'],
            ['name' => 'bukan', 'description' => 'strict'],
            ['name' => 'saya', 'description' => 'strict'],
            ['name' => 'aku', 'description' => 'strict'],
            ['name' => 'kamu', 'description' => 'strict'],
            ['name' => 'anda', 'description' => 'strict'],
            ['name' => 'kami', 'description' => 'strict'],
            ['name' => 'kita', 'description' => 'strict'],
            ['name' => 'maksud', 'description' => 'strict'],
            ['name' => 'arti', 'description' => 'strict'],
            ['name' => 'beda', 'description' => 'strict'],
            ['name' => 'perbedaan', 'description' => 'strict'],
            ['name' => 'hubungannya', 'description' => 'strict'],
            ['name' => 'sulit', 'description' => 'strict'],
            ['name' => 'kesulitan', 'description' => 'strict'],
            ['name' => 'mengalami', 'description' => 'strict'],
            ['name' => 'pahami', 'description' => 'strict'],
            ['name' => 'bagain', 'description' => 'strict'],
            ['name' => 'jelaskan', 'description' => 'strict'],
            ['name' => 'jelasin', 'description' => 'strict'],
            ['name' => 'tolong', 'description' => 'strict'],
            ['name' => 'berikan', 'description' => 'strict'],
            ['name' => 'kalimat', 'description' => 'strict'],
            ['name' => 'pilih', 'description' => 'strict'],
            ['name' => 'sebutkan', 'description' => 'strict'],
            ['name' => 'jelas', 'description' => 'strict'],
            ['name' => 'saja', 'description' => 'strict'],
        ];

        $normalizedMarkers = [];
        $seen = [];

        foreach ($markers as $marker) {
            if (isset($seen[$marker['name']])) {
                continue;
            }

            $seen[$marker['name']] = true;
            $normalizedMarkers[] = $marker;
        }

        $names = array_column($normalizedMarkers, 'name');
        Marker::whereNotIn('name', $names)->delete();

        foreach ($normalizedMarkers as $marker) {
            Marker::updateOrCreate(
                ['name' => $marker['name']],
                ['description' => $marker['description']]
            );
        }
    }
}
