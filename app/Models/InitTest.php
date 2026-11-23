<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InitTest extends Model
{
    protected $table = 'inittest';

    protected $fillable = [
        'user_id',
        'inittest',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}