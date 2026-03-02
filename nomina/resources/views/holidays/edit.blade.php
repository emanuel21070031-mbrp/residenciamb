@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('holidays.index') }}" class="inline-flex items-center text-dorado hover:text-yellow-600 transition-colors gap-2 text-[10px] font-black uppercase tracking-[0.3em] mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Regresar al Listado
    </a>
    <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Editar Día Festivo</h1>
</div>

<div class="max-w-2xl bg-grisCarbon p-12 rounded-[3rem] border border-carbon-800 shadow-2xl overflow-hidden relative">
    <form action="{{ route('holidays.update', $holiday) }}" method="POST" class="space-y-8 relative z-10">
        @csrf
        @method('PUT')
        <div class="space-y-3">
            <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-dorado ml-4">Fecha del Festivo</label>
            <input type="date" name="fecha" required value="{{ old('fecha', $holiday->fecha->format('Y-m-d')) }}" 
                class="w-full bg-carbon-900/50 border-2 border-carbon-800 rounded-2xl p-4 text-white font-bold focus:outline-none focus:border-dorado transition-all">
        </div>

        <div class="space-y-3">
            <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-dorado ml-4">Descripción / Nombre</label>
            <input type="text" name="descripcion" required value="{{ old('descripcion', $holiday->descripcion) }}" 
                class="w-full bg-carbon-900/50 border-2 border-carbon-800 rounded-2xl p-4 text-white font-bold focus:outline-none focus:border-dorado transition-all">
        </div>

        <div class="flex items-center gap-4 ml-4">
            <input type="checkbox" name="es_oficial" id="es_oficial" value="1" {{ $holiday->es_oficial ? 'checked' : '' }} 
                class="w-5 h-5 bg-carbon-800 border-carbon-700 rounded text-dorado focus:ring-dorado">
            <label for="es_oficial" class="text-xs font-bold text-carbon-300 uppercase tracking-widest cursor-pointer">Es festivo oficial (LFT)</label>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full bg-dorado hover:bg-yellow-600 text-black font-black py-5 rounded-2xl transition-all uppercase tracking-[0.3em] text-xs shadow-lg">
                Actualizar Registro
            </button>
        </div>
    </form>
    <!-- Decoración -->
    <div class="absolute bottom-0 right-0 w-48 h-48 bg-blue-500/5 rounded-full blur-3xl -mr-24 -mb-24"></div>
</div>
@endsection
