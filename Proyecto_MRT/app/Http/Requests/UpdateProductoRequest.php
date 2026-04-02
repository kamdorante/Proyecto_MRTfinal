<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // No es estrictamente necesario para modelo_id, pero se mantiene si lo usas en otros campos.

class UpdateProductoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string >
     */
    public function rules(): array
    {
        $producto = $this->route('producto'); // Obtiene el producto que se está editando
        return [
            'codigo' => 'nullable|unique:productos,codigo,'.$producto->id.'|max:50',
            'nombre' => 'required|unique:productos,nombre,'.$producto->id.'|max:255',
            'descripcion' => 'nullable|max:255',
            'img_path' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'marca_id' => 'required|integer|exists:marcas,id',
            'presentacione_id' => 'required|integer|exists:presentaciones,id',
            'categoria_id' => 'required|integer|exists:categorias,id',
            'modelo_id' => 'required|integer|exists:modelos,id' // <-- ¡Agregado!
            // Si el modelo es obligatorio, cambia 'nullable' a 'required'.
        ];
    }

    public function attributes()
    {
        return [
            'marca_id' => 'marca',
            'presentacione_id' => 'presentación',
            'categoria_id' => 'categoría',
            'modelo_id' => 'modelo' // <-- ¡Agregado!
        ];
    }

    public function messages()
    {
        return [
            // Puedes agregar mensajes personalizados para 'modelo_id' aquí si lo deseas.
        ];
    }
}