<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Determina si el usuario puede editar el post.
     */
    public function update(User $user, Post $post): bool
    {
        // Retorna TRUE si el usuario es el autor original O si tiene el rol de admin
        return $user->id === $post->user_id || $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede eliminar el post.
     */
    public function delete(User $user, Post $post): bool
    {
        // Misma lógica: solo el autor o un admin pueden borrarlo
        return $user->id === $post->user_id || $user->hasRole('admin');
    }
}