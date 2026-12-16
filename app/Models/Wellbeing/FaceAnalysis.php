<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaceAnalysis extends Model
{
    use HasFactory;

    protected $table = 'face_analyses';

    public $timestamps = false;

    protected $fillable = [
        'checkin_id',
        'dominant_expression',
        'confidence',
        'expression_scores',
        'sample_count',
        'model_version',
        'analyzed_at',
    ];

    protected $casts = [
        'confidence' => 'decimal:6',
        'expression_scores' => 'array',
        'sample_count' => 'integer',
        'analyzed_at' => 'datetime',
    ];

    public function checkin()
    {
        return $this->belongsTo(WellbeingCheckin::class, 'checkin_id');
    }
}
