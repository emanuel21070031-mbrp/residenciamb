@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-dorado">Panel de Revista</h1>
        <p class="text-carbon-400 text-sm uppercase tracking-widest font-bold">Gestión de Noticias y Comunicados Digitales</p>
    </div>
    <a href="{{ route('magazine.create') }}" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-6 rounded-xl transition uppercase tracking-widest text-xs shadow-lg flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
        Nueva Noticia
    </a>
</div>

<div class="bg-grisCarbon rounded-2xl border border-carbon-700 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900 border-b border-carbon-700">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Portada</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Título / Subtítulo</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Categoría</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Estado</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800">
                @forelse($posts as $post)
                    <tr class="hover:bg-carbon-900/50 transition-colors">
                        <td class="px-6 py-4">
                            @if($post->imagen_destacada)
                                <img src="{{ asset('storage/' . $post->imagen_destacada) }}" class="w-16 h-10 object-cover rounded-lg border border-carbon-700">
                            @else
                                <div class="w-16 h-10 bg-carbon-800 rounded-lg flex items-center justify-center border border-carbon-700 text-[8px] uppercase font-bold text-carbon-600 italic">No image</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-white">{{ $post->titulo }}</div>
                            <div class="text-[10px] text-carbon-500 truncate max-w-xs italic">{{ $post->subtitulo }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border border-dorado/30 text-dorado">
                                {{ $post->categoria }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($post->estado === 'publicado')
                                <span class="flex items-center text-green-500 text-[9px] font-black uppercase tracking-widest">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                    Publicado
                                </span>
                            @else
                                <span class="flex items-center text-carbon-500 text-[9px] font-black uppercase tracking-widest">
                                    <span class="w-2 h-2 bg-carbon-600 rounded-full mr-2"></span>
                                    Borrador
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('magazine.edit', $post) }}" class="p-2 text-carbon-400 hover:text-dorado transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('magazine.destroy', $post) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta noticia?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-carbon-400 hover:text-red-500 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-carbon-500 uppercase tracking-widest font-bold italic text-xs">No hay noticias registradas en la revista.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
