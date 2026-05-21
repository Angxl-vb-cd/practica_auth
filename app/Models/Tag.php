<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class Tag extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar de forma masiva.
     */
    protected $fillable = [
        'name'
    ];

    /**
     * Relación: Una etiqueta puede pertenecer a muchos posts (Práctica 2).
     */
    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_tag');
    }
}