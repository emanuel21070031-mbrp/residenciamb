<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expedientes', function (Blueprint $table) {
            // Solo intentamos borrar si existen (evita errores si la tabla está vacía o recién creada)
            if (Schema::hasColumn('expedientes', 'nombre')) {
                $table->dropColumn(['nombre', 'email', 'telefono', 'puesto', 'fecha_ingreso']);
            }
            
            if (!Schema::hasColumn('expedientes', 'employee_id')) {
                $table->foreignId('employee_id')->after('id')->unique()->constrained()->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expedientes', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono')->nullable();
            $table->string('puesto')->nullable();
            $table->date('fecha_ingreso')->nullable();
        });
    }
};
