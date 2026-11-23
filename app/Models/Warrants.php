<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warrants extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id_lesson',
        'id_material',
        'warrant',
        'is_correct',
        'feedback',
        'id_latihan' // Pastikan ini ada di fillable
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'id_lesson');
    }

    public function claims()
    {
        return $this->belongsTo(Claims::class, 'id_latihan', 'id_latihan');
    }
}