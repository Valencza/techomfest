<?php

namespace App\Imports;

use App\Models\InitTest;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Carbon\Carbon;

class InitTestImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        $nama        = $row['nama'] ?? '-';
        $nomor_induk = $row['nomor_induk'] ?? null;
        $email       = $row['email'] ?? null;
        $nilai       = is_numeric($row['inittest'] ?? null) ? $row['inittest'] : 0;

        if (!$nomor_induk && !$email) {
            throw new \Exception("Baris \"{$nama}\" tidak punya nomor_induk/email.");
        }

        // Cari user
        $user = null;

        if ($nomor_induk) {
            $user = User::where('nomor_induk', $nomor_induk)->first();
        }

        if (!$user && $email) {
            $user = User::where('email', $email)->first();
        }

        if (!$user) {
            throw new \Exception("User \"{$nama}\" tidak ditemukan.");
        }

        // Simpan
        return new InitTest([
            'user_id'  => $user->id,
            'inittest' => $nilai,
        ]);
    }
}
