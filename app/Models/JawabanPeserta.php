<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JawabanPeserta extends Model
{
    use SoftDeletes;
    protected $table = 'jawaban_peserta';

    protected $fillable = [
        'id_sesi',
        'id_soal',
        'id_opsi_dipilih',
        'nilai_didapat',
    ];

    public function sesiTest()
    {
        return $this->belongsTo(SesiTest::class, 'id_sesi');
    }

    public function soalTest()
    {
        return $this->belongsTo(SoalTest::class, 'id_soal');
    }

    public function opsiDipilih()
    {
        return $this->belongsTo(OpsiJawaban::class, 'id_opsi_dipilih');
    }
}