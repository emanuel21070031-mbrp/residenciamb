<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vacacion extends Model
{
    use HasFactory;

    protected $table = 'vacaciones';

    protected $fillable = [
        'user_id',
        'departamento_id',
        'fecha_inicio',
        'fecha_fin',
        'dias_solicitados',
        'estado',
        'observaciones',
        'aprobado_por',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'departamento_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}
