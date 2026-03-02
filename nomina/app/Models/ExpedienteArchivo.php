<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpedienteArchivo extends Model
{
    use HasFactory;

    protected $fillable = ['expediente_id', 'nombre_original', 'ruta', 'tipo'];

    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }
}
