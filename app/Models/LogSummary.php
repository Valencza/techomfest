<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LogSummary extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'log_summary';
    protected $fillable = [
        'user_id',
        'id_ujian',
        'session',
        'id_material',
        'id_bacaan',
        'type_ujian',
        'answer',
        'time',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];
}
