@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Días Festivos Oficiales</h1>
        <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Configuración Global del Sistema</p>
    </div>
    <a href="{{ route('holidays.create') }}" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-8 rounded-full transition-all hover:scale-105 active:scale-95 uppercase tracking-widest text-xs shadow-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
        Nuevo Día Festivo
    </a>
</div>

<div class="bg-grisCarbon rounded-[2.5rem] border border-carbon-800 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900/50">
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Fecha</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Descripción</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800">Tipo</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-dorado border-b border-carbon-800 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800/50">
                @forelse($festivos as $festivo)
                    <tr class="hover:bg-carbon-800/20 transition-colors">
                        <td class="p-6">
                            <span class="text-white font-black uppercase tracking-tighter text-lg">{{ $festivo->fecha->format('d M, Y') }}</span>
                        </td>
                        <td class="p-6">
                            <span class="text-sm font-bold text-carbon-300 uppercase tracking-widest">{{ $festivo->descripcion }}</span>
                        </td>
                        <td class="p-6">
                            @if($festivo->es_oficial)
                                <span class="bg-blue-900/20 text-blue-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-500/30">Oficial LFT</span>
                            @else
                                <span class="bg-carbon-800 text-carbon-500 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-carbon-700">Interno / Administrativo</span>
                            @endif
                        </td>
                        <td class="p-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('holidays.edit', $festivo) }}" class="text-carbon-500 hover:text-dorado transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('holidays.destroy', $festivo) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar día festivo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-carbon-500 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-12 text-center text-carbon-500 uppercase font-black tracking-widest text-xs">No hay días festivos configurados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
