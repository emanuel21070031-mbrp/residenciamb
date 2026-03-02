<?php

namespace App\Http\Controllers;

use App\Models\Reglamento;
use App\Models\ReglamentoConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReglamentoController extends Controller
{
    public function index()
    {
        $reglamento = Reglamento::withCount('confirmations')->latest()->first();
        $hasConfirmed = false;

        if ($reglamento) {
            $hasConfirmed = ReglamentoConfirmation::where('user_id', Auth::id())
                ->where('reglamento_id', $reglamento->id)
                ->exists();
        }

        return view('reglamentos.index', compact('reglamento', 'hasConfirmed'));
    }

    public function confirm(Reglamento $reglamento)
    {
        ReglamentoConfirmation::firstOrCreate([
            'user_id' => Auth::id(),
            'reglamento_id' => $reglamento->id,
        ], [
            'confirmed_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Lectura confirmada correctamente. Gracias.');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'No tienes permisos.');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'archivo' => 'required|mimes:pdf|max:10240', // Máximo 10MB
        ]);

        if ($request->hasFile('archivo')) {
            $path = $request->file('archivo')->store('reglamentos', 'public');
            
            Reglamento::create([
                'titulo' => $request->titulo,
                'pdf_path' => $path,
            ]);

            return redirect()->route('reglamentos.index')->with('success', 'Reglamento actualizado correctamente.');
        }

        return redirect()->back()->with('error', 'Error al subir el archivo.');
    }
}
