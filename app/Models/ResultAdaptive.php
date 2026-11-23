<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultAdaptive extends Model
{
    use HasFactory;

    protected $table = 'result_adaptive';

    protected $fillable = [
        'id_ujian_peserta',
        'ujian_user_id',
        'id_material',
        'session',
        'nilai',
    ];
}
