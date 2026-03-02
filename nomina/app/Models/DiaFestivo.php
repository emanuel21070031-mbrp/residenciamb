<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DiaFestivo extends Model
{
    use HasFactory;

    protected $table = 'dias_festivos';

    protected $fillable = [
        'fecha',
        'descripcion',
        'es_oficial',
    ];

    protected $casts = [
        'fecha' => 'date',
        'es_oficial' => 'boolean',
    ];
}
