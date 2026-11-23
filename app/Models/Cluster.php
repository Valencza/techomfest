<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cluster extends Model
{
    use HasFactory;

    protected $table = 'clusters';

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'kelas',
        'ujian_id',
        'nama_ujian',
        'session',
        'totalStep',
        'waktu',
        'Confident_Score',
        'conf_score',
        'und_score',
        'war_true_correct',
        'war_true_incorrect',
        'war_false_correct',
        'war_false_incorrect',
        'gnd_true_correct',
        'gnd_true_incorrect',
        'gnd_false_correct',
        'gnd_false_incorrect',
        'warrantFirst',
        'groundFirst',
        'cluster_label',
        'tanggal'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
