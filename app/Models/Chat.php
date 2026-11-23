<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';

    protected $fillable = [
        'user_id',
        'message',
        'response',
        'id_lesson',
        'id_material',
        'id_latihan',
        'id_ujian',
        'id_ujian_peserta',
        'time_duration',
        'session',
        'token_speed',
        'id_prompt',
        'kategori_interaksi'
    ];
}
