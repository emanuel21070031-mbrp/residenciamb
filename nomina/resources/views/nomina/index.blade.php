@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-3xl font-bold text-gray-100">Cálculo de Nómina</h2>
    <form action="{{ route('nomina.index') }}" method="GET" class="flex space-x-2">
        <select name="period_id" onchange="this.form.submit()" class="bg-gray-700 border border-gray-600 text-white rounded px-3 py-2">
            @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ (isset($selectedPeriod) && $selectedPeriod->id == $period->id) ? 'selected' : '' }}>
                    {{ $period->nombre }} ({{ $period->fecha_inicio->format('d M') }} - {{ $period->fecha_fin->format('d M') }})
                </option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded">
            Cargar
        </button>
    </form>
</div>

@if($selectedPeriod)
    <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden border border-gray-700">
        <div class="p-4 border-b border-gray-700 flex justify-between">
            <h3 class="text-xl font-bold text-blue-400">Periodo: {{ $selectedPeriod->nombre }}</h3>
            <span class="px-2 py-1 rounded text-xs uppercase font-bold {{ $selectedPeriod->isOpen() ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                {{ $selectedPeriod->estado }}
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-gray-700 text-gray-200 uppercase font-bold">
                    <tr>
                        <th class="px-4 py-3">Empleado</th>
                        <th class="px-4 py-3">Puesto / Dept</th>
                        <th class="px-4 py-3 text-right">Salario Base</th>
                        <th class="px-4 py-3">Percepciones</th>
                        <th class="px-4 py-3">Deducciones</th>
                        <th class="px-4 py-3 text-right">Neto a Pagar</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="px-4 py-3 text-center">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($payroll as $row)
                        <tr class="hover:bg-gray-750 transition">
                            <td class="px-4 py-3 font-medium text-white">{{ $row['employee']->nombre }}</td>
                            <td class="px-4 py-3">
                                {{ $row['employee']->puesto }}<br>
                                <span class="text-xs text-gray-500">{{ $row['employee']->department->nombre }}</span>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-300">
                                ${{ number_format($row['base_salary'], 2) }}
                            </td>
                            <td class="px-4 py-3">
                                @if(count($row['perceptions']) > 0)
                                    <ul class="text-xs space-y-1 text-green-400">
                                        @foreach($row['perceptions'] as $p)
                                            <li class="flex justify-between">
                                                <span>{{ $p['description'] }} (x{{ $p['count'] }})</span>
                                                <span>${{ number_format($p['amount'], 2) }}</span>
                                            </li>
                                        @endforeach
                                        <li class="border-t border-gray-600 pt-1 font-bold flex justify-between">
                                            <span>Total</span>
                                            <span>${{ number_format($row['total_perceptions'], 2) }}</span>
                                        </li>
                                    </ul>
                                @else
                                    <span class="text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if(count($row['deductions']) > 0)
                                    <ul class="text-xs space-y-1 text-red-400">
                                        @foreach($row['deductions'] as $d)
                                            <li class="flex justify-between">
                                                <span>{{ $d['description'] }} (x{{ $d['count'] }})</span>
                                                <span>${{ number_format($d['amount'], 2) }}</span>
                                            </li>
                                        @endforeach
                                        <li class="border-t border-gray-600 pt-1 font-bold flex justify-between">
                                            <span>Total</span>
                                            <span>${{ number_format($row['total_deductions'], 2) }}</span>
                                        </li>
                                    </ul>
                                @else
                                    <span class="text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-blue-300 text-lg">
                                ${{ number_format($row['net_pay'], 2) }}
                            </td>
                            @if(auth()->user()->role === 'admin')
                                <td class="px-4 py-3 text-center">
                                    <div class="flex flex-col space-y-1">
                                        <a href="{{ route('employees.edit', $row['employee']) }}" class="text-[10px] uppercase font-bold text-dorado hover:text-yellow-600 transition tracking-tighter">
                                            Ajustar Sueldo
                                        </a>
                                        <a href="{{ route('finiquitos.create', $row['employee']) }}" class="text-[10px] uppercase font-bold text-red-400 hover:text-red-300 transition tracking-tighter">
                                            Finiquito
                                        </a>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                No hay datos de nómina para este periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="text-center py-12 text-gray-500">
        <p class="text-xl">Seleccione un periodo para ver la nómina.</p>
    </div>
@endif
@endsection
