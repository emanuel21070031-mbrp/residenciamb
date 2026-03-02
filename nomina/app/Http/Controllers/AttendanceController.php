<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Period;
use App\Models\Incidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ...
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'codigo' => 'required|exists:incidences,codigo',
            'empleado_id' => 'nullable|exists:employees,id', // Admin can provide, User cannot
        ]);

        $user = Auth::user();
        $employeeId = null;

        if ($user->role === 'admin') {
            $employeeId = $validated['empleado_id'];
            if (!$employeeId) {
                return back()->withErrors(['empleado_id' => 'Employee ID required for admin.']);
            }
        } else {
            $employeeId = $user->employee->id ?? null;
            if (!$employeeId) {
                return back()->withErrors(['error' => 'No employee profile found.']);
            }
        }

        // Find Period
        $period = Period::where('fecha_inicio', '<=', $validated['fecha'])
                        ->where('fecha_fin', '>=', $validated['fecha'])
                        ->where('estado', 'abierto')
                        ->first();

        if (!$period) {
            return back()->withErrors(['fecha' => 'No open period found for this date.']);
        }

        Attendance::updateOrCreate(
            [
                'empleado_id' => $employeeId,
                'fecha' => $validated['fecha'],
            ],
            [
                'periodo_id' => $period->id,
                'codigo' => $validated['codigo'],
            ]
        );

        return back()->with('success', 'Asistencia registrada correctamente.');
    }

    // ... other methods
}
