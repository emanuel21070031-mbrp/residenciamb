@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Calendario de Vacaciones</h1>
        <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Visualización por Departamento</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('vacations.index') }}" class="bg-carbon-800 hover:bg-carbon-700 text-white font-black py-3 px-8 rounded-full transition-all uppercase tracking-widest text-xs border border-carbon-700">
            Listado de Solicitudes
        </a>
        <a href="{{ route('vacations.create') }}" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-8 rounded-full transition-all hover:scale-105 active:scale-95 uppercase tracking-widest text-xs shadow-lg">
            Solicitar Vacaciones
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-12">
    <!-- Leyenda -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-grisCarbon p-6 rounded-[2rem] border border-carbon-800 shadow-xl">
            <h3 class="text-dorado font-black uppercase tracking-widest text-xs mb-4">Leyenda</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-carbon-800 border border-carbon-700"></div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Laboral</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-red-900/20 border border-red-500/30"></div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Inhábil (Sáb/Dom)</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-blue-500 border border-blue-500/30"></div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Día Festivo</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-[#7d7d7d]"></div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Ocupado (Vacaciones)</span>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="bg-grisCarbon p-6 rounded-[2rem] border border-carbon-800 shadow-xl">
            <h3 class="text-dorado font-black uppercase tracking-widest text-xs mb-4">Acciones Admin</h3>
            <a href="{{ route('holidays.index') }}" class="block w-full text-center bg-carbon-800 hover:bg-carbon-700 text-white font-black py-3 rounded-2xl transition-all uppercase tracking-widest text-[10px] border border-carbon-700">
                Gestionar Festivos
            </a>
        </div>
        @endif
    </div>

    <!-- Calendario -->
    <div class="lg:col-span-3 bg-grisCarbon p-8 rounded-[2rem] border border-carbon-800 shadow-2xl relative overflow-hidden">
        <div id="calendar" class="text-white relative z-10"></div>
        <!-- Decoración -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-dorado/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
    </div>
</div>

<style>
    /* FullCalendar Custom Styles */
    .fc { --fc-border-color: #282828; }
    .fc-toolbar-title { font-size: 1.5rem !important; font-weight: 900 !important; color: #d4a017 !important; text-transform: uppercase; letter-spacing: -0.05em; }
    .fc-button-primary { background-color: #141414 !important; border: 1px solid #3c3c3c !important; border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase; font-size: 0.65rem !important; letter-spacing: 0.2em; padding: 10px 20px !important; transition: all 0.4s !important; }
    .fc-button-primary:hover { background-color: #d4a017 !important; border-color: #d4a017 !important; color: black !important; }
    .fc-button-active { background-color: #d4a017 !important; color: black !important; border-color: #d4a017 !important; }
    
    .fc-daygrid-day-number { font-weight: 900; opacity: 0.4; padding: 10px !important; font-size: 1rem; }
    .fc-day-today .fc-daygrid-day-number { opacity: 1; color: #d4a017; }
    
    .fc-event { border: none !important; border-radius: 6px !important; padding: 2px 5px !important; font-size: 10px !important; font-weight: 800 !important; text-transform: uppercase; }
    
    .fc-daygrid-bg-event { opacity: 1 !important; }
    
    /* Tooltip */
    .tippy-box[data-theme~='carbon'] {
        background-color: #141414;
        color: #d4a017;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 0.1em;
        border: 1px solid #d4a017;
        border-radius: 10px;
        padding: 5px;
    }
</style>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listMonth'
        },
        firstDay: 1,
        events: "{{ route('vacations.calendar.data') }}",
        
        eventDidMount: function(info) {
            let content = info.event.title;
            if (info.event.extendedProps.type === 'vacacion') {
                content = `Usuario: ${info.event.extendedProps.user}`;
            } else if (info.event.extendedProps.type === 'festivo') {
                content = `Festivo: ${info.event.extendedProps.description}`;
            }

            tippy(info.el, {
                content: content,
                theme: 'carbon',
                animation: 'shift-away',
            });
        }
    });

    calendar.render();
});
</script>
@endsection
