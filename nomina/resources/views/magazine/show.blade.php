<div class="relative">
    <!-- Hero Image Area -->
    <div class="h-[400px] w-full relative">
        @if($magazine->imagen_destacada)
            <img src="{{ asset('storage/' . $magazine->imagen_destacada) }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-carbon-900 flex items-center justify-center">
                 <span class="text-carbon-800 font-black text-6xl italic uppercase select-none opacity-20">NominaPro</span>
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-grisCarbon via-grisCarbon/20 to-transparent"></div>
        
        <div class="absolute bottom-0 left-0 p-12 w-full">
            <div class="flex items-center gap-4 mb-4">
                <span class="px-4 py-1.5 bg-dorado text-black text-[10px] font-black uppercase tracking-widest rounded-full">
                    {{ $magazine->categoria }}
                </span>
                <span class="text-[10px] uppercase tracking-widest font-bold text-gray-400">
                    {{ $magazine->fecha_publicacion ? $magazine->fecha_publicacion->format('d M, Y') : $magazine->created_at->format('d M, Y') }}
                </span>
            </div>
            <h2 class="text-5xl font-black text-white uppercase tracking-tighter leading-none mb-2">
                {{ $magazine->titulo }}
            </h2>
            @if($magazine->subtitulo)
                <p class="text-xl text-dorado/80 font-bold uppercase tracking-widest">
                    {{ $magazine->subtitulo }}
                </p>
            @endif
        </div>
    </div>

    <!-- Content Area -->
    <div class="p-12 md:p-20 grid grid-cols-1 lg:grid-cols-4 gap-12">
        <div class="lg:col-span-3">
            <div class="prose prose-invert prose-dorado max-w-none text-gray-300 text-lg leading-relaxed trix-content">
                {!! $magazine->contenido !!}
            </div>
        </div>

        <!-- Sidebar / Metadata -->
        <div class="space-y-8">
            <div class="bg-carbon-900/50 p-6 rounded-3xl border border-carbon-800">
                <span class="block text-[10px] text-carbon-500 uppercase font-black tracking-widest mb-4">Autor Editorial</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-dorado flex items-center justify-center font-black text-black">
                        {{ substr($magazine->author->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-white font-bold">{{ $magazine->author->name }}</p>
                        <p class="text-[10px] text-carbon-500 uppercase font-bold tracking-widest">Redactor Jefe</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .trix-content h1 { font-size: 2rem; font-weight: 800; margin-bottom: 1rem; color: #d4a017; }
    .trix-content p { margin-bottom: 1.5rem; line-height: 1.8; }
    .trix-content ul { list-style: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; }
    .trix-content strong { color: white; font-weight: 800; }
</style>
