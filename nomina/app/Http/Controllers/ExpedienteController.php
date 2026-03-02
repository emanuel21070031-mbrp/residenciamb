<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use App\Models\ExpedienteArchivo;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ExpedienteController extends Controller
{
    public function index()
    {
        $expedientes = Expediente::with(['employee.department', 'archivos'])->withCount('archivos')->get();
        return view('expedientes.index', compact('expedientes'));
    }

    public function create()
    {
        // Solo mostrar empleados que AÚN NO tienen un expediente creado
        $employees = Employee::whereDoesntHave('expediente')->orderBy('nombre')->get();
        return view('expedientes.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:expedientes,employee_id',
            'archivos.*' => 'nullable|mimes:pdf|max:10240',
        ]);

        DB::transaction(function () use ($request) {
            $expediente = Expediente::create(['employee_id' => $request->employee_id]);
// ... resto de la lógica de archivos

            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $path = $file->store('expedientes/' . $expediente->id, 'public');
                    $expediente->archivos()->create([
                        'nombre_original' => $file->getClientOriginalName(),
                        'ruta' => $path,
                        'tipo' => 'adicional'
                    ]);
                }
            }
        });

        return redirect()->route('expedientes.index')->with('success', 'Expediente creado correctamente.');
    }

    public function show(Expediente $expediente)
    {
        $expediente->load('archivos');
        return view('expedientes.show', compact('expediente'));
    }

    public function edit(Expediente $expediente)
    {
        return view('expedientes.edit', compact('expediente'));
    }

    public function update(Request $request, Expediente $expediente)
    {
        $request->validate([
            'archivos.*' => 'nullable|mimes:pdf|max:10240',
        ]);

        DB::transaction(function () use ($request, $expediente) {
            // En el update ya no cambiamos el empleado, solo gestionamos nuevos archivos
            if ($request->hasFile('archivos')) {
                foreach ($request->file('archivos') as $file) {
                    $path = $file->store('expedientes/' . $expediente->id, 'public');
                    $expediente->archivos()->create([
                        'nombre_original' => $file->getClientOriginalName(),
                        'ruta' => $path,
                        'tipo' => 'adicional'
                    ]);
                }
            }
        });

        return redirect()->route('expedientes.index')->with('success', 'Expediente actualizado con nuevos documentos.');
    }

    public function destroy(Expediente $expediente)
    {
        $expediente->delete(); // El observer borra los archivos físicos
        return redirect()->route('expedientes.index')->with('success', 'Expediente eliminado por completo.');
    }

    public function destroyArchivo(ExpedienteArchivo $archivo)
    {
        Storage::disk('public')->delete($archivo->ruta);
        $archivo->delete();
        return redirect()->back()->with('success', 'Documento eliminado.');
    }
}
