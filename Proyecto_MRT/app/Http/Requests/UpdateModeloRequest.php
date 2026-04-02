<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Importar Rule

class UpdateModeloRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        
        return true;
    }


    public function rules(): array
    {
        // Obtener el ID del modelo que se está actualizando
        // tenmos que tener route model binding esté funcionando (Modelo $modelo en el método update del controlador)
        $modeloId = $this->route('modelo')->id;
        $caracteristicaId = $this->route('modelo')->caracteristica_id;

        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('caracteristicas', 'nombre')->ignore($caracteristicaId),
            ],
            'descripcion' => 'nullable|string|max:255',
            'marca_id' => 'required|integer|exists:marcas,id',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'marca_id' => 'marca',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.max' => 'El nombre no debe exceder los :max caracteres.',
            'nombre.unique' => 'Ya existe un modelo con este nombre. Por favor, elige otro.',
            'descripcion.max' => 'La descripción no debe exceder los :max caracteres.',
            'marca_id.required' => 'Debe seleccionar una marca para el modelo.',
            'marca_id.integer' => 'El ID de la marca debe ser un número entero.',
            'marca_id.exists' => 'La marca seleccionada no es válida.',
        ];
    }
}