@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-dorado">Configuración del Sistema</h1>
        <p class="text-carbon-400 text-sm uppercase tracking-widest font-bold">Ajustes Globales y Parámetros Operativos</p>
    </div>

    <div class="bg-grisCarbon p-8 rounded-[2rem] border border-carbon-700 shadow-2xl">
        <form action="{{ route('settings.update') }}" method="POST" class="space-y-8">
            @csrf
            
            <div>
                <h3 class="text-dorado font-bold uppercase tracking-wider text-sm border-b border-carbon-700 pb-2 mb-6">Horario de Pase de Lista (Incidencias)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Hora de Apertura</label>
                        <input type="time" name="incidencia_inicio" value="{{ $settings['incidencia_inicio'] }}" required 
                               class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                        <p class="mt-2 text-[10px] text-carbon-500 italic">Hora a la que se habilita el botón de registro para usuarios.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Hora de Cierre</label>
                        <input type="time" name="incidencia_fin" value="{{ $settings['incidencia_fin'] }}" required 
                               class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                        <p class="mt-2 text-[10px] text-carbon-500 italic">Hora a la que se bloquea el registro diario.</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-dorado font-bold uppercase tracking-wider text-sm border-b border-carbon-700 pb-2 mb-6">Configuración de Vacaciones</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Máximo de días anuales</label>
                        <input type="number" name="max_vacation_days" value="{{ $settings['max_vacation_days'] ?? 20 }}" required 
                               class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                        <p class="mt-2 text-[10px] text-carbon-500 italic">Límite de días que un usuario puede solicitar al año.</p>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <input type="checkbox" name="festivos_descontables" id="festivos_descontables" value="1" {{ ($settings['festivos_descontables'] ?? '0') === '1' ? 'checked' : '' }}
                               class="w-6 h-6 bg-carbon-900 border-carbon-700 rounded text-dorado focus:ring-dorado">
                        <div>
                            <label for="festivos_descontables" class="block text-[10px] text-carbon-100 uppercase tracking-widest font-bold">Festivos Descontables</label>
                            <p class="text-[10px] text-carbon-500 italic">Si se marca, los días festivos se contarán como días de vacaciones usados.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-carbon-800 flex justify-end">
                <button type="submit" class="bg-dorado hover:bg-yellow-600 text-black font-black py-4 px-12 rounded-xl shadow-lg transition uppercase text-xs tracking-widest">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
