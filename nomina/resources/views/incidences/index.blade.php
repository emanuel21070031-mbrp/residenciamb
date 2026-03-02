@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-100">Configuración de Incidencias</h2>
    <button onclick="document.getElementById('modalIncidencia').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
        + Nueva Incidencia
    </button>
</div>

<div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-400">
        <thead class="bg-gray-700 text-gray-200 uppercase font-bold">
            <tr>
                <th class="px-4 py-3">Código</th>
                <th class="px-4 py-3">Descripción</th>
                <th class="px-4 py-3">Tipo</th>
                <th class="px-4 py-3 text-center">Factor / %</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($incidences as $incidence)
                <tr class="hover:bg-gray-750">
                    <td class="px-4 py-3 font-bold text-blue-400">{{ $incidence->codigo }}</td>
                    <td class="px-4 py-3">{{ $incidence->descripcion }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs {{ $incidence->tipo === 'percepcion' ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                            {{ strtoupper($incidence->tipo) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($incidence->porcentaje) {{ $incidence->porcentaje * 100 }}% @elseif($incidence->multiplicador) x{{ $incidence->multiplicador }} @else 1.0 @endif
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('incidences.destroy', $incidence) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-400">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center">No hay incidencias configuradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Simple Modal -->
<div id="modalIncidencia" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4">Nueva Incidencia</h3>
        <form action="{{ route('incidences.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400">Código (ej: FALTA, HE)</label>
                    <input type="text" name="codigo" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block text-sm text-gray-400">Descripción</label>
                    <input type="text" name="descripcion" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block text-sm text-gray-400">Tipo</label>
                    <select name="tipo" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white">
                        <option value="percepcion">Percepción (+)</option>
                        <option value="descuento">Descuento (-)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400">Porcentaje (opcional, ej: 0.50 para 50%)</label>
                    <input type="number" step="0.01" name="porcentaje" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white">
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalIncidencia').classList.add('hidden')" class="px-4 py-2 text-gray-400 hover:text-white">Cancelar</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
