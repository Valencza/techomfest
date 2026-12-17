<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Model;

class WellbeingProgramEvaluation extends Model
{
    protected $table = 'wellbeing_program_evaluations';
    protected $fillable = ['program_id', 'user_id', 'rating', 'feedback', 'submitted_at'];
    protected $casts = ['submitted_at' => 'datetime'];

    public function program()
    {
        return $this->belongsTo(WellbeingProgram::class, 'program_id');
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
