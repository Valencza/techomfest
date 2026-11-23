<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function ujianPeserta () {
        return $this->belongsTo(UjianPeserta::class, 'id_ujian_peserta');
    }
}
