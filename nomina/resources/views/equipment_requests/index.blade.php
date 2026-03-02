@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-black uppercase tracking-tighter">Solicitudes de Equipo</h1>
        <p class="text-gray-400 text-sm mt-1">Gestión de material para el departamento de Sistemas.</p>
    </div>
</div>

<div class="bg-gray-800 rounded-2xl border border-gray-700 shadow-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-900/50 border-b border-gray-700">
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Empleado</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Material</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Estado</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Fecha Solicitud</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/50 text-sm">
                @forelse($requests as $request)
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-white">{{ $request->employee->nombre }}</div>
                            <div class="text-[10px] text-gray-500 uppercase">{{ $request->employee->department->nombre }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <ul class="list-disc list-inside text-xs text-gray-300">
                                @foreach($request->material_list as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4">
                            @if($request->status === 'pending')
                                <span class="px-3 py-1 bg-yellow-900/20 text-yellow-400 rounded-full text-[10px] font-black uppercase border border-yellow-700/50">Pendiente</span>
                            @else
                                <span class="px-3 py-1 bg-green-900/20 text-green-400 rounded-full text-[10px] font-black uppercase border border-green-700/50">Aprobado</span>
                                <div class="text-[9px] text-gray-500 mt-1">{{ $request->approved_at->format('d/m/Y H:i') }}</div>
                                @if($request->comment)
                                    <div class="text-[10px] text-dorado mt-2 italic">"{{ $request->comment }}"</div>
                                @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-400">
                            {{ $request->requested_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $user = auth()->user();
                                $isJefe = $user->role === 'admin' || ($user->department && str_contains(strtolower($user->department->nombre), 'sistemas'));
                                $isOwner = $user->employee && $user->employee->id === $request->employee_id;
                            @endphp

                            @if($request->status === 'pending' && ($isJefe || $isOwner))
                                <form action="{{ route('equipment_requests.approve', $request) }}" method="POST" class="space-y-2">
                                    @csrf
                                    <textarea name="comment" placeholder="Agregar comentario..." class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2 text-[10px] text-white focus:border-dorado focus:ring-0" rows="2"></textarea>
                                    <button type="submit" class="w-full bg-dorado hover:bg-dorado/80 text-black font-black py-2 px-4 rounded-lg text-[10px] uppercase transition-all shadow-lg">
                                        {{ $isJefe && !$isOwner ? 'Aprobar Solicitud' : 'Confirmar Recepción' }}
                                    </button>
                                </form>
                            @elseif($request->status === 'approved')
                                <div class="flex items-center text-dorado font-black uppercase text-[10px] bg-dorado/10 px-3 py-2 rounded-lg border border-dorado/30">
                                    <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Solicitud Aprobada
                                </div>
                            @else
                                <span class="text-gray-500 italic text-[10px]">Esperando acción</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic uppercase text-[10px] tracking-widest">
                            No hay solicitudes de equipo registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
