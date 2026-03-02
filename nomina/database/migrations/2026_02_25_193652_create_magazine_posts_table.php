<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magazine_posts', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('subtitulo')->nullable();
            $table->string('imagen_destacada')->nullable();
            $table->longText('contenido');
            $table->string('categoria'); // Aviso, Evento, Comunicado, Salud, Cultura
            $table->enum('estado', ['borrador', 'publicado'])->default('borrador');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Autor
            $table->timestamp('fecha_publicacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magazine_posts');
    }
};
