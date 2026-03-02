@extends('layouts.app')

@section('content')
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<div class="mb-10">
    <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Revista Digital</h1>
    <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Edición Institucional • Noticias y Actualidad</p>
</div>

<!-- Main Slider Container -->
<div class="swiper magazineSwiper w-full h-[600px] rounded-[3rem] shadow-[0_30px_60px_rgba(0,0,0,0.6)] border border-carbon-800">
    <div class="swiper-wrapper">
        @forelse($posts as $post)
            <div class="swiper-slide relative overflow-hidden group">
                <!-- Imagen de Fondo con Overlay -->
                @if($post->imagen_destacada)
                    <img src="{{ asset('storage/' . $post->imagen_destacada) }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                @else
                    <div class="absolute inset-0 bg-carbon-900 flex items-center justify-center">
                         <span class="text-carbon-800 font-black text-9xl italic uppercase select-none opacity-20">NominaPro</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                <!-- Contenido de la Noticia -->
                <div class="absolute inset-x-0 bottom-0 p-12 md:p-20 text-white z-10">
                    <div class="flex items-center gap-4 mb-4 animate-in slide-in-from-bottom-4 duration-500">
                        <span class="px-4 py-1.5 bg-dorado text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">
                            {{ $post->categoria }}
                        </span>
                        <span class="text-[10px] uppercase tracking-widest font-bold text-gray-300">
                            {{ $post->fecha_publicacion ? $post->fecha_publicacion->format('d M, Y') : $post->created_at->format('d M, Y') }}
                        </span>
                    </div>
                    
                    <h2 class="text-4xl md:text-6xl font-black uppercase tracking-tighter leading-tight mb-4 animate-in slide-in-from-bottom-8 duration-700">
                        {{ $post->titulo }}
                    </h2>
                    
                    @if($post->subtitulo)
                        <p class="text-lg md:text-xl text-gray-300 font-medium max-w-2xl mb-8 animate-in slide-in-from-bottom-12 duration-1000">
                            {{ $post->subtitulo }}
                        </p>
                    @endif

                    <div class="flex items-center gap-6 animate-in slide-in-from-bottom-16 duration-1000 delay-300">
                        <button onclick="openPostModal('{{ $post->id }}')" class="bg-white hover:bg-dorado hover:text-black text-black font-black px-10 py-4 rounded-full transition-all uppercase tracking-widest text-xs flex items-center shadow-2xl">
                            Leer Noticia Completa
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="swiper-slide bg-carbon-900 flex flex-col items-center justify-center text-center p-20">
                <div class="w-20 h-20 bg-carbon-800 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-carbon-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-2xl font-black text-carbon-500 uppercase tracking-widest">No hay ediciones disponibles</h3>
                <p class="text-carbon-600 mt-2 uppercase text-[10px] font-bold tracking-widest">Vuelve más tarde para nuevas noticias.</p>
            </div>
        @endforelse
    </div>

    <!-- Swiper Navigation -->
    <div class="swiper-button-next !text-white !right-10 after:!text-2xl"></div>
    <div class="swiper-button-prev !text-white !left-10 after:!text-2xl"></div>
    <div class="swiper-pagination !bottom-10"></div>
</div>

<!-- Modal para Ver Noticia Completa -->
<div id="postModal" class="fixed inset-0 bg-black/95 z-[100] hidden overflow-y-auto backdrop-blur-xl">
    <div class="min-h-screen flex items-center justify-center p-4 md:p-12">
        <div class="bg-grisCarbon w-full max-w-5xl rounded-[3rem] overflow-hidden shadow-[0_0_100px_rgba(0,0,0,0.8)] border border-carbon-700 relative">
            
            <button onclick="closePostModal()" class="absolute top-8 right-8 z-50 bg-black/50 hover:bg-dorado hover:text-black text-white p-4 rounded-full transition-all hover:rotate-90">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div id="modalLoading" class="p-20 text-center flex flex-col items-center">
                <div class="w-12 h-12 border-4 border-dorado border-t-transparent rounded-full animate-spin mb-4"></div>
                <span class="text-dorado font-black uppercase tracking-widest text-xs">Cargando Edición...</span>
            </div>

            <div id="modalContent" class="hidden">
                <!-- Se llenará vía AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swiper = new Swiper('.magazineSwiper', {
            loop: true,
            speed: 800,
            parallax: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            }
        });
    });

    async function openPostModal(id) {
        const modal = document.getElementById('postModal');
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalContent');

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        loading.classList.remove('hidden');
        content.classList.add('hidden');

        try {
            const response = await fetch(`/magazine/post/${id}`);
            const html = await response.text();
            content.innerHTML = html;
            loading.classList.add('hidden');
            content.classList.remove('hidden');
        } catch (error) {
            console.error(error);
            alert('Error al cargar la noticia.');
        }
    }

    function closePostModal() {
        document.getElementById('postModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection
