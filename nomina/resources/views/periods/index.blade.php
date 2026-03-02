@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-100 text-shadow">Gestión de Periodos Quincenales</h2>
    <button onclick="document.getElementById('modalPeriodo').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
        + Nuevo Periodo
    </button>
</div>

<div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-400">
        <thead class="bg-gray-700 text-gray-200 uppercase font-bold">
            <tr>
                <th class="px-4 py-3">Periodo</th>
                <th class="px-4 py-3">Desde</th>
                <th class="px-4 py-3">Hasta</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($periods as $period)
                <tr class="hover:bg-gray-750 transition duration-150 ease-in-out">
                    <td class="px-4 py-3 font-bold text-white">{{ $period->nombre }}</td>
                    <td class="px-4 py-3">{{ $period->fecha_inicio->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $period->fecha_fin->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $period->isOpen() ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                            {{ strtoupper($period->estado) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($period->isOpen())
                            <form action="{{ route('periods.close', $period) }}" method="POST" onsubmit="return confirm('¿Seguro que desea cerrar este periodo? Se bloquearán las ediciones.')">
                                @csrf
                                <button type="submit" class="text-yellow-500 hover:text-yellow-400 font-bold uppercase text-xs">Cerrar Periodo</button>
                            </form>
                        @else
                            <span class="text-gray-600 text-xs italic">Periodo Cerrado</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No hay periodos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Periodo -->
<div id="modalPeriodo" class="fixed inset-0 bg-black bg-opacity-70 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-gray-800 border border-gray-700 rounded-xl shadow-2xl p-8 max-w-lg w-full">
        <h3 class="text-2xl font-bold mb-6 text-white border-b border-gray-700 pb-3">Abrir Nuevo Periodo</h3>
        <form action="{{ route('periods.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Nombre del Periodo (ej: 1ra Quincena Marzo)</label>
                    <input type="text" name="nombre" placeholder="Nombre descriptivo" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">Fecha de Fin</label>
                        <input type="date" name="fecha_fin" required class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-4">
                <button type="button" onclick="document.getElementById('modalPeriodo').classList.add('hidden')" class="px-6 py-2 text-gray-400 hover:text-white font-semibold transition">Cancelar</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-lg font-bold shadow-lg transform active:scale-95 transition">Guardar Periodo</button>
            </div>
        </form>
    </div>
</div>
@endsection
