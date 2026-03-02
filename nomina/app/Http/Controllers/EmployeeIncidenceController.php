<?php

namespace App\Http\Controllers;

use App\Models\EmployeeIncidence;
use App\Models\Employee;
use App\Models\Incidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeIncidenceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();
        
        $inicio_hora = \App\Models\Setting::getValue('incidencia_inicio', '09:00');
        $fin_hora = \App\Models\Setting::getValue('incidencia_fin', '11:00');
        
        $is_open = ($now->format('H:i') >= $inicio_hora && $now->format('H:i') < $fin_hora);

        if ($user->role === 'admin') {
            // Admin ve todo para gestión
            $incidences = EmployeeIncidence::with(['employee', 'incidence', 'user'])->orderBy('fecha', 'desc')->get();
            $employees = Employee::all();
        } else {
            // Usuario normal ve SOLO los registros que él mismo o su departamento hizo HOY para confirmación
            // Excluyendo registros vinculados a administradores
            $incidences = EmployeeIncidence::where('fecha', $now->format('Y-m-d'))
                ->whereHas('employee', function($q) use ($user) {
                    $q->where('departamento_id', $user->departamento_id)
                      ->where(function($sq) {
                          $sq->whereDoesntHave('user')
                             ->orWhereHas('user', function($u) {
                                 $u->where('role', '!=', 'admin');
                             });
                      });
                })->with(['employee', 'incidence', 'user'])->get();
            
            $employees = Employee::where('departamento_id', $user->departamento_id)
                ->where(function($q) {
                    $q->whereDoesntHave('user')
                      ->orWhereHas('user', function($u) {
                          $u->where('role', '!=', 'admin');
                      });
                })->get();
        }

        $types = Incidence::all();

        return view('employee_incidences.index', compact('incidences', 'employees', 'types', 'is_open'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $now = Carbon::now();

        $inicio_hora = \App\Models\Setting::getValue('incidencia_inicio', '09:00');
        $fin_hora = \App\Models\Setting::getValue('incidencia_fin', '11:00');

        // Restricción de horario para usuarios normales
        if ($user->role !== 'admin' && ($now->format('H:i') < $inicio_hora || $now->format('H:i') >= $fin_hora)) {
            return redirect()->route('employee-incidences.index')->with('error', 'El horario de registro (' . $inicio_hora . ' - ' . $fin_hora . ') ha finalizado.');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'incidence_id' => 'required|exists:incidences,id',
            'fecha' => 'required|date',
            'observaciones' => 'nullable|string',
        ]);

        // Verificar que el empleado pertenezca al departamento del usuario si no es admin
        if ($user->role !== 'admin') {
            $emp = Employee::find($validated['employee_id']);
            if ($emp->departamento_id !== $user->departamento_id) {
                return redirect()->route('employee-incidences.index')->with('error', 'No puedes registrar incidencias para empleados de otro departamento.');
            }
        }

        $validated['user_id'] = $user->id;

        try {
            EmployeeIncidence::create($validated);
            return redirect()->route('employee-incidences.index')->with('success', 'Incidencia registrada correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('employee-incidences.index')->with('error', 'El empleado ya tiene una incidencia registrada para esta fecha.');
        }
    }

    public function edit(EmployeeIncidence $employeeIncidence)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employee-incidences.index')->with('error', 'Solo el administrador puede editar incidencias.');
        }
        $employees = Employee::all();
        $types = Incidence::all();
        return view('employee_incidences.edit', compact('employeeIncidence', 'employees', 'types'));
    }

    public function update(Request $request, EmployeeIncidence $employeeIncidence)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employee-incidences.index')->with('error', 'Solo el administrador puede modificar incidencias.');
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'incidence_id' => 'required|exists:incidences,id',
            'fecha' => 'required|date',
            'observaciones' => 'nullable|string',
        ]);

        $employeeIncidence->update($validated);
        return redirect()->route('employee-incidences.index')->with('success', 'Incidencia actualizada correctamente.');
    }

    public function destroy(EmployeeIncidence $employeeIncidence)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employee-incidences.index')->with('error', 'Solo el administrador puede eliminar incidencias.');
        }

        $employeeIncidence->delete();
        return redirect()->route('employee-incidences.index')->with('success', 'Incidencia eliminada.');
    }
}
