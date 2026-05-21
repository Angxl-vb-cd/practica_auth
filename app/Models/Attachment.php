<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    // Habilitamos los campos para que Laravel permita guardarlos de golpe
    protected $fillable = [
        'post_id',
        'filename',
        'original_name',
        'mime_type',
        'size',
        'path'
    ];

    // Relación inversa opcional: un archivo adjunto pertenece a un Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}