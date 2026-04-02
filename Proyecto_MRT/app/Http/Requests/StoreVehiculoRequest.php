<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehiculoRequest extends FormRequest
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
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'modelo_id' => ['required', 'exists:modelos,id'],
            'año' => ['required', 'string', 'max:4'], // Si es un año, puede ser string o numeric
            'placa' => ['required', 'string', 'max:10', 'unique:vehiculos,placa'],
            'color' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string']
        ];
    }
}