<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marsi extends Model
{
    protected $table = 'marsi';

    protected $fillable = [
        'user_id',
        'marsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}