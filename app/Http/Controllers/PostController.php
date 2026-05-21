<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostWithAttachmentsRequest;
use App\Services\FileService;
use App\Models\Post;
use App\Models\Category;
use App\Http\Requests\StorePostRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    // Mostrar todos los posts
    public function index()
    {
        $posts = Post::with(['category', 'author', 'attachments'])->get();
        return view('posts.index', compact('posts'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    // Guardar el post validado en la base de datos
// Guardar el post y sus archivos
   public function store(StorePostWithAttachmentsRequest $request)
    {
        // 1. Guardamos los datos validados del post
        $data = $request->validated();
        
        // LE ASIGNAMOS EL USER_ID
        $data['user_id'] = $request->user()->id;

        // OJO AQUÍ: Quitamos 'attachments' del arreglo para que no intente meterlo a la tabla posts
        if (isset($data['attachments'])) {
            unset($data['attachments']);
        }

        // CREAMOS EL POST (Ahora sí va limpio sin la columna fantasma)
        $post = Post::create($data);

        // 2. Si el usuario subió archivos, usamos el FileService para guardarlos
        if ($request->hasFile('attachments')) {
            $fileService = new \App\Services\FileService();
            foreach ($request->file('attachments') as $file) {
                $fileService->storeAttachment($file, $post->id);
            }
        }

        return redirect()->route('posts.index')->with('success', 'Post y archivos guardados exitosamente');
    }

    // Mostrar formulario para editar (Opcional para el CRUD, pero buena práctica)
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    // Actualizar post
    public function update(StorePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $post->update($request->validated());

        return redirect()->route('posts.index')->with('success', 'Post actualizado');
    }

    // Eliminar post
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        
        return redirect()->route('posts.index')->with('success', 'Post eliminado correctamente');
    }

    // Método para eliminar un archivo específico
    public function destroyAttachment(\App\Models\Attachment $attachment)
    {
        // Usamos el FileService para borrar el archivo del disco y de la base de datos
        $fileService = new \App\Services\FileService();
        $fileService->deleteAttachment($attachment);
        
        return redirect()->back()->with('success', 'Archivo eliminado correctamente');
    }
}