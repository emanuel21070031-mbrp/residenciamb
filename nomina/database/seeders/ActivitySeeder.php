<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->first()->id ?? 1;
        $year = 2026;

        // 1. Días de Descanso Obligatorio (Feriados México 2026)
        $holidays = [
            ['date' => "$year-01-01", 'title' => 'Año Nuevo', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-02-02", 'title' => 'Día de la Constitución', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-03-16", 'title' => 'Natalicio de Benito Juárez', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-05-01", 'title' => 'Día del Trabajo', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-09-16", 'title' => 'Día de la Independencia', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-11-16", 'title' => 'Aniversario de la Revolución', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
            ['date' => "$year-12-25", 'title' => 'Navidad', 'cat' => 'Actividad Comunitaria', 'color' => '#ef4444'],
        ];

        foreach ($holidays as $h) {
            Activity::firstOrCreate(
                ['titulo' => $h['title'], 'inicio' => $h['date'] . ' 00:00:00'],
                [
                    'fin' => $h['date'] . ' 23:59:59',
                    'categoria' => $h['cat'],
                    'descripcion' => 'Día de descanso obligatorio conforme a la Ley Federal del Trabajo.',
                    'color' => $h['color'],
                    'user_id' => $adminId
                ]
            );
        }

        // 2. Días no hábiles (Fines de semana - Sábados y Domingos)
        $startDate = Carbon::create($year, 1, 1);
        $endDate = Carbon::create($year, 12, 31);

        while ($startDate <= $endDate) {
            if ($startDate->isWeekend()) {
                Activity::firstOrCreate(
                    ['titulo' => 'Descanso Semanal', 'inicio' => $startDate->format('Y-m-d') . ' 00:00:00'],
                    [
                        'fin' => $startDate->format('Y-m-d') . ' 23:59:59',
                        'categoria' => 'Otro',
                        'descripcion' => 'Día de descanso semanal.',
                        'color' => '#595959', // Gris Carbon
                        'user_id' => $adminId
                    ]
                );
            }
            $startDate->addDay();
        }

        // 3. Días hábiles (Lunes a Viernes - Marcados como Ordinarios)
        // Nota: Solo se agregan si no existe ya un evento (como un feriado)
        $startDate = Carbon::create($year, 1, 1);
        while ($startDate <= $endDate) {
            if ($startDate->isWeekday()) {
                // Verificar si ya hay un feriado ese día
                $exists = Activity::whereDate('inicio', $startDate->format('Y-m-d'))->exists();
                
                if (!$exists) {
                    Activity::firstOrCreate(
                        ['titulo' => 'Día Hábil', 'inicio' => $startDate->format('Y-m-d') . ' 08:00:00'],
                        [
                            'fin' => $startDate->format('Y-m-d') . ' 17:00:00',
                            'categoria' => 'Otro',
                            'descripcion' => 'Jornada laboral ordinaria.',
                            'color' => '#141414', // Muy discreto
                            'user_id' => $adminId
                        ]
                    );
                }
            }
            $startDate->addDay();
        }
    }
}
