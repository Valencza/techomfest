<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bacaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bacaan';

    protected $primaryKey = 'id_bacaan';

    protected $fillable = [
        'id_lesson',
        'id_material',
        'lesson',
        'id_latihan',
        'soal_bacaan',
        'duration',
        'created',
        'updated',
    ];

    protected $dates = ['created', 'updated', 'deleted_at'];

    public function soal()
    {
        return $this->hasMany(Soal::class, 'soal_id', 'id');
    }
}
