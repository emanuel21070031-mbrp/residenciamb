<?php

namespace App\Http\Controllers;

use App\Models\Incidence;
use Illuminate\Http\Request;

class IncidenceController extends Controller
{
    public function index()
    {
        $incidences = Incidence::all();
        return view('incidences.index', compact('incidences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|unique:incidences',
            'descripcion' => 'required',
            'tipo' => 'required|in:percepcion,descuento',
            'porcentaje' => 'nullable|numeric',
            'multiplicador' => 'nullable|numeric',
        ]);

        Incidence::create($validated);
        return redirect()->route('incidences.index')->with('success', 'Incidencia guardada.');
    }

    public function destroy(Incidence $incidence)
    {
        $incidence->delete();
        return redirect()->route('incidences.index')->with('success', 'Incidencia eliminada.');
    }
}
