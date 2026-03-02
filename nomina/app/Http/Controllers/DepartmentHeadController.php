<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DepartmentHeadController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $heads = User::where('role', 'user')->with('department')->get();
        $departments = Department::all();

        return view('department_heads.index', compact('heads', 'departments'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'departamento_id' => 'required|exists:departments,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'departamento_id' => $validated['departamento_id'],
        ]);

        return redirect()->route('department-heads.index')->with('success', 'Jefe de Departamento registrado correctamente.');
    }

    public function update(Request $request, User $head)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $head->id,
            'password' => 'nullable|min:6',
            'departamento_id' => 'required|exists:departments,id',
        ]);

        $head->name = $validated['name'];
        $head->email = $validated['email'];
        $head->departamento_id = $validated['departamento_id'];

        if ($request->filled('password')) {
            $head->password = Hash::make($validated['password']);
        }

        $head->save();

        return redirect()->route('department-heads.index')->with('success', 'Datos del jefe actualizados.');
    }

    public function destroy(User $head)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $head->delete();
        return redirect()->route('department-heads.index')->with('success', 'Jefe de Departamento eliminado.');
    }
}
