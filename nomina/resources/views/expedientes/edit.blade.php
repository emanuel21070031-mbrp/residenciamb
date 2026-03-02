@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('expedientes.index') }}" class="text-dorado text-xs font-black uppercase flex items-center mb-2 hover:underline">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Volver a la lista
    </a>
    <h1 class="text-3xl font-black uppercase tracking-tighter">Editar Expediente</h1>
</div>

<div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
    <form action="{{ route('expedientes.update', $expediente) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-4">
                <h3 class="text-dorado font-black uppercase text-xs tracking-widest border-b border-gray-700 pb-2 mb-6">Datos del Empleado</h3>
                
                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">Nombre Completo</label>
                    <input type="text" name="nombre" value="{{ $expediente->nombre }}" required class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-dorado focus:ring-0">
                </div>

                <div>
                    <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ $expediente->email }}" required class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-dorado focus:ring-0">
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-dorado font-black uppercase text-xs tracking-widest border-b border-gray-700 pb-2 mb-6">Nuevos Documentos</h3>
                
                <div class="bg-gray-900/50 p-6 rounded-xl border-2 border-dashed border-gray-700 hover:border-dorado/50 transition-all">
                    <label class="block text-[10px] text-dorado uppercase font-black mb-3">Agregar más Archivos PDF</label>
                    <input type="file" name="archivos[]" multiple accept="application/pdf" class="w-full text-xs text-gray-400 file:bg-dorado file:text-black file:border-none file:rounded-lg file:px-4 file:py-2 file:mr-4 file:font-black file:uppercase file:cursor-pointer">
                    <p class="text-[9px] text-gray-600 mt-2">Los archivos seleccionados se añadirán al expediente actual.</p>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-700 flex justify-end">
            <button type="submit" class="bg-dorado hover:bg-dorado/80 text-black font-black py-4 px-12 rounded-xl text-sm uppercase transition-all shadow-xl">
                Actualizar y Guardar
            </button>
        </div>
    </form>
</div>
@endsection
