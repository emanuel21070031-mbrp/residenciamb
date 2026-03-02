@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-md">
        <h3 class="text-gray-400 text-sm font-medium uppercase">Total Empleados</h3>
        <p class="text-3xl font-bold text-blue-400 mt-2">{{ $totalEmployees }}</p>
    </div>
    <!-- Card 2 -->
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-md">
        <h3 class="text-gray-400 text-sm font-medium uppercase">Deptos Activos</h3>
        <p class="text-3xl font-bold text-green-400 mt-2">{{ $activeDepartments }}</p>
    </div>
    <!-- Card 3 -->
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-md">
        <h3 class="text-gray-400 text-sm font-medium uppercase">Vacaciones Pendientes</h3>
        <p class="text-3xl font-bold text-yellow-400 mt-2">{{ $pendingVacations }}</p>
    </div>
    <!-- Card 4 -->
    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-md">
        <h3 class="text-gray-400 text-sm font-medium uppercase">Periodo Actual</h3>
        @if($currentPeriod)
            <p class="text-xl font-bold text-purple-400 mt-2">{{ $currentPeriod->nombre }}</p>
            <span class="text-xs text-gray-500">{{ $currentPeriod->fecha_inicio->format('d M') }} - {{ $currentPeriod->fecha_fin->format('d M') }}</span>
        @else
            <p class="text-xl font-bold text-red-400 mt-2">Ninguno</p>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Chart Section -->
    <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-xl">
        <h3 class="text-xl font-black mb-6 text-dorado border-b border-gray-700 pb-4 uppercase tracking-tighter">Distribución por Departamento</h3>
        <div class="relative h-64">
            <canvas id="deptChart"></canvas>
        </div>
    </div>

    <!-- Info Section (Opcional, para balancear el layout) -->
    <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-xl flex flex-col justify-center">
        <div class="text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-dorado opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <h4 class="text-lg font-bold text-white mb-2 uppercase">Resumen de Plantilla</h4>
            <p class="text-gray-400 text-sm italic">"Visualiza el balance de tu fuerza de trabajo entre los distintos departamentos operativos."</p>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('deptChart').getContext('2d');
        const data = {
            labels: {!! json_encode($employeesByDepartment->pluck('nombre')) !!},
            datasets: [{
                label: 'Empleados',
                data: {!! json_encode($employeesByDepartment->pluck('total')) !!},
                backgroundColor: [
                    '#d4a017', // Dorado
                    '#595959', // Carbon 500
                    '#adadad', // Carbon 300
                    '#282828', // Carbon 800
                    '#7d7d7d', // Carbon 400
                    '#141414'  // Carbon 900
                ],
                borderColor: '#3c3c3c',
                borderWidth: 1
            }]
        };

        new Chart(ctx, {
            type: 'doughnut',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: '#c4c4c4',
                            font: {
                                family: 'Montserrat',
                                size: 10
                            },
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed !== null) {
                                    label += context.parsed + ' empleados';
                                }
                                return label;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endpush
@endsection
