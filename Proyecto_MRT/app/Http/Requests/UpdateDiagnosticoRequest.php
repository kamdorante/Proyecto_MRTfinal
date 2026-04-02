<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiagnosticoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Asegúrate de que esto sea true o implementa tu lógica de autorización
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
            // Los campos de recepción, empleado, fecha_diagnostico, etc., no se editan.
            // Solo validamos los campos que el usuario puede modificar en la vista de edición.
            'acciones_propuestas' => 'nullable|string|max:1000',
            'servicios_solicitados_ids' => 'nullable|array', // Servicios recomendados (antes solicitados)
            'servicios_solicitados_ids.*' => 'exists:servicios,id', // Cada ID debe existir
            'respuesta_cliente' => 'nullable|in:Aprobado,Rechazado,Pendiente', // Nuevo campo
            'estado' => 'required|in:0,1,2', // También permitiremos editar el estado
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
            'acciones_propuestas.max' => 'Las acciones propuestas no pueden exceder los :max caracteres.',
            'servicios_solicitados_ids.array' => 'El formato de los servicios recomendados no es válido.',
            'servicios_solicitados_ids.*.exists' => 'Uno o más de los servicios recomendados no existen.',
            'respuesta_cliente.in' => 'El valor para la respuesta del cliente no es válido.',
            'estado.required' => 'El campo estado es obligatorio.',
            'estado.in' => 'El valor del campo estado no es válido.',
        ];
    }
}