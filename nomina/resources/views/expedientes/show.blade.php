@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-start">
    <div>
        <a href="{{ route('expedientes.index') }}" class="text-dorado text-xs font-black uppercase flex items-center mb-2 hover:underline">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Volver a la lista
        </a>
        <h1 class="text-3xl font-black uppercase tracking-tighter">{{ $expediente->employee->nombre }}</h1>
        <p class="text-gray-400 text-sm uppercase font-bold tracking-widest">{{ $expediente->employee->puesto }} | {{ $expediente->employee->department->nombre ?? 'Sin depto' }}</p>
    </div>
    <div class="flex gap-4">
        <a href="{{ route('expedientes.edit', $expediente) }}" class="bg-gray-700 hover:bg-gray-600 text-white font-black py-3 px-6 rounded-xl text-xs uppercase transition-all">
            Editar Datos
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Información Personal -->
    <div class="space-y-6">
        <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-xl">
            <h3 class="text-dorado font-black uppercase text-xs tracking-widest border-b border-gray-700 pb-4 mb-6">Detalles del Perfil</h3>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">CURP</label>
                    <p class="text-white font-bold">{{ $expediente->employee->curp }}</p>
                </div>
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">NSS</label>
                    <p class="text-white font-bold">{{ $expediente->employee->nss }}</p>
                </div>
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">Estado</label>
                    <p class="text-{{ $expediente->employee->activo ? 'green' : 'red' }}-400 font-bold uppercase text-xs">{{ $expediente->employee->activo ? 'Activo' : 'Baja' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Documentos -->
    <div class="lg:col-span-2">
        <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
            <div class="p-6 bg-gray-900/50 border-b border-gray-700 flex justify-between items-center">
                <h3 class="text-dorado font-black uppercase text-xs tracking-widest">Documentos PDF Adjuntos</h3>
                <span class="text-[10px] bg-gray-700 px-3 py-1 rounded-full text-white font-bold">{{ $expediente->archivos->count() }} Archivos</span>
            </div>
            
            <div class="divide-y divide-gray-700/50">
                @forelse($expediente->archivos as $archivo)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-700/20 transition-all">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-red-500 mr-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A1 1 0 0111 2.586V4a1 1 0 001 1h1.586A1 1 0 0114 6.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $archivo->nombre_original }}</p>
                                <p class="text-[10px] text-gray-500 uppercase">{{ $archivo->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ asset('storage/' . $archivo->ruta) }}" target="_blank" class="bg-gray-700 hover:bg-gray-600 text-white p-2 rounded-lg transition-colors" title="Previsualizar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            <a href="{{ asset('storage/' . $archivo->ruta) }}" download class="bg-dorado hover:bg-dorado/80 text-black p-2 rounded-lg transition-colors" title="Descargar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </a>
                            <form action="{{ route('expedientes.archivo.destroy', $archivo) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este documento permanentemente?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-900/20 text-red-500 hover:bg-red-500 hover:text-white p-2 rounded-lg transition-all" title="Eliminar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-gray-500 text-xs uppercase font-black">No hay documentos cargados en este expediente.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
