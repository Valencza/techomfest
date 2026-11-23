<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function avatar () {
        return $this->hasMany(Avatar::class);
    }

    public function profile () {
        return $this->hasMany(Profile::class);
    }

    public function title () {
        return $this->belongsTo(Title::class, 'title_id');
    }
}
