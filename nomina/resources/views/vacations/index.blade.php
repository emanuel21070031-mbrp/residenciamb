@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Solicitudes de Vacaciones</h1>
        <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Gestión de Tiempo Libre</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('vacations.calendar') }}" class="bg-carbon-800 hover:bg-carbon-700 text-white font-black py-3 px-8 rounded-full transition-all uppercase tracking-widest text-xs border border-carbon-700 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Ver Calendario
        </a>
        <a href="{{ route('vacations.create') }}" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-8 rounded-full transition-all hover:scale-105 active:scale-95 uppercase tracking-widest text-xs shadow-lg">
            Nueva Solicitud
        </a>
    </div>
</div>

<div class="bg-grisCarbon rounded-[2.5rem] border border-carbon-800 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900/50">
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Empleado</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Periodo</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Días</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Estado</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800/50">
                @forelse($vacaciones as $vacacion)
                    <tr class="hover:bg-carbon-800/20 transition-colors group">
                        <td class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-carbon-800 border border-carbon-700 flex items-center justify-center text-dorado font-black text-xs">
                                    {{ substr($vacacion->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <span class="block text-sm font-black text-white uppercase tracking-tight">{{ $vacacion->user->name }}</span>
                                    <span class="block text-[10px] text-carbon-500 font-bold uppercase tracking-widest">{{ $vacacion->department->nombre }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center gap-2 text-carbon-300">
                                <span class="text-xs font-bold">{{ $vacacion->fecha_inicio->format('d M, Y') }}</span>
                                <svg class="w-3 h-3 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                <span class="text-xs font-bold">{{ $vacacion->fecha_fin->format('d M, Y') }}</span>
                            </div>
                        </td>
                        <td class="p-6">
                            <span class="bg-carbon-800 text-dorado px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-carbon-700">
                                {{ $vacacion->dias_solicitados }} Días
                            </span>
                        </td>
                        <td class="p-6">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] 
                                @if($vacacion->estado === 'aprobada') text-green-500 
                                @elseif($vacacion->estado === 'rechazada') text-red-500 
                                @else text-yellow-500 @endif">
                                {{ $vacacion->estado }}
                            </span>
                        </td>
                        <td class="p-6 text-right">
                            @if(auth()->user()->role === 'admin' && $vacacion->estado === 'pendiente')
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('vacations.approve', $vacacion) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600/10 hover:bg-green-600 text-green-500 hover:text-white p-2 rounded-xl transition-all border border-green-500/30">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('vacations.reject', $vacacion) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white p-2 rounded-xl transition-all border border-red-500/30">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @elseif($vacacion->estado === 'pendiente' && $vacacion->user_id === auth()->id())
                                <form action="{{ route('vacations.destroy', $vacacion) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta solicitud?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-carbon-500 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] text-carbon-600 font-bold uppercase tracking-widest italic">Sin acciones</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-16 h-16 rounded-full bg-carbon-800 border border-carbon-700 flex items-center justify-center text-carbon-600">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <span class="text-sm font-bold text-carbon-500 uppercase tracking-widest">No hay solicitudes registradas</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
