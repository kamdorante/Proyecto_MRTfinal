<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecepcionVehiculoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'vehiculo_id' => ['required', 'integer', 'exists:vehiculos,id'],
            'empleado_id' => ['required', 'integer', 'exists:empleados,id'], // ¡Añadido!
            'fecha_recepcion' => ['required', 'date_format:Y-m-d\TH:i'],
            'observaciones' => ['nullable', 'string', 'max:255'],
            'servicios_solicitados_ids' => ['nullable', 'array'],
            'servicios_solicitados_ids.*' => ['exists:servicios,id'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Debe seleccionar un cliente.',
            'cliente_id.integer' => 'El ID del cliente debe ser un número entero.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido o no existe.',

            'vehiculo_id.required' => 'Debe seleccionar un vehículo.',
            'vehiculo_id.integer' => 'El ID del vehículo debe ser un número entero.',
            'vehiculo_id.exists' => 'El vehículo seleccionado no es válido o no existe.',

            'empleado_id.required' => 'Debe seleccionar un empleado para la recepción.', // ¡Mensaje añadido!
            'empleado_id.integer' => 'El ID del empleado debe ser un número entero.',
            'empleado_id.exists' => 'El empleado seleccionado no es válido o no existe.',

            'fecha_recepcion.required' => 'La fecha y hora de recepción son obligatorias.',
            'fecha_recepcion.date_format' => 'El formato de la fecha y hora de recepción no es válido. Debe ser "AAAA-MM-DDTHH:MM".',

            'observaciones.string' => 'Las observaciones deben ser texto.',
            'observaciones.max' => 'Las observaciones no pueden exceder los :max caracteres.',

            'servicios_solicitados_ids.array' => 'El campo de servicios debe ser un arreglo.',
            'servicios_solicitados_ids.*.exists' => 'Uno o más servicios seleccionados no son válidos.',
        ];
    }
}
