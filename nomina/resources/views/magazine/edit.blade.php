@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-dorado uppercase tracking-tighter">Editar Publicación</h1>
            <p class="text-carbon-500 text-[10px] uppercase tracking-widest font-bold">Revista Digital • Editorial</p>
        </div>
        <a href="{{ route('magazine.admin') }}" class="text-carbon-500 hover:text-white transition uppercase text-[10px] tracking-widest font-bold">Volver al Panel</a>
    </div>

    <div class="bg-grisCarbon p-8 rounded-[2rem] border border-carbon-700 shadow-2xl">
        <form action="{{ route('magazine.update', $magazine) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Título de la Noticia</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $magazine->titulo) }}" required 
                           class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition text-lg font-bold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Subtítulo o Resumen Corto</label>
                    <input type="text" name="subtitulo" value="{{ old('subtitulo', $magazine->subtitulo) }}" 
                           class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                </div>

                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Categoría</label>
                    <select name="categoria" required 
                            class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-4 text-white focus:outline-none focus:border-dorado transition">
                        @foreach(['Aviso', 'Evento', 'Comunicado', 'Salud', 'Cultura'] as $cat)
                            <option value="{{ $cat }}" {{ $magazine->categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Imagen Destacada (Portada)</label>
                    @if($magazine->imagen_destacada)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $magazine->imagen_destacada) }}" class="w-20 h-12 object-cover rounded-lg border border-carbon-700">
                        </div>
                    @endif
                    <input type="file" name="imagen_destacada" accept="image/*" 
                           class="w-full bg-carbon-900 border border-carbon-700 rounded-xl p-3 text-carbon-400 focus:outline-none focus:border-dorado transition file:bg-carbon-800 file:border-none file:text-dorado file:uppercase file:text-[10px] file:font-black file:px-4 file:py-2 file:rounded-lg file:mr-4 cursor-pointer">
                </div>
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Contenido de la Noticia</label>
                <div class="bg-carbon-900 border border-carbon-700 rounded-xl overflow-hidden">
                    <input id="contenido" type="hidden" name="contenido" value="{{ old('contenido', $magazine->contenido) }}">
                    <trix-editor input="contenido" class="trix-content min-h-[400px] p-4 text-white border-none focus:outline-none"></trix-editor>
                </div>
            </div>

            <div class="flex items-center justify-between pt-6 border-t border-carbon-800">
                <div class="flex items-center space-x-4">
                    <label class="flex items-center cursor-pointer space-x-2">
                        <input type="radio" name="estado" value="borrador" {{ $magazine->estado == 'borrador' ? 'checked' : '' }} class="hidden peer">
                        <span class="px-4 py-2 rounded-lg bg-carbon-800 text-carbon-500 text-[10px] font-black uppercase tracking-widest peer-checked:bg-carbon-700 peer-checked:text-white transition">Borrador</span>
                    </label>
                    <label class="flex items-center cursor-pointer space-x-2">
                        <input type="radio" name="estado" value="publicado" {{ $magazine->estado == 'publicado' ? 'checked' : '' }} class="hidden peer">
                        <span class="px-4 py-2 rounded-lg bg-carbon-800 text-carbon-500 text-[10px] font-black uppercase tracking-widest peer-checked:bg-green-600 peer-checked:text-white transition">Publicado</span>
                    </label>
                </div>
                
                <button type="submit" class="bg-dorado hover:bg-yellow-600 text-black font-black py-4 px-10 rounded-xl shadow-lg transition uppercase text-xs tracking-widest">
                    Actualizar Publicación
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
<style>
    .trix-button-group--file-tools { display: none !important; }
    trix-editor { border: none !important; color: white !important; }
    trix-toolbar .trix-button { background-color: #282828 !important; border-color: #3c3c3c !important; }
    trix-toolbar .trix-button--active { background-color: #d4a017 !important; }
</style>
@endsection
