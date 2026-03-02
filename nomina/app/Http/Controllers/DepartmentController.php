<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->get();
        return view('departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|unique:departments,nombre|max:255',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'Departamento creado correctamente.');
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:departments,nombre,' . $department->id,
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', 'Departamento actualizado correctamente.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')->with('error', 'No se puede eliminar un departamento con empleados asignados.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Departamento eliminado correctamente.');
    }
}
