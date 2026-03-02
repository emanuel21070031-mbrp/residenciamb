<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Incidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'descripcion',
        'tipo',
        'porcentaje',
        'multiplicador',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'codigo', 'codigo');
    }
}
