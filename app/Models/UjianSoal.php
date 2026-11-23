<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UjianSoal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ujian_soal';

    protected $dates = ['deleted_at'];

    public function soal()
    {
        return $this->belongsTo(Soal::class, 'soal_id', 'id');
    }

    public function claims()
    {
        return $this->belongsTo(Claims::class, 'claims_id', 'id');
    }

    public function materials()
    {
        return $this->belongsTo(Materials::class, 'id_material', 'id');
    }
}
