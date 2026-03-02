<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MagazinePost extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'subtitulo',
        'imagen_destacada',
        'contenido',
        'categoria',
        'estado',
        'user_id',
        'fecha_publicacion',
    ];

    protected $casts = [
        'fecha_publicacion' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scope para obtener solo lo publicado
    public function scopePublished($query)
    {
        return $query->where('estado', 'publicado')->orderBy('fecha_publicacion', 'desc');
    }
}
