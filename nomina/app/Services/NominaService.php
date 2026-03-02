<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Period;
use App\Models\Incidence;
use App\Models\Attendance;

class NominaService
{
    public function calculatePayroll(Period $period, ?Employee $singleEmployee = null)
    {
        $employees = $singleEmployee ? collect([$singleEmployee]) : Employee::where('activo', true)->get();
        $incidences = Incidence::all()->keyBy('codigo');
        
        $payroll = [];

        foreach ($employees as $employee) {
            $attendances = Attendance::where('periodo_id', $period->id)
                                     ->where('empleado_id', $employee->id)
                                     ->get();

            // Group by code and count
            $counts = $attendances->groupBy('codigo')->map->count();

            $salaryDaily = $employee->salario_diario;
            $baseSalary = $salaryDaily * 15;

            $totalPerceptions = 0;
            $totalDeductions = 0;
            $detailsPerceptions = [];
            $detailsDeductions = [];

            foreach ($counts as $code => $count) {
                if (!isset($incidences[$code])) {
                    continue; // Unknown code
                }

                $incidence = $incidences[$code];
                $amount = 0;

                // Logic: "Si tiene porcentaje: monto = salario_diario * cantidad_codigo * porcentaje."
                // "Si es descuento: monto = cantidad_codigo * salario_diario."
                
                // Base calculation unit (usually days worked or hours)
                $baseAmount = $count * $salaryDaily;

                if ($incidence->porcentaje) {
                     // Assuming percentage is like 0.5 for 50% or 1.5? Usually 50% extra.
                     // Prompt: "monto = salario_diario * cantidad_codigo * porcentaje"
                     // If percentage is stored as 50 (for 50%), divide by 100. If 0.5, use as is.
                     // I defined decimal(5,2). Let's assume user inputs 0.50 for 50% or 10.00 for 10%.
                     // "monto = ... * porcentaje". If I earn 100, and percentage is 0.5, result is 50.
                     // This implies the percentage is a factor of the daily salary per occurrence?
                     // Let's stick literally to the formula: S * C * P.
                     $amount = $baseAmount * $incidence->porcentaje; 
                } elseif ($incidence->multiplicador) {
                    $amount = $baseAmount * $incidence->multiplicador;
                } else {
                    $amount = $baseAmount;
                }

                if ($incidence->tipo === 'percepcion') {
                    $totalPerceptions += $amount;
                    $detailsPerceptions[] = [
                        'code' => $code,
                        'description' => $incidence->descripcion,
                        'count' => $count,
                        'amount' => $amount
                    ];
                } elseif ($incidence->tipo === 'descuento') {
                    $totalDeductions += $amount;
                    $detailsDeductions[] = [
                        'code' => $code,
                        'description' => $incidence->descripcion,
                        'count' => $count,
                        'amount' => $amount
                    ];
                }
            }

            $netPay = $baseSalary + $totalPerceptions - $totalDeductions;

            $payroll[] = [
                'employee' => $employee,
                'base_salary' => $baseSalary,
                'perceptions' => $detailsPerceptions,
                'deductions' => $detailsDeductions,
                'total_perceptions' => $totalPerceptions,
                'total_deductions' => $totalDeductions,
                'net_pay' => $netPay,
            ];
        }

        return $payroll;
    }
}
