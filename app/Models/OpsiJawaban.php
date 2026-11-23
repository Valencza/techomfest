<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiJawaban extends Model
{
    protected $table = 'opsi_jawaban';

    protected $fillable = [
        'id_soal',
        'teks_opsi',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    public function soalTest()
    {
        return $this->belongsTo(SoalTest::class, 'id_soal');
    }
}