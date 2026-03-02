<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\DiaFestivo;
use App\Models\Department;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;

class VacacionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $vacaciones = Vacacion::with(['user', 'department'])->latest()->get();
        } else {
            $vacaciones = Vacacion::where('user_id', $user->id)
                ->orWhere(function($q) use ($user) {
                    $q->where('departamento_id', $user->departamento_id)
                      ->where('estado', 'pendiente');
                })
                ->with(['user', 'department'])->latest()->get();
        }

        return view('vacations.index', compact('vacaciones'));
    }

    public function create()
    {
        return view('vacations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        $user = Auth::user();
        $start = Carbon::parse($validated['fecha_inicio']);
        $end = Carbon::parse($validated['fecha_fin']);

        // 1. Validar que no incluya días ya ocupados por vacaciones aprobadas en su departamento
        $overlaps = Vacacion::where('departamento_id', $user->departamento_id)
            ->where('estado', 'aprobada')
            ->where(function($q) use ($start, $end) {
                $q->whereBetween('fecha_inicio', [$start, $end])
                  ->orWhereBetween('fecha_fin', [$start, $end])
                  ->orWhere(function($sub) use ($start, $end) {
                      $sub->where('fecha_inicio', '<=', $start)
                          ->where('fecha_fin', '>=', $end);
                  });
            })
            ->exists();

        if ($overlaps) {
            return back()->withErrors(['fecha_inicio' => 'El rango solicitado coincide con vacaciones aprobadas en tu departamento.']);
        }

        // 2. Calcular días hábiles
        $dias_festivos = DiaFestivo::whereBetween('fecha', [$start, $end])->pluck('fecha')->toArray();
        $period = CarbonPeriod::create($start, $end);
        $dias_solicitados = 0;
        
        $festivos_descontables = Setting::getValue('festivos_descontables', '0') === '1';

        foreach ($period as $date) {
            // Excluir fines de semana
            if ($date->isWeekend()) {
                continue;
            }
            
            // Excluir festivos si aplica
            $is_festivo = false;
            foreach ($dias_festivos as $f) {
                if ($date->isSameDay(Carbon::parse($f))) {
                    $is_festivo = true;
                    break;
                }
            }

            if ($is_festivo && !$festivos_descontables) {
                continue;
            }

            $dias_solicitados++;
        }

        if ($dias_solicitados == 0) {
            return back()->withErrors(['fecha_inicio' => 'No hay días laborales en el rango seleccionado.']);
        }

        // 3. Validar saldo de vacaciones del empleado
        $employee = $user->employee;
        if (!$employee) {
             return back()->withErrors(['fecha_inicio' => 'No tienes un registro de empleado vinculado.']);
        }

        if ($employee->dias_vacaciones < $dias_solicitados) {
            return back()->withErrors(['fecha_inicio' => "No tienes suficientes días disponibles ($employee->dias_vacaciones días)."]);
        }

        // 4. Validar máximo de días por usuario (si aplica en configuración)
        $max_dias = Setting::getValue('max_vacation_days', 100);
        $dias_usados = Vacacion::where('user_id', $user->id)
            ->where('estado', 'aprobada')
            ->whereYear('fecha_inicio', $start->year)
            ->sum('dias_solicitados');

        if (($dias_usados + $dias_solicitados) > $max_dias) {
            return back()->withErrors(['fecha_inicio' => "Has excedido el máximo de días permitidos ($max_dias). Días usados este año: $dias_usados."]);
        }

        Vacacion::create([
            'user_id' => $user->id,
            'departamento_id' => $user->departamento_id,
            'fecha_inicio' => $start,
            'fecha_fin' => $end,
            'dias_solicitados' => $dias_solicitados,
            'estado' => 'pendiente',
            'observaciones' => $validated['observaciones'],
        ]);

        return redirect()->route('vacations.index')->with('success', 'Solicitud de vacaciones enviada correctamente.');
    }

    public function approve(Vacacion $vacacion)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($vacacion->estado === 'aprobada') {
            return back()->with('error', 'Esta solicitud ya está aprobada.');
        }

        $employee = $vacacion->user->employee;
        if (!$employee) {
            return back()->with('error', 'El usuario no tiene un registro de empleado vinculado.');
        }

        if ($employee->dias_vacaciones < $vacacion->dias_solicitados) {
            return back()->with('error', 'El empleado no tiene suficientes días de vacaciones disponibles.');
        }

        // Descontar días
        $employee->decrement('dias_vacaciones', $vacacion->dias_solicitados);

        $vacacion->update([
            'estado' => 'aprobada',
            'aprobado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Vacaciones aprobadas y descontadas del saldo.');
    }

    public function reject(Vacacion $vacacion)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $vacacion->update([
            'estado' => 'rechazada',
            'aprobado_por' => Auth::id(),
        ]);

        return back()->with('success', 'Vacaciones rechazadas.');
    }

    public function show(Vacacion $vacation)
    {
        return view('vacations.show', ['vacacion' => $vacation]);
    }

    public function edit(Vacacion $vacation)
    {
        if ($vacation->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden editar solicitudes pendientes.');
        }
        return view('vacations.edit', ['vacacion' => $vacation]);
    }

    public function update(Request $request, Vacacion $vacation)
    {
        if ($vacation->estado !== 'pendiente') {
            return back()->with('error', 'Solo se pueden actualizar solicitudes pendientes.');
        }

        $validated = $request->validate([
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        $vacation->update($validated);

        return redirect()->route('vacations.index')->with('success', 'Solicitud actualizada.');
    }

    public function destroy(Vacacion $vacation)
    {
        if (Auth::user()->role !== 'admin' && $vacation->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($vacation->estado !== 'pendiente') {
             return back()->with('error', 'Solo se pueden eliminar solicitudes pendientes.');
        }

        $vacation->delete();
        return redirect()->route('vacations.index')->with('success', 'Solicitud eliminada.');
    }
}
