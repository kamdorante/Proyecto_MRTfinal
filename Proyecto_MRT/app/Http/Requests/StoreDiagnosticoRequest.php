<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiagnosticoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules(): array
    {
        return [
            'recepcion_vehiculo_id' => 'required|exists:recepcion_vehiculos,id',
            'empleado_id' => 'required|exists:empleados,id',
            'fecha_diagnostico' => 'required|date',
            'observaciones_mecanico' => 'nullable|string|max:1000',
            'diagnostico_detallado' => 'nullable|string|max:2000',
            'acciones_propuestas' => 'nullable|string|max:1000',
            'kilometraje_actual' => 'nullable|integer|min:0',
            'estado' => 'required|in:0,1,2',
            // NUEVAS REGLAS PARA LOS SERVICIOS SELECCIONADOS
            'servicios_solicitados_ids' => 'nullable|array', // Asegura que sea un array
            'servicios_solicitados_ids.*' => 'exists:servicios,id', // Cada ID dentro del array debe existir en la tabla 'servicios'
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
            'recepcion_vehiculo_id.required' => 'El campo de recepción de vehículo es obligatorio.',
            'recepcion_vehiculo_id.exists' => 'El vehículo de recepción seleccionado no es válido.',
            'empleado_id.required' => 'El campo de empleado es obligatorio.',
            'empleado_id.exists' => 'El empleado seleccionado no es válido.',
            'fecha_diagnostico.required' => 'La fecha de diagnóstico es obligatoria.',
            'fecha_diagnostico.date' => 'La fecha de diagnóstico debe ser una fecha válida.',
            'observaciones_mecanico.max' => 'Las observaciones del mecánico no pueden exceder los :max caracteres.',
            'diagnostico_detallado.max' => 'El diagnóstico detallado no puede exceder los :max caracteres.',
            'acciones_propuestas.max' => 'Las acciones propuestas no pueden exceder los :max caracteres.',
            'kilometraje_actual.integer' => 'El kilometraje actual debe ser un número entero.',
            'kilometraje_actual.min' => 'El kilometraje actual no puede ser negativo.',
            'estado.required' => 'El campo estado es obligatorio.',
            'estado.in' => 'El valor del campo estado no es válido.',
            // MENSAJES PARA LAS NUEVAS REGLAS DE SERVICIOS
            'servicios_solicitados_ids.array' => 'El formato de los servicios seleccionados no es válido.',
            'servicios_solicitados_ids.*.exists' => 'Uno o más de los servicios seleccionados no existen en nuestra base de datos.',
        ];
    }

}
