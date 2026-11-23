<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SesiTest extends Model
{
    use SoftDeletes;

    protected $table = 'sesi_test';

    protected $fillable = [
        'id_user',
        'id_jenis_test',
        'id_material',
        'waktu_mulai',
        'waktu_selesai',
        'total_nilai',
        'status',
    ];

    protected $casts = [
        'waktu_mulai'   => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function jenisTest()
    {
        return $this->belongsTo(JenisTest::class, 'id_jenis_test');
    }

    public function material()
    {
        return $this->belongsTo(Materials::class, 'id_material');
    }

    public function jawabanPesertas()
    {
        return $this->hasMany(JawabanPeserta::class, 'id_sesi');
    }

    /**
     * Ambil durasi menit dari pivot jenis_test_materi
     */
    public function getDurasiMenitAttribute()
    {
        $pivot = \App\Models\JenisTestMateri::where('id_jenis_test', $this->id_jenis_test)
                    ->where('id_material', $this->id_material)
                    ->first();

        return $pivot ? $pivot->durasi_menit : 7;
    }
}