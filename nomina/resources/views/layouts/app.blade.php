<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Nómina</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Doulos+SIL&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            /* Fuentes */
            --font-doulos: 'Doulos SIL', serif;
            --font-montserrat: 'Montserrat', sans-serif;

            /* Colores Carbon */
            --color-carbon-50: #f0f0f0;
            --color-carbon-100: #e7e7e7;
            --color-carbon-200: #c4c4c4;
            --color-carbon-300: #adadad;
            --color-carbon-400: #7d7d7d;
            --color-carbon-500: #595959;
            --color-carbon-600: #474747;
            --color-carbon-700: #3c3c3c;
            --color-carbon-800: #282828;
            --color-carbon-900: #141414;
            --color-carbon-950: #0a0a0a;

            /* Colores Personalizados */
            --color-carbon-text: #c4c4c4;
            --color-dorado: #d4a017;
            --color-gris-carbon-bg: #1a1a1a;
        }

        body {
            font-family: var(--font-montserrat);
            background-color: var(--color-carbon-950) !important;
            color: var(--color-carbon-text) !important;
        }

        h1, h2, h3, .font-doulos {
            font-family: var(--font-doulos);
            color: var(--color-dorado) !important;
        }

        .bg-gray-800, nav {
            background-color: var(--color-gris-carbon-bg) !important;
        }

        .text-blue-400, .text-xl.font-bold {
            color: var(--color-dorado) !important;
        }

        .text-gray-100, .text-gray-200, .text-gray-300, .text-white {
            color: var(--color-carbon-text) !important;
        }

        .bg-gray-700 { background-color: var(--color-carbon-800) !important; }
        .border-gray-700 { border-color: var(--color-carbon-700) !important; }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dorado: '#d4a017',
                        carbonText: '#c4c4c4',
                        grisCarbon: '#1a1a1a',
                        dark: {
                            900: '#0a0a0a',
                            800: '#141414',
                            700: '#282828',
                        },
                        carbon: {
                            50: '#f0f0f0',
                            100: '#e7e7e7',
                            200: '#c4c4c4',
                            300: '#adadad',
                            400: '#7d7d7d',
                            500: '#595959',
                            600: '#474747',
                            700: '#3c3c3c',
                            800: '#282828',
                            900: '#141414',
                            950: '#0a0a0a',
                        }
                    },
                    fontFamily: {
                        doulos: ['Doulos SIL', 'serif'],
                        montserrat: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-carbon-950 text-carbon-100 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Header -->
        <div class="lg:hidden bg-gray-800 border-b border-gray-700 p-4 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-dorado rounded flex items-center justify-center mr-2">
                    <span class="text-black font-black text-sm italic">NP</span>
                </div>
                <span class="text-lg font-black tracking-tighter text-dorado uppercase">NominaPro</span>
            </div>
            <button onclick="toggleSidebar()" class="text-gray-400 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-800 border-r border-gray-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
            <div class="p-6 flex flex-col h-full">
                <!-- Logo Area (Desktop) -->
                <div class="hidden lg:flex items-center mb-10">
                    <div class="w-10 h-10 bg-dorado rounded-lg flex items-center justify-center mr-3 shadow-lg shrink-0">
                        <span class="text-black font-black text-xl italic">NP</span>
                    </div>
                        <span class="text-2xl font-black tracking-tighter text-dorado uppercase">NominaPro</span>
                </div>

                <!-- Navigation Links -->
                <div class="flex-grow space-y-2 overflow-y-auto custom-scrollbar pr-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('dashboard') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('vacations.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('vacations.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Vacaciones
                    </a>
                    <a href="{{ route('employee-incidences.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('employee-incidences.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Pase de Lista
                    </a>
                    <a href="{{ route('employees.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('employees.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Personal y Empleados
                    </a>
                    <a href="{{ route('expedientes.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('expedientes.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9l-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Expedientes Digitales
                    </a>
                    <a href="{{ route('nomina.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('nomina.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Nómina
                    </a>

                    @php
                        $user = auth()->user();
                        // Solo mostramos Equipamiento si es Admin o si es un Jefe/Admin de Sistemas (identificado por depto y no ser empleado regular)
                        $isSistemasAuth = $user->department && str_contains(strtolower($user->department->nombre), 'sistemas');
                        $showEquipamiento = $user->role === 'admin' || ($isSistemasAuth && !$user->employee);
                    @endphp

                    @if($showEquipamiento)
                    <a href="{{ route('equipment_requests.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('equipment_requests.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                        Equipamiento
                    </a>
                    @endif

                    <div class="pt-4 pb-2">
                        <span class="px-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Comunicación</span>
                    </div>
                    <a href="{{ route('magazine.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('magazine.index') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4"></path></svg>
                        Revista Digital
                    </a>
                    <a href="{{ route('activities.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('activities.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Agenda Cultural
                    </a>
                    <a href="{{ route('reglamentos.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('reglamentos.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        Reglamento Interno
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <div class="pt-4 pb-2">
                            <span class="px-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Administración</span>
                        </div>
                        <a href="{{ route('departments.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('departments.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Departamentos
                        </a>
                        <a href="{{ route('department-heads.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('department-heads.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Jefes de Área
                        </a>
                        <a href="{{ route('periods.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('periods.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Periodos
                        </a>
                        <a href="{{ route('incidences.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('incidences.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Incidencias
                        </a>
                        <a href="{{ route('announcements.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('announcements.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.167H3.38a1.345 1.345 0 01-1.328-1.54l.654-4.145a1.345 1.345 0 011.328-1.54h1.74l2.147-6.167a1.76 1.76 0 013.417.592zM17.273 19.24a2.251 2.251 0 001.373-3.66 2.251 2.251 0 00-1.373-3.66 2.251 2.251 0 001.373-3.66"></path></svg>
                            Anuncios
                        </a>
                        <a href="{{ route('magazine.admin') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('magazine.admin') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4"></path></svg>
                            Administrar Revista
                        </a>
                        <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('settings.*') ? 'bg-dorado text-black' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Configuración
                        </a>
                    @endif
                </div>

                <!-- User Profile & Logout -->
                <div class="mt-auto border-t border-gray-700 pt-6">
                    <div class="flex items-center mb-4 px-2">
                        <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center mr-3 border border-dorado shrink-0">
                            <span class="text-[10px] font-bold text-dorado uppercase">{{ substr(auth()->user()->name, 0, 2) }}</span>
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] text-gray-500 uppercase">{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2 text-xs font-bold text-red-400 hover:bg-red-900/20 rounded-lg transition-all">
                            <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Sidebar Overlay (Mobile) -->
        <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"></div>

        <!-- Main Content Wrapper -->
        <div class="flex-grow flex flex-col min-h-screen w-full lg:pl-64 overflow-x-hidden">
            <!-- Page Content -->
            <main class="flex-grow p-4 md:p-8 lg:p-12">
                <div class="max-w-6xl mx-auto w-full">
                    @if(session('success'))
                        <div class="bg-green-800/30 text-green-100 p-4 rounded-xl mb-6 border border-green-600/50 shadow-lg backdrop-blur-sm">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-800/30 text-red-100 p-4 rounded-xl mb-6 border border-red-600/50 shadow-lg backdrop-blur-sm">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="bg-red-800/30 text-red-100 p-4 rounded-xl mb-6 border border-red-600/50 shadow-lg backdrop-blur-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="p-6 text-gray-500 text-[10px] uppercase tracking-widest font-bold text-center w-full">
                &copy; {{ date('Y') }} NominaPro System. Todos los derechos reservados.
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>

    <!-- Ventana Flotante de Anuncios -->
    @if(isset($latestAnnouncement))
    <div id="announcementBox" class="fixed bottom-6 right-6 z-50 max-w-lg w-full animate-bounce-subtle hidden">
        <div class="bg-gray-800 rounded-xl shadow-2xl overflow-hidden border-2
            @if($latestAnnouncement->priority == 'Alta') border-red-500
            @elseif($latestAnnouncement->priority == 'Media') border-yellow-500
            @else border-green-500 @endif">

            <!-- Barra de Título / Prioridad -->
            <div class="flex items-center justify-between px-6 py-3 @if($latestAnnouncement->priority == 'Alta') bg-red-600
                @elseif($latestAnnouncement->priority == 'Media') bg-yellow-600
                @else bg-green-600 @endif">
                <span class="text-white text-sm font-bold uppercase tracking-widest">
                    Comunicado: Prioridad {{ $latestAnnouncement->priority }}
                </span>
                <button onclick="closeAnnouncement()" class="text-white hover:text-gray-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                @if($latestAnnouncement->image_path)
                    <img src="{{ asset('storage/' . $latestAnnouncement->image_path) }}" alt="Anuncio" class="w-full h-64 object-cover rounded-lg mb-4 shadow-inner">
                @endif
                <h2 class="text-2xl font-extrabold mb-3 text-white">{{ $latestAnnouncement->title }}</h2>
                <div class="text-gray-300 text-base mb-4 leading-relaxed">
                    {!! nl2br(e($latestAnnouncement->content)) !!}
                </div>
                <div class="flex justify-end border-t border-gray-700 pt-4">
                    <button onclick="closeAnnouncement()" class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition uppercase text-xs tracking-widest">
                        Entendido / Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes bounce-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .animate-bounce-subtle {
            animation: bounce-subtle 2s infinite ease-in-out;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Siempre mostramos el anuncio al cargar la página
            document.getElementById('announcementBox').classList.remove('hidden');
        });

        function closeAnnouncement() {
            // Solo lo oculta visualmente en la página actual
            document.getElementById('announcementBox').style.display = 'none';
        }
    </script>
    @endif

    @stack('scripts')
</body>
</html>
