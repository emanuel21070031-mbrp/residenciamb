<?php

namespace App\Services;

use Carbon\Carbon;

class HolidayService
{
    /**
     * Mexican Official Holidays (Ley Federal del Trabajo)
     */
    public static function getMexicanHolidays($year)
    {
        $holidays = [];

        // 1. Ene 1: Año Nuevo
        $holidays[] = [
            'date' => Carbon::create($year, 1, 1),
            'name' => 'Año Nuevo',
            'type' => 'holiday',
            'pay_rate' => 3.0 // Pay triple if worked (double + normal)
        ];

        // 2. 1er lunes de Feb (Constitución - Feb 5)
        $date = Carbon::create($year, 2, 5);
        if ($date->dayOfWeek !== Carbon::MONDAY) {
            $date = Carbon::create($year, 2, 1)->next(Carbon::MONDAY);
        }
        $holidays[] = [
            'date' => $date,
            'name' => 'Día de la Constitución',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 3. 3er lunes de Mar (Natalicio Juárez - Mar 21)
        $date = Carbon::create($year, 3, 21);
        if ($date->dayOfWeek !== Carbon::MONDAY) {
            $date = Carbon::create($year, 3, 1)->next(Carbon::MONDAY)->next(Carbon::MONDAY)->next(Carbon::MONDAY);
        }
        $holidays[] = [
            'date' => $date,
            'name' => 'Natalicio de Benito Juárez',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 4. May 1: Día del Trabajo
        $holidays[] = [
            'date' => Carbon::create($year, 5, 1),
            'name' => 'Día del Trabajo',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 5. Sep 16: Independencia
        $holidays[] = [
            'date' => Carbon::create($year, 9, 16),
            'name' => 'Día de la Independencia',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 6. 3er lunes de Nov (Revolución - Nov 20)
        $date = Carbon::create($year, 11, 20);
        if ($date->dayOfWeek !== Carbon::MONDAY) {
            $date = Carbon::create($year, 11, 1)->next(Carbon::MONDAY)->next(Carbon::MONDAY)->next(Carbon::MONDAY);
        }
        $holidays[] = [
            'date' => $date,
            'name' => 'Día de la Revolución',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 7. Oct 1 (cada 6 años): Transmisión Poder Ejecutivo (Sexenio)
        // A partir de 2024 (antes era Dic 1)
        if (($year - 2024) % 6 === 0) {
            $holidays[] = [
                'date' => Carbon::create($year, 10, 1),
                'name' => 'Transmisión del Poder Ejecutivo Federal',
                'type' => 'holiday',
                'pay_rate' => 3.0
            ];
        }

        // 8. Dic 25: Navidad
        $holidays[] = [
            'date' => Carbon::create($year, 12, 25),
            'name' => 'Navidad',
            'type' => 'holiday',
            'pay_rate' => 3.0
        ];

        // 9. Elecciones (Cada 3/6 años - Generalmente 1er domingo de Junio)
        if (($year - 2024) % 3 === 0) {
            $date = Carbon::create($year, 6, 1)->next(Carbon::SUNDAY);
            $holidays[] = [
                'date' => $date,
                'name' => 'Día de Elecciones Ordinarias',
                'type' => 'holiday',
                'pay_rate' => 3.0
            ];
        }

        return $holidays;
    }
}
