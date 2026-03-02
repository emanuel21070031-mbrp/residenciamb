@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-dorado">Procesar Finiquito</h1>
        <a href="{{ route('nomina.index') }}" class="text-carbonText hover:text-white transition uppercase text-xs tracking-widest font-bold">Volver</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Info Empleado -->
        <div class="md:col-span-1 bg-grisCarbon p-6 rounded-xl border border-carbon-700 shadow-xl">
            <h3 class="text-dorado font-bold uppercase text-xs tracking-widest mb-4">Datos del Empleado</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] text-carbon-500 uppercase tracking-tighter">Nombre</p>
                    <p class="text-white font-bold">{{ $employee->nombre }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-carbon-500 uppercase tracking-tighter">Puesto</p>
                    <p class="text-carbonText">{{ $employee->puesto }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-carbon-500 uppercase tracking-tighter">Salario Diario</p>
                    <p class="text-dorado font-bold">${{ number_format($employee->salario_diario, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Formulario Finiquito -->
        <div class="md:col-span-2 bg-grisCarbon p-8 rounded-xl border border-carbon-700 shadow-xl">
            <form action="{{ route('finiquitos.store') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Fecha de Salida</label>
                        <input type="date" name="fecha_salida" required 
                               class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                    </div>
                    <div>
                        <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Motivo</label>
                        <select name="motivo" required 
                                class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                            <option value="Renuncia Voluntaria">Renuncia Voluntaria</option>
                            <option value="Rescisión de Contrato">Rescisión de Contrato</option>
                            <option value="Término de Contrato">Término de Contrato</option>
                            <option value="Jubilación">Jubilación</option>
                        </select>
                    </div>
                </div>

                <div class="mb-8 p-4 bg-carbon-900 rounded-lg border border-dashed border-carbon-600">
                    <h4 class="text-xs font-bold text-carbon-300 uppercase mb-3">Estimación de Conceptos</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Aguinaldo Proporcional</span>
                            <span class="text-white font-mono">$0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Vacaciones Proporcionales</span>
                            <span class="text-white font-mono">$0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Prima Vacacional</span>
                            <span class="text-white font-mono">$0.00</span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-carbon-700 flex justify-between font-bold text-lg">
                            <span class="text-dorado">Total Estimado</span>
                            <span class="text-dorado font-mono">$0.00</span>
                        </div>
                    </div>
                    <p class="text-[10px] text-carbon-500 mt-4 italic">* Los cálculos exactos se generarán al procesar la baja definitiva.</p>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="submit" 
                            class="bg-dorado hover:bg-yellow-600 text-carbon-950 font-extrabold py-3 px-8 rounded-lg shadow-lg transition uppercase text-xs tracking-widest"
                            onclick="return confirm('¿Estás seguro de procesar este finiquito? El empleado será dado de baja del sistema.')">
                        Procesar Baja y Finiquito
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
