<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Ujian;
use App\Models\UjianPeserta;

class LogExpressionReading extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'log_expressions_reading';
    protected $fillable = [
        'user_id',
        'ujian_id',
        'ujian_peserta_id',
        'session',
        'attempt',
        'id_material',
        'id_bacaan',
        'expression',
        'confidence',
        'time',
        'image_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ujian()
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }

    public function ujianPeserta()
    {
        return $this->belongsTo(UjianPeserta::class, 'ujian_peserta_id');
    }
}
