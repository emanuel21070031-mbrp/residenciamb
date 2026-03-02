<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_incidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('incidence_id')->constrained('incidences'); // Catalog type
            $table->foreignId('user_id')->constrained('users'); // Who registered it
            $table->date('fecha');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Rule: One incidence per employee per date
            $table->unique(['employee_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_incidences');
    }
};
