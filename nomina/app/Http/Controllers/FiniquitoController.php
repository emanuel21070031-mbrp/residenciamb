<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class FiniquitoController extends Controller
{
    public function index()
    {
        $employees = Employee::where('activo', true)->with('department')->get();
        return view('finiquitos.index', compact('employees'));
    }

    public function create(Employee $employee)
    {
        return view('finiquitos.create', compact('employee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'fecha_salida' => 'required|date',
            'motivo' => 'required|string',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        
        // Simular cálculo y desactivar empleado
        $employee->update(['activo' => false]);

        return redirect()->route('employees.index')->with('success', 'Finiquito procesado y empleado dado de baja.');
    }
}
