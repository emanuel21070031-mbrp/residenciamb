@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-dorado">Editar Empleado / Ajustar Sueldo</h1>
        <a href="{{ route('employees.index') }}" class="text-carbonText hover:text-white transition uppercase text-xs tracking-widest font-bold">Volver</a>
    </div>

    <div class="bg-grisCarbon p-8 rounded-xl border border-carbon-700 shadow-xl">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                
                <!-- Sección: Datos Personales -->
                <div>
                    <h3 class="text-dorado font-bold uppercase tracking-wider text-sm border-b border-carbon-700 pb-2 mb-4">Datos Personales</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Nombre Completo</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $employee->nombre) }}" required 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                        </div>
                    </div>
                </div>

                <!-- Sección: Información Legal -->
                <div>
                    <h3 class="text-dorado font-bold uppercase tracking-wider text-sm border-b border-carbon-700 pb-2 mb-4">Información Legal / Fiscal</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">CURP</label>
                            <input type="text" name="curp" maxlength="18" value="{{ old('curp', $employee->curp) }}" 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition uppercase">
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">RFC</label>
                            <input type="text" name="rfc" maxlength="13" value="{{ old('rfc', $employee->rfc) }}" 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition uppercase">
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">NSS</label>
                            <input type="text" name="nss" maxlength="11" value="{{ old('nss', $employee->nss) }}" 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Clave Bancaria (CLABE)</label>
                            <input type="text" name="clave_bancaria" maxlength="18" value="{{ old('clave_bancaria', $employee->clave_bancaria) }}" 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                        </div>
                    </div>
                </div>

                <!-- Sección: Datos Laborales -->
                <div>
                    <h3 class="text-dorado font-bold uppercase tracking-wider text-sm border-b border-carbon-700 pb-2 mb-4">Datos Laborales</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Puesto / Cargo</label>
                            <input type="text" name="puesto" value="{{ old('puesto', $employee->puesto) }}" required 
                                   class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Departamento</label>
                            <select name="departamento_id" required 
                                    class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $employee->departamento_id == $dept->id ? 'selected' : '' }}>{{ $dept->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Salario Diario (MXN)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-dorado font-bold">$</span>
                                <input type="number" name="salario_diario" step="0.01" value="{{ old('salario_diario', $employee->salario_diario) }}" required 
                                       class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 pl-8 text-dorado font-bold focus:outline-none focus:border-dorado transition text-lg">
                            </div>
                            <p class="mt-1 text-[10px] text-carbon-400 italic">Este cambio afectará el cálculo de la siguiente nómina.</p>
                        </div>

                        <div>
                            <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Usuario Vinculado</label>
                            <select name="user_id" required 
                                    class="w-full bg-carbon-900 border border-carbon-700 rounded-lg p-3 text-white focus:outline-none focus:border-dorado transition">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $employee->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center md:col-span-2 mt-2">
                            <label class="flex items-center cursor-pointer space-x-3 bg-carbon-900 border border-carbon-700 rounded-lg p-3 w-full hover:bg-carbon-800 transition">
                                <input type="checkbox" name="activo" value="1" {{ $employee->activo ? 'checked' : '' }} class="hidden peer">
                                <div class="w-10 h-6 bg-carbon-800 rounded-full peer peer-checked:bg-green-600 transition relative after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-4"></div>
                                <span class="text-[10px] text-carbon-500 uppercase tracking-widest font-bold">Empleado Activo (Acceso al Sistema)</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-carbon-700">
                <button type="submit" 
                        class="bg-dorado hover:bg-yellow-600 text-carbon-950 font-extrabold py-3 px-10 rounded-lg shadow-lg transition uppercase text-xs tracking-widest">
                    Actualizar Datos
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
