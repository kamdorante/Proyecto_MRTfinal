<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmpleadoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // La autorización real se maneja en el middleware del controlador.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Estas reglas corresponden ÚNICAMENTE al esquema de la tabla 'empleados' que proporcionaste:
        // id, razon_social, cargo, img_path, created_at, updated_at.
        // Si tu tabla 'empleados' tiene más campos (ej. email, telefono, puesto, salario, etc.),
        // DEBES añadir esas columnas a tu base de datos y luego agregar las reglas correspondientes aquí.
        return [
            'razon_social' => ['required', 'string', 'max:255'],
            'cargo' => ['nullable', 'string', 'max:50'], // Ajusta max a la longitud de tu columna 'cargo'
            'img' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'], // Para la imagen
        ];
    }

    /**
     * Permite personalizar los mensajes de error de validación.
     */
    public function messages(): array
    {
        return [
            'razon_social.required' => 'El nombre y apellido del empleado es obligatorio.',
            'razon_social.max' => 'El nombre y apellido no debe exceder los 255 caracteres.',
            'cargo.max' => 'El cargo no debe exceder los 50 caracteres.',
            'img.image' => 'El archivo debe ser una imagen.',
            'img.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif, svg.',
            'img.max' => 'La imagen no debe pesar más de 2MB.',
        ];
    }
}
