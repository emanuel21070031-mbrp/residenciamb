@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Gestión de Anuncios</h1>
    <a href="{{ route('announcements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
        Crear Anuncio
    </a>
</div>

<div class="bg-gray-800 rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-700">
        <thead class="bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Título</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Prioridad</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Estado</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Fecha</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @foreach($announcements as $announcement)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">{{ $announcement->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($announcement->priority == 'Alta') bg-red-100 text-red-800 
                        @elseif($announcement->priority == 'Media') bg-yellow-100 text-yellow-800 
                        @else bg-green-100 text-green-800 @endif">
                        {{ $announcement->priority }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $announcement->is_active ? 'Activo' : 'Inactivo' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                    {{ $announcement->created_at->format('d/m/Y H:i') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="{{ route('announcements.edit', $announcement) }}" class="text-blue-400 hover:text-blue-300 mr-3">Editar</a>
                    <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('¿Estás seguro?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $announcements->links() }}
</div>
@endsection
