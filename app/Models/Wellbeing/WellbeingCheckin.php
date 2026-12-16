<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class WellbeingCheckin extends Model
{
    use HasFactory;

    protected $table = 'wellbeing_checkins';

    public $timestamps = false;

    protected $fillable = [
        'organization_id',
        'user_id',
        'status',
        'camera_enabled',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'camera_enabled' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function selfAssessment()
    {
        return $this->hasOne(SelfAssessment::class, 'checkin_id');
    }

    public function faceAnalysis()
    {
        return $this->hasOne(FaceAnalysis::class, 'checkin_id');
    }

    public function recommendations()
    {
        return $this->hasMany(CheckinRecommendation::class, 'checkin_id');
    }
}
