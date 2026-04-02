<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTipoProductoRequest extends FormRequest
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
     */
    public function rules(): array
    {
        // Obtener el ID del TipoProducto actual para ignorarlo en la regla unique
        // Asegúrate que el Route Model Binding en el controlador pasa el modelo como $tipos_producto
        $tipoProductoId = $this->route('tipos_producto') ? $this->route('tipos_producto')->id : null;

        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                // La regla unique debe ignorar el ID del registro que se está editando
                Rule::unique('tipos_producto', 'nombre')->ignore($tipoProductoId),
            ],
            'descripcion' => ['nullable', 'string', 'max:500'],
            // <<-- ¡IMPORTANTE: LA REGLA 'estado' HA SIDO ELIMINADA DE AQUÍ!
            // 'estado' => ['required', 'boolean'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del tipo de producto es obligatorio.',
            'nombre.unique' => 'Ya existe un tipo de producto con este nombre. Por favor, elige otro.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no debe exceder los 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no debe exceder los 500 caracteres.',
            // <<-- ¡IMPORTANTE: LOS MENSAJES DE ERROR DE 'estado' HAN SIDO ELIMINADOS DE AQUÍ!
            // 'estado.required' => 'El estado del tipo de producto es obligatorio.',
            // 'estado.boolean' => 'El estado debe ser un valor verdadero o falso.',
        ];
    }

    // EL MÉTODO prepareForValidation() YA NO ES NECESARIO AQUÍ (si alguna vez lo tuviste para 'estado')
}
