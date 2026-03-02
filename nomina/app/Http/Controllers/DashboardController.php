<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Period;
use App\Models\Vacacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::where('activo', true)->count();
        $activeDepartments = Department::count();
        $pendingVacations = Vacacion::where('estado', 'pendiente')->count();
        
        $currentPeriod = Period::where('estado', 'abierto')
            ->where('fecha_inicio', '<=', now())
            ->where('fecha_fin', '>=', now())
            ->first();

        // Distribución de empleados por departamento para el gráfico
        $employeesByDepartment = DB::table('employees')
            ->join('departments', 'employees.departamento_id', '=', 'departments.id')
            ->where('employees.activo', true)
            ->select('departments.nombre', DB::raw('count(*) as total'))
            ->groupBy('departments.nombre')
            ->get();

        // Basic stats
        return view('dashboard', compact(
            'totalEmployees',
            'activeDepartments',
            'pendingVacations',
            'currentPeriod',
            'employeesByDepartment'
        ));
    }
}
