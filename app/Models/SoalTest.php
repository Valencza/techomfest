<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SoalTest extends Model
{
    use SoftDeletes;
    protected $table = 'soal_test';

    protected $fillable = [
        'id_jenis_test',
        'id_material',
        'pertanyaan',
        'urutan',
        'bobot',
    ];
 
    public function jenisTest()
    {
        return $this->belongsTo(JenisTest::class, 'id_jenis_test');
    }

    public function material()
    {
        return $this->belongsTo(Materials::class, 'id_material');
    }

    public function opsiJawabans()
    {
        return $this->hasMany(OpsiJawaban::class, 'id_soal');
    }

    public function kunciJawaban()
    {
        return $this->hasOne(OpsiJawaban::class, 'id_soal')->where('is_correct', true);
    }

    public function jawabanPesertas()
    {
        return $this->hasMany(JawabanPeserta::class, 'id_soal');
    }
}