<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pretest extends Model
{
    protected $table = 'pretest';

    protected $fillable = [
        'user_id',
        'id_material',
        'pretest',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function material()
    {
        return $this->belongsTo(Materials::class, 'id_material');
    }
}
