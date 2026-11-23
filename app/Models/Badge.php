<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function userBadge () {
        return $this->hasMany(UserBadge::class);
    }
}
