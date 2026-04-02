<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; 

class StoreModeloRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta solicitud.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        
        return true;
    }

    
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',  
                'string',    
                'max:255',   
               
                Rule::unique('caracteristicas', 'nombre')
            ],
            'descripcion' => [
                'nullable',  
                'string',    
                'max:1000'   
            ],
            'marca_id' => [
                'required',  
                'integer',   
                'exists:marcas,id'
            ]
        ];
    }

    /**
     * Obtiene los mensajes de error personalizados 
     * esto si falla
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del modelo es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto válida.',
            'nombre.max' => 'El nombre no debe exceder los :max caracteres.',
            'nombre.unique' => 'Ya existe un modelo con este nombre. Por favor, elige otro.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',
            'descripcion.max' => 'La descripción no debe exceder los :max caracteres.',

            'marca_id.required' => 'Debes seleccionar una marca para el modelo.',
            'marca_id.integer' => 'El ID de la marca no es válido.',
            'marca_id.exists' => 'La marca seleccionada no existe en nuestros registros.',
        ];
    }
}