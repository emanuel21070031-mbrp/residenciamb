@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-4xl font-black text-dorado uppercase tracking-tighter">Agenda Cultural</h1>
        <p class="text-carbon-400 text-xs mt-1 uppercase tracking-[0.3em] font-bold italic">Arte • Música • Teatro • Talleres</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <button onclick="openModal()" class="bg-dorado hover:bg-yellow-600 text-black font-black py-3 px-8 rounded-full transition-all hover:scale-105 active:scale-95 uppercase tracking-widest text-xs shadow-[0_0_20px_rgba(212,160,23,0.3)] flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
            Nueva Actividad
        </button>
    @endif
</div>

<!-- Filtros por Categoría -->
<div class="mb-6 flex flex-wrap gap-2">
    <button onclick="filterCategory('all')" class="cat-filter active px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-dorado">Todos</button>
    <button onclick="filterCategory('Conferencia')" class="cat-filter px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-blue-500" style="--hover-color: #3b82f6;">Conferencias</button>
    <button onclick="filterCategory('Seminario')" class="cat-filter px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-purple-500" style="--hover-color: #a855f7;">Seminarios</button>
    <button onclick="filterCategory('Taller Informativo')" class="cat-filter px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-orange-500" style="--hover-color: #f97316;">Talleres Inf.</button>
    <button onclick="filterCategory('Actividad Comunitaria')" class="cat-filter px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-green-500" style="--hover-color: #22c55e;">A. Comunitaria</button>
    <button onclick="filterCategory('Jornada de Vacunación')" class="cat-filter px-4 py-1.5 rounded-full border border-carbon-700 text-[10px] font-bold uppercase tracking-widest transition-all hover:border-red-500" style="--hover-color: #ef4444;">Vacunación</button>
</div>

<div class="bg-grisCarbon p-8 rounded-[2rem] border border-carbon-800 shadow-[0_20px_50px_rgba(0,0,0,0.5)] overflow-hidden relative">
    <div id="calendar" class="text-white relative z-10"></div>
    <!-- Decoración Artística de Fondo -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-dorado/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl -ml-32 -mb-32"></div>
</div>

<!-- Modal Principal (Gestión Admin) -->
<div id="modalEvent" class="fixed inset-0 bg-black/90 z-50 hidden flex items-center justify-center p-4 backdrop-blur-md">
    <div class="bg-carbon-900 border border-carbon-700 rounded-[2.5rem] w-full max-w-lg shadow-[0_0_100px_rgba(0,0,0,0.8)] overflow-hidden">
        <div class="p-8 pb-0 flex justify-between items-start">
            <div>
                <span class="text-dorado font-black text-[10px] uppercase tracking-[0.3em]">Cultura & Arte</span>
                <h3 id="modalTitle" class="text-white font-black uppercase tracking-tighter text-3xl mt-1">Actividad</h3>
            </div>
            <button onclick="closeModal()" class="text-carbon-500 hover:text-white transition-transform hover:rotate-90">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="eventForm" class="p-8 space-y-5">
            <input type="hidden" id="eventId">
            
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Título de la Actividad</label>
                    <input type="text" id="titulo" required class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all">
                </div>
                
                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Categoría</label>
                    <select id="categoria" required class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all appearance-none" onchange="updateColorByCategory()">
                        <option value="Conferencia">Conferencia</option>
                        <option value="Seminario">Seminario</option>
                        <option value="Taller Informativo">Taller Informativo</option>
                        <option value="Actividad Comunitaria">Actividad Comunitaria</option>
                        <option value="Jornada de Vacunación">Jornada de Vacunación</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Ubicación / Lugar</label>
                    <input type="text" id="ubicacion" placeholder="Ej: Auditorio Principal" class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all">
                </div>
            </div>

            <div>
                <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Descripción / Notas</label>
                <textarea id="descripcion" rows="3" class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Inicio</label>
                    <input type="datetime-local" id="inicio" required class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all">
                </div>
                <div>
                    <label class="block text-[10px] text-carbon-500 uppercase tracking-widest mb-2 font-bold">Fin</label>
                    <input type="datetime-local" id="fin" required class="w-full bg-carbon-800 border border-carbon-700 rounded-2xl p-4 text-white focus:outline-none focus:border-dorado transition-all">
                </div>
            </div>

            <div class="hidden">
                <input type="color" id="color" value="#d4a017">
            </div>

            <div class="pt-6 flex gap-3">
                <button type="submit" class="flex-grow bg-dorado hover:bg-yellow-600 text-black font-black py-4 rounded-2xl transition-all uppercase tracking-widest text-xs shadow-lg">Guardar Registro</button>
                <button type="button" id="btnDelete" onclick="deleteEvent()" class="bg-red-900/20 hover:bg-red-900/40 text-red-500 px-6 rounded-2xl transition-all hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Visualización (Para Usuarios No Admin) -->
