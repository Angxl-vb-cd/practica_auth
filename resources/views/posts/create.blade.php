<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Título:</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('title') }}">
                        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Contenido:</label>
                        <textarea name="content" class="w-full border-gray-300 rounded-md shadow-sm" rows="5">{{ old('content') }}</textarea>
                        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Categoría:</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Selecciona una categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Archivos adjuntos (Opcional - Máx 5):</label>
                        <input type="file" name="attachments[]" multiple class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white">
                        
                        @error('attachments') 
                            <span class="text-red-500 text-sm block">{{ $message }}</span> 
                        @enderror
                        
                        @foreach($errors->get('attachments.*') as $messages)
                            @foreach($messages as $message)
                                <span class="text-red-500 text-sm block">{{ $message }}</span>
                            @endforeach
                        @endforeach
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            Guardar Post
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>