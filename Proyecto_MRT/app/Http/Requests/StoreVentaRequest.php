<?php

namespace App\Http\Requests;

use App\Enums\MetodoPagoEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreVentaRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'comprobante_id' => ['required', 'exists:comprobantes,id'],
            'metodo_pago' => ['required', new Enum(MetodoPagoEnum::class)],
            'subtotal' => ['required', 'numeric', 'min:0'], // Changed min to 0, as subtotal can be 0 initially
            'impuesto' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'monto_recibido' => ['required', 'numeric', 'min:0'], // Changed min to 0
            'vuelto_entregado' => ['required', 'numeric'], // Vuelto can be negative if not enough money is received

            // New validation rules for the array_items
            'array_items' => ['required', 'array', 'min:1'], // Must have at least one item
            'array_items.*.id' => ['required', 'numeric'], // The ID of the product or service
            'array_items.*.tipo' => ['required', 'in:producto,servicio'], // 'producto' or 'servicio'
            'array_items.*.cantidad' => ['required', 'numeric', 'min:1'], // Quantity must be at least 1
            'array_items.*.precio_unitario' => ['required', 'numeric', 'min:0.01'], // Price must be positive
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
            'array_items.required' => 'Debes agregar al menos un producto o servicio a la venta.',
            'array_items.min' => 'Debes agregar al menos un producto o servicio a la venta.',
            'array_items.*.id.required' => 'El ID del producto/servicio es requerido.',
            'array_items.*.id.numeric' => 'El ID del producto/servicio debe ser un número.',
            'array_items.*.tipo.required' => 'El tipo de ítem (producto o servicio) es requerido.',
            'array_items.*.tipo.in' => 'El tipo de ítem debe ser "producto" o "servicio".',
            'array_items.*.cantidad.required' => 'La cantidad del ítem es requerida.',
            'array_items.*.cantidad.numeric' => 'La cantidad del ítem debe ser un número.',
            'array_items.*.cantidad.min' => 'La cantidad del ítem debe ser al menos :min.',
            'array_items.*.precio_unitario.required' => 'El precio unitario del ítem es requerido.',
            'array_items.*.precio_unitario.numeric' => 'El precio unitario del ítem debe ser un número.',
            'array_items.*.precio_unitario.min' => 'El precio unitario del ítem debe ser al menos :min.',
            'cliente_id.required' => 'El cliente es obligatorio.',
            'comprobante_id.required' => 'El tipo de comprobante es obligatorio.',
            'metodo_pago.required' => 'El método de pago es obligatorio.',
            'subtotal.required' => 'El subtotal es obligatorio.',
            'subtotal.min' => 'El subtotal debe ser un valor positivo.',
            'impuesto.required' => 'El impuesto es obligatorio.',
            'total.required' => 'El total es obligatorio.',
            'monto_recibido.required' => 'El monto recibido es obligatorio.',
            'monto_recibido.min' => 'El monto recibido debe ser un valor positivo.',
            'vuelto_entregado.required' => 'El vuelto entregado es obligatorio.',
        ];
    }
}