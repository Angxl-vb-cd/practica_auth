<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    // Función para guardar un archivo nuevo
    public function storeAttachment(UploadedFile $file, $postId)
    {
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('posts/' . $postId, $filename, 'public');

        return Attachment::create([
            'post_id' => $postId,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path
        ]);
    }

    // Función para eliminar un archivo de la carpeta y de la DB
    public function deleteAttachment(Attachment $attachment)
    {
        Storage::disk('public')->delete($attachment->path);
        $attachment->delete();
    }

    // Función para obtener la URL pública del archivo
    public function getFileUrl(Attachment $attachment)
    {
        return asset('storage/' . $attachment->path);
    }
}