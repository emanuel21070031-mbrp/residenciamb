<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Expediente extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function archivos()
    {
        return $this->hasMany(ExpedienteArchivo::class);
    }

    protected static function booted()
    {
        // Al eliminar un expediente, borrar todos sus archivos físicos
        static::deleting(function ($expediente) {
            Storage::disk('public')->deleteDirectory('expedientes/' . $expediente->id);
        });
    }
}
