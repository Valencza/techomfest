<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Soal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'soal';

    protected $dates = ['deleted_at'];

    public function ujianSoal()
    {
        return $this->hasMany(UjianSoal::class, 'soal_id', 'id');
    }

    public function bacaan()
    {
        return $this->belongsTo(Bacaan::class, 'id', 'id_latihan');
    }
    
    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
}
