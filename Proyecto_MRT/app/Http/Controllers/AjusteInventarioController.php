<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use App\Models\DetalleAjuste;
use App\Models\Producto;
use App\Models\Inventario;
use App\Models\Ubicacione; // Asegúrate de usar el nombre correcto del modelo
use App\Models\Kardex;
use App\Enums\TipoTransaccionEnum; // Asegúrate de que este Enum exista y sea accesible

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para las transacciones de base de datos
use Illuminate\Support\Facades\Auth; // Para obtener el usuario autenticado
use Illuminate\Validation\ValidationException; // Para manejar errores de validación
use Exception; // Para manejar errores generales
use Illuminate\Support\Facades\Log; // Para registrar errores

class AjusteInventarioController extends Controller
{
    /**
     * Muestra el formulario para realizar un ajuste de inventario.
     * Aquí cargaremos los productos y ubicaciones para que el usuario pueda seleccionarlos.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $productos = Producto::all(); // Opcional: cargar solo productos activos, etc.
        $ubicaciones = Ubicacione::all(); // Cargamos todas las ubicaciones

        return view('ajustes.create', compact('productos', 'ubicaciones'));
    }

    /**
     * Procesa la solicitud para guardar un nuevo ajuste de inventario.
     * Esto implica actualizar el inventario, crear registros de ajuste y en el Kardex.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validación de los datos de entrada
        try {
            $request->validate([
                'motivo' => 'required|string|max:255',
                'detalles' => 'required|array|min:1', // Debe haber al menos un detalle de ajuste
                'detalles.*.producto_id' => 'required|exists:productos,id',
                'detalles.*.ubicacion_id' => 'required|exists:ubicaciones,id',
                'detalles.*.cantidad_ajustada' => 'required|integer|min:-9999999|max:9999999', // Permite cantidades negativas y positivas
                'detalles.*.costo_unitario' => 'required|numeric|min:0', // Aseguramos que el costo unitario sea válido
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        // Usamos una transacción de base de datos para asegurar la atomicidad de la operación.
        // Si algo falla en cualquier punto, todo se revierte.
        DB::beginTransaction();

        try {
            // 2. Crear el registro principal del Ajuste
            $ajuste = Ajuste::create([
                'user_id' => Auth::id(), // Asigna el ID del usuario autenticado
                'motivo' => $request->motivo,
            ]);

            // 3. Procesar cada detalle del ajuste
            foreach ($request->detalles as $detalleData) {
                $producto = Producto::find($detalleData['producto_id']);
                $ubicacion = Ubicacione::find($detalleData['ubicacion_id']);

                if (!$producto || !$ubicacion) {
                    throw new Exception("Producto o Ubicación no encontrada.");
                }

                // Obtener el registro de inventario para este producto.
                // Asumimos que un producto tiene un único registro en la tabla 'inventario'
                // y que 'ubicacione_id' en la tabla 'inventario' es la ubicación principal o única.
                $inventario = Inventario::where('producto_id', $producto->id)->first();

                // Si no hay registro de inventario, lo creamos
                if (!$inventario) {
                    $inventario = Inventario::create([
                        'producto_id' => $producto->id,
                        'ubicacione_id' => $detalleData['ubicacion_id'], // Usa la ubicación del detalle
                        'cantidad' => 0, // Inicia en 0 para luego sumar o restar
                    ]);
                }

                $cantidadAnterior = $inventario->cantidad;
                $cantidadAjustada = $detalleData['cantidad_ajustada'];
                $cantidadFinal = $cantidadAnterior + $cantidadAjustada;

                // Verificar que el saldo final no sea negativo, a menos que tu negocio lo permita
                if ($cantidadFinal < 0) {
                    throw new Exception("El ajuste resultaría en una cantidad negativa para el producto '{$producto->nombre}'.");
                }

                // 4. Actualizar la cantidad en la tabla 'inventario'
                $inventario->cantidad = $cantidadFinal;
                $inventario->save();

                // 5. Crear el registro en DetalleAjuste
                DetalleAjuste::create([
                    'ajuste_id' => $ajuste->id,
                    'producto_id' => $producto->id,
                    'ubicacion_id' => $ubicacion->id, // Usa la ubicación del detalle
                    'cantidad_anterior' => $cantidadAnterior,
                    'cantidad_ajustada' => $cantidadAjustada,
                    'cantidad_final' => $cantidadFinal,
                ]);

                // 6. Crear el registro en Kardex
                $kardexData = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidadAjustada, // Cantidad que entra/sale del ajuste
                    'costo_unitario' => $detalleData['costo_unitario'],
                    'motivo_ajuste' => $request->motivo, // Pasamos el motivo para la descripción del Kardex
                    'user_id' => Auth::id(), // Asegúrate de pasar el user_id al Kardex
                    'ubicacion_id' => $ubicacion->id, // Pasa la ubicación al Kardex
                ];

                // Instanciamos el modelo Kardex para usar su método crearRegistro
                $kardex = new Kardex();
                $kardex->crearRegistro($kardexData, TipoTransaccionEnum::Ajuste);
            }

            DB::commit(); // Confirmar todas las operaciones si todo fue bien

            // ¡¡¡CAMBIO CLAVE AQUÍ!!! Redireccionar al index del inventario con mensaje de éxito
            return redirect()->route('inventario.index')->with('success', 'Ajuste de inventario realizado con éxito.');

        } catch (Exception $e) {
            DB::rollBack(); // Revertir todas las operaciones si algo falla
            Log::error('Error al realizar ajuste de inventario: ' . $e->getMessage(), ['request' => $request->all(), 'exception' => $e]);
            return redirect()->back()->with('error', 'Error al realizar el ajuste de inventario: ' . $e->getMessage())->withInput();
        }
    }
}
