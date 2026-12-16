<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Wellbeing\OrganizationMember;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi dan fungsi lama Techomfest
    public function ujian_peserta()
    {
        return $this->hasMany(UjianPeserta::class, 'user_id');
    }

    public function isInGamificationExperiment()
    {
        return DB::table('ujian_peserta')
            ->join('ujian', 'ujian_peserta.ujian_id', 'ujian.id')
            ->where('ujian_peserta.user_id', $this->id)
            ->where('ujian.gamification', 1)
            ->exists();
    }

    // Relasi Wellbeing
    public function wellbeingMemberships()
    {
        return $this->hasMany(
            OrganizationMember::class,
            'user_id'
        );
    }

    public function activeWellbeingMembership()
    {
        return $this->wellbeingMemberships()
            ->where('status', 'active')
            ->with(['organization', 'department'])
            ->first();
    }
}
