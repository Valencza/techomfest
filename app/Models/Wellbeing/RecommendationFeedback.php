<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationFeedback extends Model
{
    use HasFactory;

    protected $table = 'recommendation_feedback';

    public $timestamps = false;

    protected $fillable = [
        'checkin_recommendation_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function checkinRecommendation()
    {
        return $this->belongsTo(
            CheckinRecommendation::class,
            'checkin_recommendation_id'
        );
    }
}
