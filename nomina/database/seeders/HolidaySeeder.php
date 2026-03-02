<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DiaFestivo;
use App\Services\HolidayService;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $years = [2026, 2027];
        
        foreach ($years as $year) {
            $holidays = HolidayService::getMexicanHolidays($year);
            foreach ($holidays as $h) {
                DiaFestivo::updateOrCreate(
                    ['fecha' => $h['date']->toDateString()],
                    ['descripcion' => $h['name'], 'es_oficial' => true]
                );
            }
        }
    }
}
