<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisTestMateri extends Model
{
    use SoftDeletes;
    protected $table = 'jenis_test_materi';

    public $timestamps = false;

    protected $fillable = [
        'id_jenis_test',
        'id_material',
        'durasi_menit',
    ];

    public function jenisTest()
    {
        return $this->belongsTo(JenisTest::class, 'id_jenis_test');
    }

    public function material()
    {
        return $this->belongsTo(Materials::class, 'id_material');
    }

    public function soalTests()
    {
        return $this->hasMany(SoalTest::class, 'id_material', 'id_material');
    }
}
