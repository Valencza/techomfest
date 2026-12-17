<?php

namespace App\Models\Wellbeing;

use Illuminate\Database\Eloquent\Model;

class WellbeingProgramParticipant extends Model
{
    protected $table = 'wellbeing_program_participants';
    protected $fillable = ['program_id', 'user_id', 'status', 'registered_at', 'attended_at'];
    protected $casts = ['registered_at' => 'datetime', 'attended_at' => 'datetime'];

    public function program()
    {
        return $this->belongsTo(WellbeingProgram::class, 'program_id');
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
