<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expedientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->unique()->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('expediente_archivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expediente_id')->constrained()->onDelete('cascade');
            $table->string('nombre_original');
            $table->string('ruta');
            $table->string('tipo')->default('adicional'); // original, adicional, antiguo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expediente_archivos');
        Schema::dropIfExists('expedientes');
    }
};
