<?php

namespace App\Imports;

use App\Models\Posttest;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class PosttestImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    protected int $materialId;

    public function __construct(int $materialId)
    {
        $this->materialId = $materialId;
    }

    public function model(array $row)
    {
        $nama        = $row['nama']        ?? '-';
        $nomor_induk = $row['nomor_induk'] ?? null;
        $email       = $row['email']       ?? null;
        $nilai       = is_numeric($row['posttest'] ?? null) ? $row['posttest'] : 0;

        if (!$nomor_induk && !$email) {
            throw new \Exception("Baris \"{$nama}\" tidak punya nomor_induk/email.");
        }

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

        return new Posttest([
            'user_id'     => $user->id,
            'id_material' => $this->materialId,
            'posttest'    => $nilai,
        ]);
    }
}