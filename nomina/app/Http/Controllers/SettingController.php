<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        
        $settings = [
            'incidencia_inicio' => Setting::getValue('incidencia_inicio', '09:00'),
            'incidencia_fin' => Setting::getValue('incidencia_fin', '11:00'),
            'max_vacation_days' => Setting::getValue('max_vacation_days', '20'),
            'festivos_descontables' => Setting::getValue('festivos_descontables', '0'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $request->validate([
            'incidencia_inicio' => 'required',
            'incidencia_fin' => 'required',
            'max_vacation_days' => 'required|numeric|min:1',
        ]);

        Setting::setValue('incidencia_inicio', $request->incidencia_inicio);
        Setting::setValue('incidencia_fin', $request->incidencia_fin);
        Setting::setValue('max_vacation_days', $request->max_vacation_days);
        Setting::setValue('festivos_descontables', $request->has('festivos_descontables') ? '1' : '0');

        return redirect()->route('settings.index')->with('success', 'Configuración actualizada correctamente.');
    }
}
