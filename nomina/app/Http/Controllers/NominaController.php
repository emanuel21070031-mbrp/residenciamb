<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Services\NominaService;
use Illuminate\Http\Request;

class NominaController extends Controller
{
    protected $nominaService;

    public function __construct(NominaService $nominaService)
    {
        $this->nominaService = $nominaService;
    }

    public function index(Request $request)
    {
        $periods = Period::orderBy('fecha_inicio', 'desc')->get();
        $selectedPeriodId = $request->input('period_id', $periods->first()->id ?? null);

        $payroll = [];
        $selectedPeriod = null;

        if ($selectedPeriodId) {
            $selectedPeriod = Period::find($selectedPeriodId);
            if ($selectedPeriod) {
                $payroll = $this->nominaService->calculatePayroll($selectedPeriod);
            }
        }

        return view('nomina.index', compact('periods', 'selectedPeriod', 'payroll'));
    }
}
