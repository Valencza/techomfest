<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CameraStorage extends Model
{
    protected $table = 'camera_storage';
    
    protected $fillable = [
        'client_id',
        'client_secret',
        'redirect_uri',
        'refresh_token',
        'folder_happy',
        'folder_sad',
        'folder_angry',
        'folder_fear',
        'folder_surprise',
        'folder_disgust',
        'folder_neutral',
        'folder_default',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }

    public function folderMap(): array
    {
        return [
            'happy'    => $this->folder_happy,
            'sad'      => $this->folder_sad,
            'angry'    => $this->folder_angry,
            'fear'     => $this->folder_fear,
            'surprise' => $this->folder_surprise,
            'disgust'  => $this->folder_disgust,
            'neutral'  => $this->folder_neutral,
        ];
    }
}
