@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-dorado">Jefes de Departamento</h1>
        <p class="text-carbon-400 text-sm uppercase tracking-widest font-bold">Gestión de Cuentas y Accesos para Responsables de Área</p>
    </div>

    <button onclick="openModal()" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-6 rounded-xl transition uppercase tracking-widest text-xs shadow-lg flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        Registrar Nuevo Jefe
    </button>
</div>

<div class="bg-grisCarbon rounded-2xl border border-carbon-700 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900 border-b border-carbon-700">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Nombre / Usuario</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Correo Electrónico</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Departamento</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800">
                @forelse($heads as $head)
                    <tr class="hover:bg-carbon-900/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-white">{{ $head->name }}</div>
                            <div class="text-[9px] text-carbon-500 uppercase tracking-widest">Rol: {{ $head->role }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-carbon-300 font-medium">{{ $head->email }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full border border-dorado/30 text-dorado text-[10px] font-black uppercase tracking-widest">
                                {{ $head->department->nombre ?? 'Sin Departamento' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="editHead({{ $head->id }}, '{{ $head->name }}', '{{ $head->email }}', {{ $head->departamento_id }})" class="p-2 text-carbon-500 hover:text-dorado transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('department-heads.destroy', $head) }}" method="POST" onsubmit="return confirm('¿Eliminar cuenta de este jefe de departamento?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-carbon-500 hover:text-red-500 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-carbon-500 uppercase tracking-widest font-bold italic text-xs">No hay jefes registrados bajo este rol.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Registro/Edición -->
<div id="modalHead" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-carbon-900 border border-carbon-700 rounded-[2.5rem] w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="p-6 bg-dorado flex justify-between items-center relative">
            <h3 id="modalTitle" class="text-black font-black uppercase tracking-tighter text-xl text-center w-full">Gestión de Acceso</h3>
            <button type="button" onclick="closeModal()" class="text-black hover:scale-110 transition absolute right-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="formHead" action="{{ route('department-heads.store') }}" method="POST" class="p-10 space-y-6">
            @csrf
            <div id="methodField"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Nombre Completo</label>
                    <input type="text" name="name" id="nameInput" required class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                </div>
                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Departamento</label>
                    <select name="departamento_id" id="deptoInput" required class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Correo Electrónico (Login)</label>
                <input type="email" name="email" id="emailInput" required class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Contraseña de Acceso</label>
                <input type="password" name="password" id="passInput" class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                <p id="passHint" class="mt-2 text-[9px] text-carbon-500 italic hidden">* Dejar en blanco para no cambiar.</p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-4">
                <button type="button" onclick="closeModal()" class="text-carbon-500 hover:text-white uppercase text-[10px] font-black tracking-widest transition">
                    Cancelar
                </button>
                <button type="submit" class="bg-dorado hover:bg-yellow-600 text-black font-black py-4 px-10 rounded-xl shadow-lg transition uppercase text-xs tracking-widest">
                    Guardar Jefe
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modalHead');
        const form = document.getElementById('formHead');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const passHint = document.getElementById('passHint');
        const passInput = document.getElementById('passInput');

        title.innerText = 'Nuevo Jefe de Departamento';
        form.action = "{{ route('department-heads.store') }}";
        methodField.innerHTML = '';
        passHint.classList.add('hidden');
        passInput.required = true;
        form.reset();
        modal.classList.remove('hidden');
    }

    function editHead(id, name, email, deptoId) {
        const modal = document.getElementById('modalHead');
        const form = document.getElementById('formHead');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const passHint = document.getElementById('passHint');
        const passInput = document.getElementById('passInput');
        
        title.innerText = 'Editar Datos de Jefe';
        form.action = `/department-heads/${id}`;
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('nameInput').value = name;
        document.getElementById('emailInput').value = email;
        document.getElementById('deptoInput').value = deptoId;
        
        passHint.classList.remove('hidden');
        passInput.required = false;

        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalHead').classList.add('hidden');
    }
</script>
@endsection
