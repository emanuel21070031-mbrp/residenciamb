<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeIncidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'incidence_id',
        'user_id',
        'fecha',
        'observaciones',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function incidence()
    {
        return $this->belongsTo(Incidence::class, 'incidence_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
