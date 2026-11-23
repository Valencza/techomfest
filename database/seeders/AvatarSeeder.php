<?php

namespace Database\Seeders;

use App\Models\Avatar;
use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AvatarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        $avatars = [
            ['id_level' => 1, 'avatar_picture' => 'assets/img/avatars/avatar-1.png'],
            ['id_level' => 1, 'avatar_picture' => 'assets/img/avatars/avatar-2.png'],
            ['id_level' => 1, 'avatar_picture' => 'assets/img/avatars/avatar-3.png'],
            ['id_level' => 1, 'avatar_picture' => 'assets/img/avatars/avatar-4.png'],
            ['id_level' => 1, 'avatar_picture' => 'assets/img/avatars/avatar-5.png'],
            ['id_level' => 2, 'avatar_picture' => 'assets/img/avatars/avatar-point-5.png'],
            ['id_level' => 2, 'avatar_picture' => 'assets/img/avatars/avatar-point-5-1.png'],
            ['id_level' => 2, 'avatar_picture' => 'assets/img/avatars/avatar-point-5-2.png'],
            ['id_level' => 2, 'avatar_picture' => 'assets/img/avatars/avatar-point-10.png'],
            ['id_level' => 2, 'avatar_picture' => 'assets/img/avatars/avatar-point-10-1.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-13.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-13-1.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-17.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-17-1.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-23.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-23-1.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-23-2.png'],
            ['id_level' => 3, 'avatar_picture' => 'assets/img/avatars/avatar-point-32.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-46.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-53.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-53-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-66.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-66-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-74.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-74-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-82.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-82-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-96.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-96-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-107.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-107-1.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-120.png'],
            ['id_level' => 4, 'avatar_picture' => 'assets/img/avatars/avatar-point-120-1.png'],
        ];

        $usedPictures = [];

        foreach ($avatars as $avatar) {
            $level = $avatar['id_level'];
            $avatarPath = public_path($avatar['avatar_picture']);

            $filename = basename($level);
            if (in_array($filename, $usedPictures)) {
                $filename = pathinfo($filename, PATHINFO_FILENAME);
                $i = 1;

                while (in_array($filename . '-' . $i, $usedPictures)) {
                    $i++;
                }
                $filename .= '-' . $i;
            }

            $usedPictures[] = $filename;


            if (File::exists($avatarPath)) {
                $newFilePath = public_path('assets/img/avatars/avatar-' . $filename . '.png');
                rename($avatarPath, $newFilePath); // Rename file
            }

            Avatar::create([
                'id_level' => $level,
                'avatar_picture' => 'avatars/avatar-' . $filename . '.png',
            ]);
        }

        Schema::enableForeignKeyConstraints();
    }
}
