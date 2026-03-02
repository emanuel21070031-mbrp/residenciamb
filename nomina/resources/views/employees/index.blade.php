@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-100">Personal y Empleados</h2>
    <button onclick="document.getElementById('modalEmpleado').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition">
        + Registrar Nuevo Empleado
    </button>
</div>

<div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
    <table class="w-full text-left text-sm text-gray-400">
        <thead class="bg-gray-700 text-gray-200 uppercase font-bold">
            <tr>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Puesto / Departamento</th>
                <th class="px-4 py-3">Salario Diario</th>
                <th class="px-4 py-3">Estado</th>
                @if(auth()->user()->role === 'admin')
                <th class="px-4 py-3">Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse($employees as $employee)
                <tr class="hover:bg-gray-750">
                    <td class="px-4 py-3 text-white font-medium">{{ $employee->nombre }}</td>
                    <td class="px-4 py-3">
                        {{ $employee->puesto }}<br>
                        <span class="text-xs text-gray-500">{{ $employee->department->nombre ?? 'N/A' }}</span>
                    </td>
                    <td class="px-4 py-3 text-blue-300 font-bold">${{ number_format($employee->salario_diario, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs {{ $employee->activo ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                            {{ $employee->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('employees.edit', $employee) }}" class="text-blue-500 hover:text-blue-400">Editar</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400">Eliminar</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="px-4 py-8 text-center">No hay personal registrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Empleado -->
<div id="modalEmpleado" class="fixed inset-0 bg-black bg-opacity-70 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 max-w-lg w-full">
        <h3 class="text-xl font-bold mb-4 text-white">Registro de Empleado</h3>
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <!-- Seccion Datos Personales -->
                <div>
                    <h4 class="text-xs uppercase text-blue-400 font-bold mb-2 border-b border-gray-700 pb-1">Datos Personales</h4>
                    <div>
                        <label class="block text-sm text-gray-400">Nombre Completo</label>
                        <input type="text" name="nombre" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                    </div>
                </div>

                <!-- Seccion Identificacion -->
                <div>
                    <h4 class="text-xs uppercase text-blue-400 font-bold mb-2 border-b border-gray-700 pb-1">Identificación Fiscal y Legal</h4>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm text-gray-400">CURP</label>
                            <input type="text" name="curp" maxlength="18" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition uppercase">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400">RFC</label>
                            <input type="text" name="rfc" maxlength="13" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition uppercase">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-400">NSS</label>
                            <input type="text" name="nss" maxlength="11" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400">Clave Bancaria</label>
                            <input type="text" name="clave_bancaria" maxlength="18" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Seccion Laboral -->
                <div>
                    <h4 class="text-xs uppercase text-blue-400 font-bold mb-2 border-b border-gray-700 pb-1">Datos Laborales</h4>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm text-gray-400">Puesto</label>
                            <input type="text" name="puesto" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400">Departamento</label>
                            @if(auth()->user()->role === 'admin')
                            <select name="departamento_id" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                                @foreach(\App\Models\Department::all() as $depto)
                                    <option value="{{ $depto->id }}">{{ $depto->nombre }}</option>
                                @endforeach
                            </select>
                            @else
                            <input type="hidden" name="departamento_id" value="{{ auth()->user()->departamento_id }}">
                            <input type="text" readonly value="{{ auth()->user()->department->nombre ?? 'Mi Departamento' }}" class="w-full bg-gray-900 border border-gray-700 rounded px-3 py-2 text-gray-500 focus:outline-none transition">
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-400">Salario Diario (MXN)</label>
                            <input type="number" step="0.01" name="salario_diario" required class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400">Usuario de Sistema</label>
                            <select name="user_id" class="w-full bg-gray-700 border border-gray-600 rounded px-3 py-2 text-white focus:border-blue-500 focus:outline-none transition">
                                <option value="">Ninguno (Solo registro)</option>
                                @php
                                    $availableUsers = auth()->user()->role === 'admin' 
                                        ? \App\Models\User::whereDoesntHave('employee')->get()
                                        : \App\Models\User::where('departamento_id', auth()->user()->departamento_id)->whereDoesntHave('employee')->get();
                                @endphp
                                @foreach($availableUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->email }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalEmpleado').classList.add('hidden')" class="px-4 py-2 text-gray-400 hover:text-white">Cancelar</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">Registrar</button>
            </div>
        </form>
    </div>
</div>
@endsection
