<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materials extends Model
{
    use HasFactory, SoftDeletes;

    protected static function booted()
    {
        static::deleting(function ($material) {
            if ($material->isForceDeleting()) {
                // Keep ujian mappings consistent on permanent deletes.
                $material->ujianSoal()->withTrashed()->forceDelete();
            }
        });
    }

    protected $fillable = [
        'id_lesson',
        'name',
        'type_challenge',
    ];

    protected $dates = ['deleted_at'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'id_lesson')->withTrashed();
    }

    public function ujianSoal()
    {
        return $this->hasMany(UjianSoal::class, 'id_material', 'id');
    }

    public function achievement()
    {
        $this->hasMany(AchievementMaterial::class, 'material_id');
    }

    public function jenisTestMateris()
    {
        return $this->hasMany(JenisTestMateri::class, 'id_material');
    }

    public function pretest()
    {
        return $this->hasMany(Pretest::class, 'id_material');
    }

    public function posttest()
    {
        return $this->hasMany(Posttest::class, 'id_material');
    }
}
