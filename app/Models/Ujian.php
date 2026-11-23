<?php

namespace App\Models;

use App\Events\BattleExamScheduled;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log; // Tambahkan ini

class Ujian extends Model
{
    use HasFactory;
    protected $table = 'ujian';
    protected $guarded = ['id'];

    protected static function booted()
    {
        static::saved(function ($ujian) {
            Log::info('Event saved dipanggil untuk Ujian ID: ' . $ujian->id);

            if ($ujian->battle_start) {
                Log::info('Memanggil event BattleExamScheduled untuk Ujian ID: ' . $ujian->id);
                event(new BattleExamScheduled($ujian));
            } else {
                Log::info('battle_start NULL atau tidak di-set, event tidak dipanggil.');
            }
        });
    }

    public function ujianPeserta()
    {
        return $this->hasMany(UjianPeserta::class, 'ujian_id');
    }

    public function logExpressions()
    {
        return $this->hasMany(LogExpression::class);
    }

    public function jenisTestMateris()
    {
        return $this->hasMany(JenisTestMateri::class, 'id_ujian');
    }
}
