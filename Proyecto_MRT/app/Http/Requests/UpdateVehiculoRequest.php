<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehiculoRequest extends FormRequest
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
        // Obtener el ID del vehículo de la ruta.
        // Esto funciona cuando el parámetro de la ruta en web.php se llama 'vehiculo'
        // (ej. Route::resource('vehiculos', VehiculoController::class);)
        $vehiculoId = $this->route('vehiculo')->id ?? null;

        return [
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'modelo_id' => ['required', 'exists:modelos,id'],
            'año' => ['required', 'string', 'max:4'],
            'placa' => [
                'required',
                'string',
                'max:10',
                // Esta es la clave: La regla 'unique' ignora el registro del vehículo que se está actualizando.
                Rule::unique('vehiculos', 'placa')->ignore($vehiculoId),
            ],
            'color' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string']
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
            'cliente_id.required' => 'El campo cliente es obligatorio.',
            'cliente_id.integer' => 'El cliente debe ser un número entero.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
            'marca_id.required' => 'El campo marca es obligatorio.',
            'marca_id.integer' => 'La marca debe ser un número entero.',
            'marca_id.exists' => 'La marca seleccionada no es válida.',
            'modelo_id.required' => 'El campo modelo es obligatorio.',
            'modelo_id.exists' => 'El modelo seleccionado no es válido.',
            'año.required' => 'El campo año es obligatorio.',
            'año.string' => 'El año debe ser una cadena de texto.',
            'año.max' => 'El año no debe exceder los :max caracteres.',
            'placa.required' => 'El campo placa es obligatorio.',
            'placa.string' => 'La placa debe ser una cadena de texto.',
            'placa.max' => 'La placa no debe exceder los :max caracteres.',
            'placa.unique' => 'Esta placa ya ha sido registrada para otro vehículo.', // Mensaje claro para el usuario
            'color.string' => 'El color debe ser una cadena de texto.',
            'color.max' => 'El color no debe exceder los :max caracteres.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
        ];
    }
}