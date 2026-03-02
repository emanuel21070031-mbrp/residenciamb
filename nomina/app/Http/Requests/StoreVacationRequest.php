<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\VacationRequest;
use Illuminate\Validation\Validator;

class StoreVacationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Logic handled in controller or policy
    }

    public function prepareForValidation()
    {
        $user = $this->user();
        if ($user && $user->role !== 'admin' && $user->employee) {
            $this->merge([
                'empleado_id' => $user->employee->id,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'cantidad_dias' => 'required|integer|min:1',
            'empleado_id' => 'required|exists:employees,id',
            'comentario_empleado' => 'nullable|string',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $start = $this->input('fecha_inicio');
            $end = $this->input('fecha_fin');
            $employeeId = $this->input('empleado_id');

            if ($start && $end && $employeeId) {
                $overlap = VacationRequest::where('empleado_id', $employeeId)
                    ->where(function ($query) use ($start, $end) {
                        $query->whereBetween('fecha_inicio', [$start, $end])
                              ->orWhereBetween('fecha_fin', [$start, $end])
                              ->orWhere(function ($q) use ($start, $end) {
                                  $q->where('fecha_inicio', '<', $start)
                                    ->where('fecha_fin', '>', $end);
                              });
                    })
                    ->where('estado', '!=', 'denegado') // Ignore denied requests
                    ->exists();

                if ($overlap) {
                    $validator->errors()->add('fecha_inicio', 'Ya existe una solicitud de vacaciones en este rango de fechas.');
                }
            }
        });
    }
}
