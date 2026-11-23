<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function level () {
        return $this->belongsTo(Level::class, 'level_id');
    }

    public function avatar () {
        return $this->belongsTo(Avatar::class, 'avatar_id');
    }

    public function frame () {
        return $this->belongsTo(Frame::class, 'frame_id');
    }

    public function user () {
        return $this->belongsTo(User::class, 'user_id');
    }
}
