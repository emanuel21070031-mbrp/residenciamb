<?php

namespace App\Http\Controllers;

use App\Models\EquipmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EquipmentRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $userDepto = $user->department;
        $isSistemasAuth = $userDepto && str_contains(strtolower($userDepto->nombre), 'sistemas');

        // Solo Admin o Jefes (Usuarios en Sistemas sin perfil de empleado o con rol admin) pueden ver esta lista
        if ($user->isAdmin() || ($isSistemasAuth && !$user->employee)) {
            $requests = EquipmentRequest::whereHas('employee.department', function($q) {
                $q->where('nombre', 'LIKE', '%Sistemas%');
            })->with('employee.department', 'admin')->get();
        } else {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a la gestión de equipamiento.');
        }

        return view('equipment_requests.index', compact('requests'));
    }

    public function approve(Request $request, EquipmentRequest $equipmentRequest)
    {
        $user = Auth::user();
        $employee = $user->employee;
        
        $userDepto = $user->department;
        $empDepto = $employee ? $employee->department : null;
        
        // Es jefe de sistemas si es admin o si su depto es sistemas pero no es el empleado de la solicitud
        $isJefeSistemas = $user->isAdmin() || 
                          (($userDepto && str_contains(strtolower($userDepto->nombre), 'sistemas')) && 
                           (!$employee || $employee->id !== $equipmentRequest->employee_id));

        $isOwnRequest = $employee && $employee->id === $equipmentRequest->employee_id;

        if ($isJefeSistemas || $isOwnRequest) {
            $equipmentRequest->update([
                'status' => 'approved',
                'approved_at' => Carbon::now(),
                'comment' => $request->input('comment'),
            ]);
            return redirect()->route('equipment_requests.index')->with('success', 'Solicitud procesada correctamente.');
        }

        return redirect()->back()->with('error', 'No tienes permisos para realizar esta acción.');
    }
}
