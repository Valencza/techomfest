<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CameraConfig extends Model
{
    protected $table = 'camera_configs';

    protected $fillable = [
        // 'type_latihan',
        'interval_ms',
        'score_threshold',
        'min_confidence',
        'save_interval_ms',
        'save_on_change_only',
        'save_expression_image',
        'max_retry',
    ];

    protected $casts = [
        'save_on_change_only' => 'boolean',
        'save_expression_image' => 'boolean',
    ];

    /*public static function forType(int $type): self
    {
        return static::where('type_latihan', $type)->firstOrFail();
    }*/
}
