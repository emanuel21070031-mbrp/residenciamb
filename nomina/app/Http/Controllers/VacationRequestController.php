<?php

namespace App\Http\Controllers;

use App\Models\VacationRequest;
use App\Http\Requests\StoreVacationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VacationRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $requests = VacationRequest::with('employee')->latest()->get();
        } else {
            // Jefes de Área ven las solicitudes de su departamento
            $requests = VacationRequest::whereHas('employee', function($q) use ($user) {
                $q->where('departamento_id', $user->departamento_id);
            })->with('employee')->latest()->get();
        }

        return view('vacations.index', compact('requests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $employees = \App\Models\Employee::where('activo', true)->get();
        } else {
            // Jefes de Área pueden solicitar para personal de su departamento
            $employees = \App\Models\Employee::where('departamento_id', $user->departamento_id)
                ->where('activo', true)
                ->get();
        }
        return view('vacations.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVacationRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        
        $user = Auth::user();

        // Validar que el empleado pertenezca al departamento si no es admin
        if ($user->role !== 'admin') {
            $employee = \App\Models\Employee::find($data['empleado_id']);
            if (!$employee || $employee->departamento_id !== $user->departamento_id) {
                 return back()->withErrors(['empleado_id' => 'No tienes permiso para solicitar vacaciones para este empleado.']);
            }
        }

        VacationRequest::create($data);

        return redirect()->route('vacations.index')->with('success', 'Solicitud creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VacationRequest $vacation)
    {
        // Check authorization
        return view('vacations.show', compact('vacation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VacationRequest $vacation)
    {
        // Usually for approval/denial by admin
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'estado' => 'required|in:aprobado,denegado',
            'comentario_admin' => 'nullable|string',
        ]);

        $updateData = [
            'estado' => $validated['estado'],
            'approved_by' => Auth::id(),
        ];

        // If a comment is provided, we update it; otherwise we keep the old one (or leave it as is)
        if ($request->filled('comentario_admin')) {
            $updateData['comentario_admin'] = $request->comentario_admin;
        }

        $vacation->update($updateData);

        return redirect()->route('vacations.index')->with('success', 'Solicitud actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VacationRequest $vacation)
    {
        if (Auth::user()->role !== 'admin' && $vacation->created_by !== Auth::id()) {
            abort(403);
        }
        
        if ($vacation->estado !== 'pendiente') {
             return back()->with('error', 'Solo se pueden eliminar solicitudes pendientes.');
        }

        $vacation->delete();
        return redirect()->route('vacations.index')->with('success', 'Solicitud eliminada.');
    }
}
