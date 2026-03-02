<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Departamento Inicial
        $depto = Department::firstOrCreate(['nombre' => 'Administración']);

        // 2. Crear Usuario Administrador
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin NominaPro',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'departamento_id' => $depto->id,
            ]
        );

        Employee::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'nombre' => 'Admin NominaPro',
                'curp' => 'ADMN700101HDFRGR01',
                'rfc' => 'ADMN700101A01',
                'nss' => '12345678901',
                'clave_bancaria' => '012345678901234567',
                'puesto' => 'Director General',
                'salario_diario' => 1000.00,
                'departamento_id' => $depto->id,
                'activo' => true,
            ]
        );

        // 3. Crear Usuario Normal (NUEVO)
        $userNormal = User::firstOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Juan Perez',
                'password' => Hash::make('password'),
                'role' => 'user',
                'departamento_id' => $depto->id,
            ]
        );

        Employee::firstOrCreate(
            ['user_id' => $userNormal->id],
            [
                'nombre' => 'Juan Perez',
                'curp' => 'PERJ800101HDFRGR02',
                'rfc' => 'PERJ800101B02',
                'nss' => '98765432101',
                'clave_bancaria' => '987654321098765432',
                'puesto' => 'Analista Jr',
                'salario_diario' => 500.00,
                'departamento_id' => $depto->id,
                'activo' => true,
            ]
        );
        
        // 4. Incidencias
        \App\Models\Incidence::firstOrCreate(['codigo' => 'ORDINARIO'], [
            'descripcion' => 'Día Ordinario',
            'tipo' => 'percepcion',
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'FALTA'], [
            'descripcion' => 'Falta Injustificada',
            'tipo' => 'descuento',
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'INCAPACIDAD'], [
            'descripcion' => 'Incapacidad',
            'tipo' => 'descuento',
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'VACACIONES'], [
            'descripcion' => 'Vacaciones',
            'tipo' => 'percepcion',
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'PERMISO_SG'], [
            'descripcion' => 'Permiso sin goce de sueldo',
            'tipo' => 'descuento',
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'FESTIVO'], [
            'descripcion' => 'Día festivo (Doble)',
            'tipo' => 'percepcion',
            'multiplicador' => 2.00,
        ]);

        \App\Models\Incidence::firstOrCreate(['codigo' => 'DESCANSO_TRAB'], [
            'descripcion' => 'Descanso trabajado (Doble)',
            'tipo' => 'percepcion',
            'multiplicador' => 2.00,
        ]);

        // 5. Configuración inicial
        \App\Models\Setting::updateOrCreate(['key' => 'incidencia_inicio'], ['value' => '09:00']);
        \App\Models\Setting::updateOrCreate(['key' => 'incidencia_fin'], ['value' => '11:00']);

        // 6. Agenda Cultural por defecto
        $this->call(ActivitySeeder::class);
    }
}
