<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        return view('activities.index');
    }

    public function getEvents(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        $activities = Activity::whereBetween('inicio', [$start, $end])->get();

        $events = $activities->map(function ($activity) {
            return [
                'id' => $activity->id,
                'title' => $activity->titulo,
                'start' => $activity->inicio->toIso8601String(),
                'end' => $activity->fin->toIso8601String(),
                'description' => $activity->descripcion,
                'location' => $activity->ubicacion,
                'category' => $activity->categoria,
                'backgroundColor' => $activity->color,
                'borderColor' => $activity->color,
                'textColor' => '#ffffff',
            ];
        });

        return response()->json($events);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'categoria' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'inicio' => 'required|date',
            'fin' => 'required|date|after_or_equal:inicio',
            'color' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        $activity = Activity::create($validated);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, Activity $activity)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'categoria' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'inicio' => 'required|date',
            'fin' => 'required|date|after_or_equal:inicio',
            'color' => 'nullable|string',
        ]);

        $activity->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(Activity $activity)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $activity->delete();

        return response()->json(['success' => true]);
    }
}
