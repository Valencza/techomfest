<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $table = 'recommendations';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'instructions',
        'duration_minutes',
        'target_conditions',
        'safety_notes',
        'is_active',
    ];

    protected $casts = [
        'instructions' => 'array',
        'duration_minutes' => 'integer',
        'target_conditions' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(RecommendationCategory::class, 'category_id');
    }

    public function checkinRecommendations()
    {
        return $this->hasMany(CheckinRecommendation::class, 'recommendation_id');
    }
}
