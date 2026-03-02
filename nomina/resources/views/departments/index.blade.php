@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-dorado">Departamentos</h1>
        <p class="text-carbon-400 text-sm uppercase tracking-widest font-bold">Gestión de Áreas y Estructura Organizacional</p>
    </div>

    <button onclick="openModal()" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-6 rounded-xl transition uppercase tracking-widest text-xs shadow-lg flex items-center">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
        Nuevo Departamento
    </button>
</div>

<div class="bg-grisCarbon rounded-2xl border border-carbon-700 shadow-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-carbon-900 border-b border-carbon-700">
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">ID</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black">Nombre del Departamento</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black text-center">Total Empleados</th>
                    <th class="px-6 py-4 text-[10px] uppercase tracking-widest text-carbon-500 font-black text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-carbon-800">
                @forelse($departments as $dept)
                    <tr class="hover:bg-carbon-900/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-carbon-500 font-bold">#{{ $dept->id }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-white uppercase tracking-tight">{{ $dept->nombre }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full bg-carbon-800 border border-carbon-700 text-dorado text-[10px] font-black uppercase tracking-widest">
                                {{ $dept->employees_count }} Empleados
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="editDepto({{ $dept->id }}, '{{ $dept->nombre }}')" class="p-2 text-carbon-500 hover:text-dorado transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('¿Eliminar departamento? Solo se podrá si no tiene empleados.')">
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
                        <td colspan="4" class="px-6 py-12 text-center text-carbon-500 uppercase tracking-widest font-bold italic text-xs">No hay departamentos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Registro/Edición -->
<div id="modalDepto" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-carbon-900 border border-carbon-700 rounded-3xl w-full max-w-md shadow-2xl overflow-hidden">
        <div class="p-6 bg-dorado flex justify-between items-center">
            <h3 id="modalTitle" class="text-black font-black uppercase tracking-tighter text-xl">Nuevo Departamento</h3>
            <button onclick="closeModal()" class="text-black hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="formDepto" action="{{ route('departments.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div id="methodField"></div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Nombre del Área</label>
                <input type="text" name="nombre" id="nombreInput" required placeholder="Ej: Recursos Humanos" 
                       class="w-full bg-carbon-800 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition uppercase">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-dorado hover:bg-yellow-600 text-black font-black py-4 rounded-xl shadow-lg transition uppercase text-xs tracking-widest">
                    Guardar Departamento
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modalDepto');
        const form = document.getElementById('formDepto');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');

        title.innerText = 'Nuevo Departamento';
        form.action = "{{ route('departments.store') }}";
        methodField.innerHTML = '';
        form.reset();
        modal.classList.remove('hidden');
    }

    function editDepto(id, nombre) {
        const modal = document.getElementById('modalDepto');
        const form = document.getElementById('formDepto');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        
        title.innerText = 'Editar Departamento';
        form.action = `/departments/${id}`;
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('nombreInput').value = nombre;

        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalDepto').classList.add('hidden');
    }
</script>
@endsection
