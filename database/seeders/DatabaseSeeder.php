<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CREAR LOS ROLES BÁSICOS (Si no existen ya)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);

        // 2. CREAR TU USUARIO ADMIN OFICIAL PARA LA PRÁCTICA
        $admin = User::factory()->create([
            'name' => 'Angel el admin',
            'email' => 'admin@uptex.edu.mx',
            'password' => bcrypt('password123'),
        ]);
        $admin->roles()->attach($adminRole); // Le asignamos el rol admin

        // 3. CREAR 10 USUARIOS MÁS Y ASIGNARLES EL ROL EDITOR A ALGUNOS ALEATORIAMENTE
        $users = User::factory(10)->create();
        $users->random(5)->each(function ($user) use ($editorRole) {
            $user->roles()->attach($editorRole);
        });

        // 4. CREAR 5 CATEGORÍAS
        $categories = Category::factory(5)->create();

        // 5. CREAR 50 POSTS DISTRIBUIDOS ENRE LOS USUARIOS Y CATEGORÍAS AL PASTIZAL
        $posts = Post::factory(50)->make()->each(function ($post) use ($users, $categories) {
            $post->user_id = $users->random()->id;
            $post->category_id = $categories->random()->id;
            $post->save();
        });

        // 6. ASIGNAR TAGS Y COMENTARIOS A CADA UNO DE LOS 50 POSTS
        $posts->each(function ($post) use ($users) {
            // Creamos y asignamos 3 etiquetas únicas por post
            $tags = Tag::factory(3)->create();
            $post->tags()->attach($tags);

            // Creamos 5 comentarios por post escritos por usuarios aleatorios
            Comment::factory(5)->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        });
    }
}