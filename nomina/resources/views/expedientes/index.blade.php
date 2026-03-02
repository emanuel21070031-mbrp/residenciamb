@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-black uppercase tracking-tighter">Expedientes Digitales</h1>
        <p class="text-gray-400 text-sm mt-1">Gestión centralizada de documentos de empleados.</p>
    </div>
    <a href="{{ route('expedientes.create') }}" class="bg-dorado hover:bg-dorado/80 text-black font-black py-3 px-6 rounded-xl text-xs uppercase transition-all shadow-lg flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Nuevo Expediente
    </a>
</div>

<div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-900/50 border-b border-gray-700">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Empleado</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Puesto</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Documentos</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/50 text-sm">
                @forelse($expedientes as $expediente)
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-white">{{ $expediente->employee->nombre }}</div>
                            <div class="text-[10px] text-gray-500 uppercase">{{ $expediente->employee->department->nombre ?? 'Sin depto' }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-300 font-medium">
                            {{ $expediente->employee->puesto }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-dorado/10 text-dorado rounded-full text-[10px] font-black uppercase border border-dorado/20">
                                {{ $expediente->archivos_count }} archivos
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('expedientes.show', $expediente) }}" class="text-gray-400 hover:text-dorado p-2 transition-colors" title="Ver Expediente">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            <a href="{{ route('expedientes.edit', $expediente) }}" class="text-gray-400 hover:text-blue-400 p-2 transition-colors" title="Editar">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('expedientes.destroy', $expediente) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este expediente y todos sus documentos físicos permanentemente?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-2 transition-colors">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic uppercase text-[10px] tracking-widest">
                            No hay expedientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