<div id="modalView" class="fixed inset-0 bg-black/90 z-50 hidden flex items-center justify-center p-4 backdrop-blur-md">
    <div class="bg-carbon-900 border border-carbon-700 rounded-[2.5rem] w-full max-w-md shadow-2xl overflow-hidden">
        <div id="viewHeader" class="p-8 h-32 flex flex-col justify-end relative">
            <button onclick="closeViewModal()" class="absolute top-6 right-6 text-white/50 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <span id="viewCat" class="text-[10px] font-black uppercase tracking-[0.4em] text-white/80">Categoría</span>
            <h3 id="viewTitle" class="text-white font-black uppercase tracking-tighter text-3xl mt-1">Título</h3>
        </div>
        <div class="p-8 space-y-6">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-carbon-800 flex items-center justify-center shrink-0 border border-carbon-700">
                    <svg class="w-5 h-5 text-dorado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <span class="block text-[10px] text-carbon-500 uppercase font-bold tracking-widest">Horario</span>
                    <p id="viewTime" class="text-white font-medium"></p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-carbon-800 flex items-center justify-center shrink-0 border border-carbon-700">
                    <svg class="w-5 h-5 text-dorado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <span class="block text-[10px] text-carbon-500 uppercase font-bold tracking-widest">Ubicación</span>
                    <p id="viewLocation" class="text-white font-medium italic"></p>
                </div>
            </div>
            <div class="bg-carbon-800/50 p-6 rounded-3xl border border-carbon-700/50">
                <span class="block text-[10px] text-carbon-500 uppercase font-bold tracking-widest mb-2">Sobre el evento</span>
                <p id="viewDesc" class="text-gray-300 text-sm leading-relaxed"></p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos Artísticos de FullCalendar */
    .fc { --fc-border-color: #282828; }
    .fc-toolbar-title { font-size: 2rem !important; font-weight: 900 !important; color: #d4a017 !important; text-transform: uppercase; letter-spacing: -0.05em; font-family: 'Doulos SIL', serif; }
    .fc-button-primary { background-color: #141414 !important; border: 1px solid #3c3c3c !important; border-radius: 12px !important; font-weight: 800 !important; text-transform: uppercase; font-size: 0.65rem !important; letter-spacing: 0.2em; padding: 10px 20px !important; transition: all 0.4s !important; }
    .fc-button-primary:hover { background-color: #d4a017 !important; border-color: #d4a017 !important; color: black !important; box-shadow: 0 0 20px rgba(212,160,23,0.3); }
    .fc-button-active { background-color: #d4a017 !important; color: black !important; border-color: #d4a017 !important; }
    
    .fc-daygrid-day { transition: background 0.3s; }
    .fc-day-today { background: rgba(212, 160, 23, 0.05) !important; }
    .fc-daygrid-day-number { font-weight: 900; opacity: 0.3; padding: 15px !important; font-size: 1.2rem; }
    .fc-day-today .fc-daygrid-day-number { opacity: 1; color: #d4a017; }
    
    .fc-event { border: none !important; border-radius: 8px !important; padding: 4px 8px !important; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: transform 0.3s !important; }
    .fc-event:hover { transform: translateY(-3px) scale(1.02); z-index: 50; }
    .fc-event-title { font-weight: 800 !important; text-transform: uppercase; font-size: 10px !important; letter-spacing: 0.05em; }
    .fc-event-time { font-weight: 900; font-size: 9px; opacity: 0.8; margin-right: 5px; }

    .cat-filter.active { background-color: #d4a017; color: black; border-color: #d4a017; box-shadow: 0 0 15px rgba(212,160,23,0.4); }

    /* Animaciones Custom */
    @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    #modalEvent > div, #modalView > div { animation: fadeInScale 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
</style>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
    const calendarEl = document.getElementById('calendar');
    
    const categoryColors = {
        'Conferencia': '#3b82f6',
        'Seminario': '#a855f7',
        'Taller Informativo': '#f97316',
        'Actividad Comunitaria': '#22c55e',
        'Jornada de Vacunación': '#ef4444',
        'Otro': '#d4a017'
    };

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
        events: "{{ route('activities.events') }}",
        editable: isAdmin,
        selectable: isAdmin,
        displayEventTime: true,
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
        
        select: function(info) {
            if (!isAdmin) return;
            openModal(null, info.startStr, info.endStr);
        },

        eventClick: function(info) {
            if (isAdmin) {
                openModal(info.event);
            } else {
                openViewModal(info.event);
            }
        },

        eventDrop: function(info) { updateEventTimes(info.event); },
        eventResize: function(info) { updateEventTimes(info.event); },

        eventClassNames: function(arg) {
            return ['cat-' + arg.event.extendedProps.category];
        }
    });

    calendar.render();

    window.filterCategory = function(cat) {
        document.querySelectorAll('.cat-filter').forEach(btn => btn.classList.remove('active'));
        if (event) event.target.classList.add('active');

        const events = calendar.getEvents();
        events.forEach(event => {
            if (cat === 'all' || event.extendedProps.category === cat) {
                event.setProp('display', 'auto');
            } else {
                event.setProp('display', 'none');
            }
        });
    }

    // Lógica para Admin
    @if(auth()->user()->role === 'admin')
    const modal = document.getElementById('modalEvent');
    const form = document.getElementById('eventForm');

    window.openModal = function(event = null, start = null, end = null) {
        document.getElementById('eventId').value = event ? event.id : '';
        document.getElementById('titulo').value = event ? event.title : '';
        document.getElementById('categoria').value = event ? (event.extendedProps.category || 'Otro') : 'Otro';
        document.getElementById('ubicacion').value = event ? (event.extendedProps.location || '') : '';
        document.getElementById('descripcion').value = event ? (event.extendedProps.description || '') : '';
        
        let startVal = event ? formatDate(event.start) : (start ? (start.includes('T') ? start.substring(0,16) : start+'T09:00') : '');
        let endVal = event ? formatDate(event.end || event.start) : (end ? (end.includes('T') ? end.substring(0,16) : (start ? start+'T10:00' : '')) : '');
        
        document.getElementById('inicio').value = startVal;
        document.getElementById('fin').value = endVal;
        document.getElementById('color').value = event ? event.backgroundColor : (categoryColors[document.getElementById('categoria').value] || '#d4a017');
        
        document.getElementById('modalTitle').innerText = event ? 'Editar Actividad' : 'Nueva Actividad';
        document.getElementById('btnDelete').classList.toggle('hidden', !event);
        modal.classList.remove('hidden');
    }

    window.updateColorByCategory = function() {
        const cat = document.getElementById('categoria').value;
        document.getElementById('color').value = categoryColors[cat] || '#d4a017';
    }

    window.closeModal = function() { modal.classList.add('hidden'); }

    form.onsubmit = async function(e) {
        e.preventDefault();
        const id = document.getElementById('eventId').value;
        const method = id ? 'PUT' : 'POST';
        
        const data = {
            titulo: document.getElementById('titulo').value,
            categoria: document.getElementById('categoria').value,
            ubicacion: document.getElementById('ubicacion').value,
            descripcion: document.getElementById('descripcion').value,
            inicio: document.getElementById('inicio').value,
            fin: document.getElementById('fin').value,
            color: document.getElementById('color').value,
            _token: "{{ csrf_token() }}",
            _method: method
        };

        const response = await fetch(id ? `/activities/${id}` : '/activities', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            calendar.refetchEvents();
            closeModal();
        }
    }

    window.deleteEvent = async function() {
        if (!confirm('¿Eliminar actividad cultural?')) return;
        const id = document.getElementById('eventId').value;
        const response = await fetch(`/activities/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }
        });
        if (response.ok) { calendar.refetchEvents(); closeModal(); }
    }

    function updateEventTimes(event) {
        const data = {
            titulo: event.title,
            categoria: event.extendedProps.category,
            inicio: formatDate(event.start),
            fin: formatDate(event.end || event.start),
            _method: 'PUT',
            _token: "{{ csrf_token() }}"
        };
        fetch(`/activities/${event.id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            body: JSON.stringify(data)
        });
    }
    @endif

    // Lógica para Visualización
    window.openViewModal = function(event) {
        const modal = document.getElementById('modalView');
        const header = document.getElementById('viewHeader');
        const color = event.backgroundColor;
        
        header.style.backgroundColor = color;
        document.getElementById('viewCat').innerText = event.extendedProps.category;
        document.getElementById('viewTitle').innerText = event.title;
        document.getElementById('viewDesc').innerText = event.extendedProps.description || 'Sin descripción adicional.';
        document.getElementById('viewLocation').innerText = event.extendedProps.location || 'Por definir';
        
        const start = event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        const end = event.end ? event.end.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : '';
        document.getElementById('viewTime').innerText = `${start} ${end ? ' - ' + end : ''}`;
        
        modal.classList.remove('hidden');
    }

    window.closeViewModal = function() { document.getElementById('modalView').classList.add('hidden'); }

    function formatDate(date) {
        if (!date) return '';
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }
});
</script>
@endsection
