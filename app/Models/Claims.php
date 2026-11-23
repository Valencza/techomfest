<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Claims extends Model
{
    use HasFactory, SoftDeletes;

    const FORMAT_DEFAULT = 'default';
    const FORMAT_NORMAL = 'normal';
    const FORMAT_IDEAL = 'ideal';

    protected $fillable = [
        'id_lesson',
        'id_material',
        'claim',
        'format_type',
        'is_correct',
        'feedback',
        'is_additional_question',
        'id_latihan'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'id_lesson');
    }

    public function ujianSoal()
    {
        return $this->hasMany(UjianSoal::class, 'claims_id', 'id');
    }

    public function bacaan()
    {
        return $this->hasOne(Bacaan::class, 'id_latihan', 'id_latihan');
    }

    public function ground()
    {
        return $this->hasMany(Grounds::class, 'id_latihan', 'id_latihan');
    }

    public function warrant()
    {
        return $this->hasMany(Warrants::class, 'id_latihan', 'id_latihan');
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class, 'id_latihan', 'id_latihan');
    }
}