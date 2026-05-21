<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Listado de Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div style="background-color: #dcfce7; border: 1px solid #4ade80; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <a href="{{ route('posts.create') }}" style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                    + Crear Nuevo Post
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-4">
                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                            <th style="padding: 12px;">ID</th>
                            <th style="padding: 12px;">Título</th>
                            <th style="padding: 12px;">Autor</th>
                            <th style="padding: 12px;">Archivos Adjuntos</th>
                            <th style="padding: 12px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 12px;">{{ $post->id }}</td>
                            <td style="padding: 12px;">{{ $post->title }}</td>
                            <td style="padding: 12px;">{{ $post->author->name }}</td>
                            
                            <td style="padding: 12px;">
                                @foreach($post->attachments as $attachment)
                                    <div style="margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                        <a href="{{ asset('storage/' . $attachment->path) }}" target="_blank" style="color: #2563eb; text-decoration: underline; font-size: 14px;">
                                            {{ $attachment->original_name }}
                                        </a>
                                        <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('¿Borrar este archivo de forma permanente?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background-color: #ef4444; color: white; padding: 2px 6px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;">
                                                X
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </td>

                            <td style="padding: 12px;">
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar el post entero?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color: #ef4444; color: white; padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer;">
                                        Eliminar Post
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>