<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'categoria',
        'descripcion',
        'ubicacion',
        'inicio',
        'fin',
        'color',
        'user_id',
    ];

    protected $casts = [
        'inicio' => 'datetime',
        'fin' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
