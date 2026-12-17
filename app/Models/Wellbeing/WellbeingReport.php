<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Model;

class WellbeingReport extends Model
{
    protected $table = 'wellbeing_reports';

    protected $fillable = [
        'organization_id',
        'generated_by',
        'report_type',
        'period',
        'start_date',
        'end_date',
        'report_data',
        'status',
        'generated_at',
    ];

    protected $casts = [
        'report_data' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'generated_at' => 'datetime',
    ];
}
