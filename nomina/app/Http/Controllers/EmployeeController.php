<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\EquipmentRequest;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $employees = Employee::with('department', 'user')->get();
        } else {
            // Usuarios solo ven empleados de su propio departamento que NO sean administradores
            $employees = Employee::where('departamento_id', $user->departamento_id)
                ->where(function($q) {
                    $q->whereDoesntHave('user')
                      ->orWhereHas('user', function($qu) {
                          $qu->where('role', '!=', 'admin');
                      });
                })
                ->with('department', 'user')->get();
        }
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $departments = Department::all();
            $users = User::whereDoesntHave('employee')->get();
        } else {
            $departments = Department::where('id', $user->departamento_id)->get();
            $users = User::where('departamento_id', $user->departamento_id)
                ->whereDoesntHave('employee')->get();
        }
        return view('employees.create', compact('departments', 'users'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'nombre' => 'required|string',
            'curp' => 'required|string|max:18|unique:employees,curp',
            'nss' => 'required|string|max:11|unique:employees,nss',
            'puesto' => 'required|string',
            'salario_diario' => 'required|numeric|min:0',
            'departamento_id' => 'required|exists:departments,id',
            'user_id' => 'nullable|exists:users,id|unique:employees,user_id',
            'rfc' => 'nullable|string|max:13|unique:employees,rfc',
            'clave_bancaria' => 'nullable|string|max:18|unique:employees,clave_bancaria',
        ], [
            'curp.unique' => 'El CURP ya está registrado para otro empleado.',
            'nss.unique' => 'El NSS ya está registrado para otro empleado.',
            'rfc.unique' => 'El RFC ya está registrado para otro empleado.',
            'clave_bancaria.unique' => 'La Clave Bancaria ya está registrada para otro empleado.',
            'user_id.unique' => 'Este usuario ya tiene un perfil de empleado asociado.',
        ]);

        // Si no es admin, forzar su propio departamento
        if ($user->role !== 'admin') {
            $validated['departamento_id'] = $user->departamento_id;
        }

        $validated['activo'] = true;

        $employee = Employee::create($validated);

        // Lógica específica para el departamento de Sistemas
        $sistemasDepto = Department::where('nombre', 'LIKE', '%Sistemas%')->first();
        if ($sistemasDepto && $employee->departamento_id == $sistemasDepto->id) {
            EquipmentRequest::create([
                'employee_id' => $employee->id,
                'admin_id' => $user->id,
                'status' => 'pending',
                'requested_at' => Carbon::now(),
                'material_list' => [
                    'Computadora',
                    'Monitor',
                    'Teclado',
                    'Mouse',
                    'Credenciales de acceso'
                ],
            ]);
        }

        return redirect()->route('employees.index')->with('success', 'Personal registrado correctamente.');
    }

    public function edit(Employee $employee)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employees.index')->with('error', 'No tienes permisos para editar personal.');
        }

        $departments = Department::all();
        $users = User::all();
        return view('employees.edit', compact('employee', 'departments', 'users'));
    }

    public function update(Request $request, Employee $employee)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employees.index')->with('error', 'No tienes permisos para actualizar personal.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string',
            'curp' => 'required|string|max:18|unique:employees,curp,' . $employee->id,
            'nss' => 'required|string|max:11|unique:employees,nss,' . $employee->id,
            'puesto' => 'required|string',
            'salario_diario' => 'required|numeric|min:0',
            'departamento_id' => 'required|exists:departments,id',
            'activo' => 'boolean',
            'rfc' => 'nullable|string|max:13|unique:employees,rfc,' . $employee->id,
            'clave_bancaria' => 'nullable|string|max:18|unique:employees,clave_bancaria,' . $employee->id,
        ], [
            'curp.unique' => 'El CURP ya está registrado para otro empleado.',
            'nss.unique' => 'El NSS ya está registrado para otro empleado.',
            'rfc.unique' => 'El RFC ya está registrado para otro empleado.',
            'clave_bancaria.unique' => 'La Clave Bancaria ya está registrada para otro empleado.',
        ]);

        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Datos actualizados correctamente.');
    }

    public function destroy(Employee $employee)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('employees.index')->with('error', 'No tienes permisos para eliminar personal.');
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Registro eliminado.');
    }
}
