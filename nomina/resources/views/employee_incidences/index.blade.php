@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-dorado">Pase de Lista e Incidencias</h1>
        <p class="text-carbon-400 text-sm uppercase tracking-widest font-bold">Control Diario de Asistencia y Novedades</p>
    </div>

    @if($is_open || auth()->user()->role === 'admin')
        <button onclick="document.getElementById('modalIncidencia').classList.remove('hidden')" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-6 rounded-xl transition uppercase tracking-widest text-xs shadow-lg flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
            Registrar Incidencia
        </button>
    @else
        <div class="bg-red-900/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-[10px] uppercase font-black tracking-widest">Horario Finalizado ({{ \App\Models\Setting::getValue('incidencia_inicio', '09:00') }} - {{ \App\Models\Setting::getValue('incidencia_fin', '11:00') }} hs)</span>
        </div>
    @endif
</div>

<div class="bg-grisCarbon rounded-2xl border border-carbon-700 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900 border-b border-carbon-700">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Fecha</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Empleado</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Departamento</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Incidencia</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Registrado por</th>
                    @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black text-right">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800">
                @forelse($incidences as $inc)
                    <tr class="hover:bg-carbon-900/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-white">{{ $inc->fecha->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-white">{{ $inc->employee->nombre }}</td>
                        <td class="px-6 py-4 text-xs text-carbon-400 uppercase tracking-widest">{{ $inc->employee->department->nombre }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest 
                                @if($inc->incidence->tipo == 'descuento') border border-red-500/30 text-red-400 @else border border-green-500/30 text-green-400 @endif">
                                {{ $inc->incidence->descripcion }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-[10px] text-carbon-400 uppercase font-bold">{{ $inc->user->name }}</div>
                            <div class="text-[9px] text-carbon-600 italic">{{ $inc->created_at->format('H:i') }} hs</div>
                        </td>
                        @if(auth()->user()->role === 'admin')
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick="editIncidencia({{ $inc->id }}, {{ $inc->employee_id }}, {{ $inc->incidence_id }}, '{{ $inc->fecha->format('Y-m-d') }}', '{{ addslashes($inc->observaciones) }}')" class="p-2 text-carbon-500 hover:text-dorado transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('employee-incidences.destroy', $inc) }}" method="POST" onsubmit="return confirm('¿Eliminar registro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-carbon-500 hover:text-red-500 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="px-6 py-12 text-center text-carbon-500 uppercase tracking-widest font-bold italic text-xs">No hay incidencias registradas el día de hoy.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Registro -->
<div id="modalIncidencia" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-carbon-900 border border-carbon-700 rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="p-6 bg-dorado flex justify-between items-center">
            <h3 id="modalTitle" class="text-black font-black uppercase tracking-tighter text-xl">Registrar Pase de Lista</h3>
            <button onclick="closeModal()" class="text-black hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="formIncidencia" action="{{ route('employee-incidences.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div id="methodField"></div>
            <input type="hidden" name="fecha" id="fechaInput" value="{{ date('Y-m-d') }}">

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Empleado (De su Departamento)</label>
                <select name="employee_id" id="employee_id" required class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                    <option value="">Seleccione Empleado...</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->nombre }} - {{ $emp->puesto }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Tipo de Incidencia</label>
                <select name="incidence_id" id="incidence_id" required class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                    @foreach($types as $type)
                        <option value="{{ $type->id }}">{{ $type->descripcion }}</option>
                    @endforeach
                </select>
            </div>

            <div id="dateField" class="hidden">
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Fecha del Registro</label>
                <input type="date" name="fecha_edit" id="fechaEdit" class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Observaciones (Opcional)</label>
                <textarea name="observaciones" id="observaciones" rows="3" class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition"></textarea>
            </div>

            <div class="pt-4">
                <button type="submit" id="submitBtn" class="w-full bg-dorado hover:bg-yellow-600 text-black font-black py-4 rounded-xl shadow-lg transition uppercase text-xs tracking-widest">
                    Guardar Registro
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editIncidencia(id, empId, incId, fecha, obs) {
        const modal = document.getElementById('modalIncidencia');
        const form = document.getElementById('formIncidencia');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const dateField = document.getElementById('dateField');
        
        title.innerText = 'Editar Registro de Pase de Lista';
        form.action = `/employee-incidences/${id}`;
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('employee_id').value = empId;
        document.getElementById('incidence_id').value = incId;
        document.getElementById('observaciones').value = obs;
        document.getElementById('fechaInput').value = fecha;
        
        // Permitir cambiar la fecha en edición (solo admin)
        dateField.classList.remove('hidden');
        document.getElementById('fechaEdit').value = fecha;
        document.getElementById('fechaEdit').setAttribute('name', 'fecha');
        document.getElementById('fechaInput').removeAttribute('name');

        modal.classList.remove('hidden');
    }

    function closeModal() {
        const modal = document.getElementById('modalIncidencia');
        const form = document.getElementById('formIncidencia');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const dateField = document.getElementById('dateField');

        modal.classList.add('hidden');
        
        // Reset a modo creación
        title.innerText = 'Registrar Pase de Lista';
        form.action = "{{ route('employee-incidences.store') }}";
        methodField.innerHTML = '';
        dateField.classList.add('hidden');
        document.getElementById('fechaInput').setAttribute('name', 'fecha');
        document.getElementById('fechaEdit').removeAttribute('name');
        form.reset();
    }
</script>
@endsection
