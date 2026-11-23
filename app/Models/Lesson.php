<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'lesson';

    protected $fillable = [
        'name_lesson',        
    ];

    public function soals()
    {
        return $this->hasMany(Soal::class, 'lesson_id');
    }

    public function ground()
    {
        return $this->hasMany(Grounds::class, 'id_lesson');
    }

    public function warrant()
    {
        return $this->hasMany(Warrants::class, 'id_lesson');
    }

    public function claim()
    {
        return $this->hasMany(Claims::class, 'id_lesson');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'id_lesson');
    }

    public function result()
    {
        return $this->hasMany(Result::class, 'user_id');
    }
    public function materials()
    {
        return $this->hasMany(Materials::class, 'id_lesson'); // Menyatakan bahwa lesson memiliki banyak materials
    }
}
