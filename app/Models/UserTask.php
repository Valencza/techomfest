<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserTask extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    public function task() {
        return $this->belongsTo(Task::class, 'id_task');
    }
}
