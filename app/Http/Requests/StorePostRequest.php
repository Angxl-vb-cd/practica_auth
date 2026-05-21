<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        // Por ahora lo dejamos en true. La autorización real la haremos en el Paso 6 con Policies.
        return true; 
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200|unique:posts,title,' . $this->route('post')?->id, // Ignora el unique si estamos actualizando
            'content' => 'required|string|min:50',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array|min:1|max:5',
            'tags.*' => 'exists:tags,id',
            'published_at' => 'nullable|date|after:today',
        ];
    }

    /**
     * Mensajes de error personalizados (en español, como pide la práctica).
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'title.min' => 'El título debe tener al menos 5 caracteres.',
            'title.unique' => 'Ya existe un post con este título.',
            'content.min' => 'El contenido debe tener al menos 50 caracteres.',
            'category_id.required' => 'Debes seleccionar una categoría.',
            'tags.min' => 'Debes seleccionar al menos 1 etiqueta.',
            'tags.max' => 'No puedes seleccionar más de 5 etiquetas.',
            'published_at.after' => 'La fecha de publicación debe ser en el futuro.',
        ];
    }
}