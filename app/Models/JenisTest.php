<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisTest extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'jenis_test';

    protected $fillable = ['nama'];

    public function materials()
    {
        return $this->belongsToMany(Materials::class, 'jenis_test_materi', 'id_jenis_test', 'id_material')
                    ->withPivot('durasi_menit');
    }

    public function sesiTests()
    {
        return $this->hasMany(SesiTest::class, 'id_jenis_test');
    }
}