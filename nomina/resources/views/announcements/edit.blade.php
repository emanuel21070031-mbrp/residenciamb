@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Editar Anuncio</h1>

    <form action="{{ route('announcements.update', $announcement) }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-400 mb-2">Título</label>
            <input type="text" name="title" id="title" value="{{ $announcement->title }}" class="w-full bg-gray-700 border border-gray-600 rounded p-2 text-white focus:outline-none focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="priority" class="block text-sm font-medium text-gray-400 mb-2">Prioridad</label>
            <select name="priority" id="priority" class="w-full bg-gray-700 border border-gray-600 rounded p-2 text-white focus:outline-none focus:border-blue-500">
                <option value="Baja" {{ $announcement->priority == 'Baja' ? 'selected' : '' }}>Baja</option>
                <option value="Media" {{ $announcement->priority == 'Media' ? 'selected' : '' }}>Media</option>
                <option value="Alta" {{ $announcement->priority == 'Alta' ? 'selected' : '' }}>Alta</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="content" class="block text-sm font-medium text-gray-400 mb-2">Contenido</label>
            <textarea name="content" id="content" rows="4" class="w-full bg-gray-700 border border-gray-600 rounded p-2 text-white focus:outline-none focus:border-blue-500" required>{{ $announcement->content }}</textarea>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-400 mb-2">Imagen (dejar en blanco para mantener la actual)</label>
            @if($announcement->image_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $announcement->image_path) }}" alt="Preview" class="h-32 rounded">
                </div>
            @endif
            <input type="file" name="image" id="image" class="w-full text-gray-400">
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }} class="rounded border-gray-600 bg-gray-700 text-blue-600 focus:ring-blue-500">
                <span class="ml-2 text-sm text-gray-400">Anuncio activo</span>
            </label>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('announcements.index') }}" class="px-4 py-2 text-gray-400 hover:text-white transition">Cancelar</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow transition">Actualizar Anuncio</button>
        </div>
    </form>
</div>
@endsection
