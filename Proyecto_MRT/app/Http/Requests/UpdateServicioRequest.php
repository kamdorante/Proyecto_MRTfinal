<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServicioRequest extends FormRequest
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
         $servicio = $this->route('servicio');
        return [
            'codigo' => 'nullable|unique:servicios,codigo,'.$servicio->id.'|max:50',
            'nombre' => 'required|unique:servicios,nombre,'.$servicio->id.'|max:255',
            'descripcion' => 'nullable|max:255',
            'precio_estimado' => 'nullable|max:255',
            'duracion_estimada' => 'nullable|max:255',
            'img_path' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'categoria_id' => 'required|integer|exists:categorias,id'
        ];
    }

    public function attributes()
    {
        return [
            'categoria_id' => 'categoria'
        ];
    }
}