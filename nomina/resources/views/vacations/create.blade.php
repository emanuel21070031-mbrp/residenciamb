@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('vacations.index') }}" class="inline-flex items-center text-dorado hover:text-yellow-600 transition-colors gap-2 text-[10px] font-black uppercase tracking-[0.3em] mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Regresar al Listado
    </a>
    <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Solicitar Vacaciones</h1>
    <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Completa los detalles de tu ausencia</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
    <!-- Formulario -->
    <div class="lg:col-span-2">
        <div class="bg-grisCarbon p-8 md:p-12 rounded-[3rem] border border-carbon-800 shadow-2xl relative overflow-hidden">
            <form action="{{ route('vacations.store') }}" method="POST" class="space-y-8 relative z-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-dorado ml-4">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" required value="{{ old('fecha_inicio', date('Y-m-d')) }}" 
                            class="w-full bg-carbon-900/50 border-2 border-carbon-800 rounded-2xl p-4 text-white font-bold focus:outline-none focus:border-dorado transition-all">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-dorado ml-4">Fecha de Fin</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" required value="{{ old('fecha_fin', date('Y-m-d')) }}" 
                            class="w-full bg-carbon-900/50 border-2 border-carbon-800 rounded-2xl p-4 text-white font-bold focus:outline-none focus:border-dorado transition-all">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-dorado ml-4">Motivo / Observaciones</label>
                    <textarea name="observaciones" rows="4" placeholder="Opcional: Detalles adicionales para tu jefe de área..." 
                        class="w-full bg-carbon-900/50 border-2 border-carbon-800 rounded-3xl p-6 text-white font-medium focus:outline-none focus:border-dorado transition-all resize-none">{{ old('observaciones') }}</textarea>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-dorado hover:bg-yellow-600 text-black font-black py-5 rounded-2xl transition-all hover:scale-[1.02] active:scale-95 uppercase tracking-[0.3em] text-xs shadow-lg flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Enviar Solicitud
                    </button>
                </div>
            </form>
            <!-- Decoración -->
            <div class="absolute bottom-0 right-0 w-48 h-48 bg-dorado/5 rounded-full blur-3xl -mr-24 -mb-24"></div>
        </div>
    </div>

    <!-- Info / Restricciones -->
    <div class="space-y-8">
        <div class="bg-carbon-900 border border-carbon-800 p-8 rounded-[2.5rem] shadow-xl">
            <h3 class="text-dorado font-black uppercase tracking-widest text-xs mb-6 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Información Importante
            </h3>
            <ul class="space-y-4">
                <li class="flex gap-3 text-xs text-carbon-400">
                    <div class="w-1.5 h-1.5 rounded-full bg-dorado mt-1 shrink-0"></div>
                    <span>Solo se cuentan días hábiles (Lunes a Viernes).</span>
                </li>
                <li class="flex gap-3 text-xs text-carbon-400">
                    <div class="w-1.5 h-1.5 rounded-full bg-dorado mt-1 shrink-0"></div>
                    <span>Días festivos oficiales no se descuentan de tu saldo.</span>
                </li>
                <li class="flex gap-3 text-xs text-carbon-400">
                    <div class="w-1.5 h-1.5 rounded-full bg-dorado mt-1 shrink-0"></div>
                    <span>Debes solicitar con al menos 24h de anticipación.</span>
                </li>
                <li class="flex gap-3 text-xs text-carbon-400">
                    <div class="w-1.5 h-1.5 rounded-full bg-dorado mt-1 shrink-0"></div>
                    <span>Sujeto a aprobación por Administrador.</span>
                </li>
            </ul>
        </div>
        
        <div class="bg-dorado/5 border border-dorado/20 p-8 rounded-[2.5rem] shadow-xl relative overflow-hidden group">
            <h3 class="text-dorado font-black uppercase tracking-widest text-[10px] mb-2">Mi Disponibilidad</h3>
            <div class="flex items-end gap-2">
                <span class="text-5xl font-black text-white leading-none tracking-tighter">{{ auth()->user()->employee->dias_vacaciones ?? '?' }}</span>
                <span class="text-dorado font-black text-xs uppercase tracking-widest mb-1">Días Disponibles</span>
            </div>
            <p class="text-carbon-500 text-[10px] font-bold uppercase tracking-widest mt-4">Saldo actual para este periodo.</p>
            <div class="absolute -top-12 -right-12 w-24 h-24 bg-dorado/10 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
        </div>
    </div>
</div>
@endsection
