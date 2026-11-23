<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriPeserta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori_peserta';

    protected $fillable = [
        'nama', 'step', 'waktu', 'poin',
    ];

    protected $dates = ['deleted_at'];
}
