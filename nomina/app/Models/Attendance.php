<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_id',
        'periodo_id',
        'fecha',
        'codigo',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'empleado_id');
    }

    public function period()
    {
        return $this->belongsTo(Period::class, 'periodo_id');
    }

    public function incidence()
    {
        return $this->belongsTo(Incidence::class, 'codigo', 'codigo');
    }
}
