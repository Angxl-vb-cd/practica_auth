<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostWithAttachmentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La autorización la manejamos en el Policy
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200',
            'content' => 'required|string|min:50',
            'category_id' => 'required|exists:categories,id',
            'attachments' => 'array|max:5', // Máximo 5 archivos por post
            'attachments.*' => 'file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx' // Máximo 5MB por archivo y formatos específicos
        ];
    }

    public function messages(): array
    {
        return [
            'attachments.max' => 'No puedes subir más de 5 archivos.',
            'attachments.*.max' => 'Cada archivo no debe superar los 5MB.',
            'attachments.*.mimes' => 'Solo se aceptan JPG, PNG, PDF, DOC y DOCX.',
            'title.required' => 'El título es obligatorio.',
            'content.required' => 'El contenido es obligatorio.',
        ];
    }
}