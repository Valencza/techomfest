<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckinRecommendation extends Model
{
    use HasFactory;

    protected $table = 'checkin_recommendations';

    public $timestamps = false;

    protected $fillable = [
        'checkin_id',
        'recommendation_id',
        'explanation',
        'rank',
        'generated_at',
    ];

    protected $casts = [
        'rank' => 'integer',
        'generated_at' => 'datetime',
    ];

    public function checkin()
    {
        return $this->belongsTo(WellbeingCheckin::class, 'checkin_id');
    }

    public function recommendation()
    {
        return $this->belongsTo(Recommendation::class, 'recommendation_id');
    }

    public function feedback()
    {
        return $this->hasMany(RecommendationFeedback::class, 'checkin_recommendation_id');
    }
}
