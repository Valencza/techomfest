<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTestPeserta extends Model
{
    protected $table = 'jenis_test_peserta';

    protected $fillable = [
        'id_jenis_test',
        'id_material',
        'user_id',
    ];

    public function jenisTest()
    {
        return $this->belongsTo(JenisTest::class, 'id_jenis_test');
    }

    public function material()
    {
        return $this->belongsTo(Materials::class, 'id_material');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
