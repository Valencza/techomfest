<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Psy\TabCompletion\Matcher\FunctionsMatcher;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'nomor_induk',
        'level',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function ujian_peserta()
    {
        return $this->hasMany(UjianPeserta::class, 'user_id');
    }

    public function isInGamificationExperiment () {
        return DB::table('ujian_peserta')
            ->join('ujian', 'ujian_peserta.ujian_id', 'ujian.id')
            ->where('ujian_peserta.user_id', $this->id)
            ->where('ujian.gamification', 1)
            ->exists();
    }
}
