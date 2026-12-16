<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelfAssessment extends Model
{
    use HasFactory;

    protected $table = 'self_assessments';

    public $timestamps = false;

    protected $fillable = [
        'checkin_id',
        'stress_rating',
        'energy_rating',
        'sleep_quality',
        'mood_rating',
        'notes',
    ];

    protected $casts = [
        'stress_rating' => 'integer',
        'energy_rating' => 'integer',
        'sleep_quality' => 'integer',
        'mood_rating' => 'integer',
        'created_at' => 'datetime',
    ];

    public function checkin()
    {
        return $this->belongsTo(WellbeingCheckin::class, 'checkin_id');
    }
}
