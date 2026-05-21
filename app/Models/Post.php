<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\Attachment;

class Post extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar de forma masiva.
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'views',
        'published_at'
    ];

    /**
     * Relación: Un post pertenece a una categoría (Práctica 2).
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación: Un post pertenece a un autor/usuario (Práctica 2).
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación: Un post puede tener muchas etiquetas (Práctica 2).
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    /**
     * Relación: Un post puede tener muchos comentarios (Práctica 2).
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relación: Un post puede tener muchos archivos adjuntos (Práctica 3).
     */
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}