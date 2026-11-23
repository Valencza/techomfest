<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogScratch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'log_scratch';

    protected $fillable = [
        'user_id',
        'id_ujian',
        'id_material',
        'id_claims',
        'id_latihan',
        'type_ujian',
        'answer',
        'toulmin',
        'time',
        'start_time',
        'end_time'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];
}
