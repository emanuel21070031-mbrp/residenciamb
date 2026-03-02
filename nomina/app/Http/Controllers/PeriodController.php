<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::orderBy('fecha_inicio', 'desc')->get();
        return view('periods.index', compact('periods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
        ]);

        $validated['estado'] = 'abierto';

        Period::create($validated);
        return redirect()->route('periods.index')->with('success', 'Periodo abierto correctamente.');
    }

    public function close(Period $period)
    {
        $period->update(['estado' => 'cerrado']);
        return redirect()->route('periods.index')->with('success', 'Periodo cerrado con éxito.');
    }
}
