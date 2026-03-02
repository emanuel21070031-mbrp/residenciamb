<?php

namespace App\Http\Controllers;

use App\Models\DiaFestivo;
use Illuminate\Http\Request;

class DiaFestivoController extends Controller
{
    public function index()
    {
        $festivos = DiaFestivo::orderBy('fecha', 'desc')->get();
        return view('holidays.index', compact('festivos'));
    }

    public function create()
    {
        return view('holidays.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'es_oficial' => 'boolean',
        ]);

        $validated['es_oficial'] = $request->has('es_oficial');

        DiaFestivo::create($validated);

        return redirect()->route('holidays.index')->with('success', 'Día festivo creado.');
    }

    public function edit(DiaFestivo $holiday)
    {
        return view('holidays.edit', compact('holiday'));
    }

    public function update(Request $request, DiaFestivo $holiday)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'descripcion' => 'required|string|max:255',
            'es_oficial' => 'boolean',
        ]);

        $validated['es_oficial'] = $request->has('es_oficial');

        $holiday->update($validated);

        return redirect()->route('holidays.index')->with('success', 'Día festivo actualizado.');
    }

    public function destroy(DiaFestivo $holiday)
    {
        $holiday->delete();
        return redirect()->route('holidays.index')->with('success', 'Día festivo eliminado.');
    }
}
