<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WellbeingProgram extends Model
{
    use HasFactory;

    protected $table = 'wellbeing_programs';

    public $timestamps = false;

    protected $fillable = [
        'organization_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function participants()
    {
        return $this->hasMany(WellbeingProgramParticipant::class, 'program_id');
    }

    public function evaluations()
    {
        return $this->hasMany(WellbeingProgramEvaluation::class, 'program_id');
    }
}
