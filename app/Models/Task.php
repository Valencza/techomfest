<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function material()
    {
        return $this->belongsTo(Materials::class, 'material_id');
    }

    public function claim()
    {
        return $this->belongsTo(Claims::class, 'claim_id');
    }

    public function userTask()
    {
        return $this->hasMany(UserTask::class);
    }
}
