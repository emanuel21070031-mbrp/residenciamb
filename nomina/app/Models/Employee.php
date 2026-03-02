<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'curp',
        'rfc',
        'nss',
        'clave_bancaria',
        'puesto',
        'salario_diario',
        'departamento_id',
        'activo',
        'dias_vacaciones',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'salario_diario' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'departamento_id'); 
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'empleado_id');
    }

    public function employeeIncidences()
    {
        return $this->hasMany(EmployeeIncidence::class, 'employee_id');
    }

    public function vacationRequests()
    {
        return $this->hasMany(VacationRequest::class, 'empleado_id');
    }

    public function equipmentRequests()
    {
        return $this->hasMany(EquipmentRequest::class, 'employee_id');
    }

    public function expediente()
    {
        return $this->hasOne(Expediente::class);
    }
}
