@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-black uppercase tracking-tighter">Reglamento Interno</h1>
        <p class="text-gray-400 text-sm mt-1">Consulta las normativas y políticas de la empresa.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Visualización / Descarga -->
    <div class="lg:col-span-2 space-y-6">
        @if($reglamento)
            <div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
                <div class="p-6 bg-gray-900/50 border-b border-gray-700 flex flex-wrap justify-between items-center gap-4">
                    <h3 class="text-dorado font-black uppercase text-sm tracking-widest">{{ $reglamento->titulo }}</h3>
                    
                    <div class="flex items-center gap-3">
                        @if(!$hasConfirmed)
                            <form action="{{ route('reglamentos.confirm', $reglamento) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[10px] bg-green-600 text-white px-4 py-2 rounded-lg font-black uppercase hover:bg-green-500 transition-all shadow-lg animate-pulse">
                                    Confirmar Lectura
                                </button>
                            </form>
                        @else
                            <div class="flex items-center text-green-400 font-black uppercase text-[10px] bg-green-900/20 px-3 py-2 rounded-lg border border-green-700/50">
                                <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Lectura Confirmada
                            </div>
                        @endif

                        <a href="{{ asset('storage/' . $reglamento->pdf_path) }}" target="_blank" class="text-[10px] bg-gray-700 text-white px-4 py-2 rounded-lg font-black uppercase hover:bg-gray-600 transition-all border border-gray-600">
                            Abrir en pestaña nueva
                        </a>
                        <a href="{{ asset('storage/' . $reglamento->pdf_path) }}" download class="text-[10px] bg-dorado text-black px-4 py-2 rounded-lg font-black uppercase hover:bg-dorado/80 transition-all shadow-lg">
                            Descargar PDF
                        </a>
                    </div>
                </div>
                <div class="relative w-full bg-gray-900" style="height: 800px;">
                    <object data="{{ asset('storage/' . $reglamento->pdf_path) }}#toolbar=0&navpanes=0&scrollbar=0" type="application/pdf" class="w-full h-full border-none">
                        <div class="flex flex-col items-center justify-center h-full p-12 text-center">
                            <svg class="w-16 h-16 text-gray-700 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-gray-400 mb-6 uppercase font-black text-xs tracking-widest">Tu navegador no puede previsualizar el PDF directamente.</p>
                            <a href="{{ asset('storage/' . $reglamento->pdf_path) }}" class="bg-dorado text-black px-8 py-3 rounded-xl font-black uppercase text-sm hover:bg-dorado/80 transition-all">
                                Descargar para leer
                            </a>
                        </div>
                    </object>
                </div>
            </div>
        @else
            <div class="bg-gray-800 p-12 rounded-2xl border border-gray-700 shadow-xl text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 uppercase font-black text-xs tracking-widest">No hay un reglamento publicado todavía.</p>
            </div>
        @endif
    </div>

    <!-- Panel de Administración (Solo Admin) -->
    <div class="space-y-6">
        @if(auth()->user()->isAdmin())
            @if($reglamento)
            <div class="bg-gray-800 p-6 rounded-2xl border border-gray-700 shadow-xl">
                <h3 class="text-white font-black uppercase text-xs tracking-widest mb-4 border-b border-gray-700 pb-2">Estadísticas de Lectura</h3>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400 text-[10px] uppercase font-bold">Total Lecturas:</span>
                    <span class="text-2xl font-black text-dorado">{{ $reglamento->confirmations_count }}</span>
                </div>
                <p class="text-[9px] text-gray-500 mt-2 italic uppercase">Empleados que han confirmado la lectura del reglamento vigente.</p>
            </div>
            @endif

            <div class="bg-gray-800 p-6 rounded-2xl border border-dorado/30 shadow-xl">
                <h3 class="text-white font-black uppercase text-xs tracking-widest mb-4 border-b border-gray-700 pb-2">Actualizar Reglamento</h3>
                <form action="{{ route('reglamentos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">Título del Documento</label>
                        <input type="text" name="titulo" required placeholder="Ej: Reglamento 2024" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-3 text-sm text-white focus:border-dorado focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[10px] text-gray-500 uppercase font-black mb-1">Archivo PDF</label>
                        <input type="file" name="archivo" accept="application/pdf" required class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2 text-xs text-gray-400 file:bg-gray-700 file:text-white file:border-none file:rounded file:px-3 file:py-1 file:mr-4 file:font-bold file:cursor-pointer">
                    </div>
                    <button type="submit" class="w-full bg-dorado hover:bg-dorado/80 text-black font-black py-3 px-4 rounded-xl text-xs uppercase transition-all shadow-lg">
                        Publicar Nuevo Reglamento
                    </button>
                </form>
            </div>
        @endif

        <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700 italic">
            <h4 class="text-gray-400 font-bold text-xs mb-2">Información Importante</h4>
            <p class="text-gray-500 text-[10px] leading-relaxed">
                El reglamento interno es de cumplimiento obligatorio para todo el personal. Asegúrate de leerlo cuidadosamente y contactar a Recursos Humanos si tienes alguna duda.
            </p>
        </div>
    </div>
</div>
@endsection
