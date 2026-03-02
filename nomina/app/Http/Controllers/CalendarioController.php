<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\DiaFestivo;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class CalendarioController extends Controller
{
    public function index()
    {
        return view('vacations.calendar');
    }

    public function getData(Request $request)
    {
        $start = Carbon::parse($request->query('start'));
        $end = Carbon::parse($request->query('end'));
        
        $events = [];

        // 1. Sábados y Domingos (Inhábiles)
        $period = CarbonPeriod::create($start, $end);
        foreach ($period as $date) {
            if ($date->isWeekend()) {
                $events[] = [
                    'start' => $date->toDateString(),
                    'display' => 'background',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)', // Rojo claro
                    'title' => 'Inhábil',
                ];
            }
        }

        // 2. Días Festivos
        $festivos = DiaFestivo::whereBetween('fecha', [$start, $end])->get();
        foreach ($festivos as $festivo) {
            $events[] = [
                'title' => $festivo->descripcion,
                'start' => $festivo->fecha->toDateString(),
                'display' => 'background',
                'backgroundColor' => 'rgba(59, 130, 246, 0.4)', // Azul
                'extendedProps' => [
                    'type' => 'festivo',
                    'description' => $festivo->descripcion
                ]
            ];
            // También agregamos como evento normal para que aparezca el título/tooltip
            $events[] = [
                'title' => 'FESTIVO: ' . $festivo->descripcion,
                'start' => $festivo->fecha->toDateString(),
                'allDay' => true,
                'backgroundColor' => '#3b82f6',
                'borderColor' => '#3b82f6',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'type' => 'festivo'
                ]
            ];
        }

        // 3. Vacaciones Aprobadas
        // El usuario quiere ver las de su departamento si no es admin
        $user = auth()->user();
        $query = Vacacion::where('estado', 'aprobada')
            ->where(function($q) use ($start, $end) {
                $q->whereBetween('fecha_inicio', [$start, $end])
                  ->orWhereBetween('fecha_fin', [$start, $end]);
            })
            ->with('user');

        if ($user->role !== 'admin') {
            $query->where('departamento_id', $user->departamento_id);
        }

        $vacaciones = $query->get();
        foreach ($vacaciones as $vacacion) {
            $events[] = [
                'id' => 'vac-' . $vacacion->id,
                'title' => $vacacion->user->name,
                'start' => $vacacion->fecha_inicio->toDateString(),
                'end' => $vacacion->fecha_fin->addDay()->toDateString(), // FullCalendar end is exclusive
                'allDay' => true,
                'backgroundColor' => '#7d7d7d', // Gris
                'borderColor' => '#7d7d7d',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'type' => 'vacacion',
                    'user' => $vacacion->user->name,
                    'estado' => $vacacion->estado
                ]
            ];
        }

        return response()->json($events);
    }
}
