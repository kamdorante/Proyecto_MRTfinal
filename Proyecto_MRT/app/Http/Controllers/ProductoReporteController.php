<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;    // Necesitamos el modelo Venta para consultar las ventas
use App\Models\Producto; // Necesitamos el modelo Producto para sus detalles
use Carbon\Carbon;       // Para trabajar con fechas
use Illuminate\Contracts\View\View; // Para el tipo de retorno de la vista

class ProductoReporteController extends Controller
{
    /**
     * Muestra el reporte de productos más vendidos.
     * Incluye filtros por rango de fechas.
     */
    public function mostSoldProducts(Request $request): View
    {
        // Validar las fechas si vienen en el request
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // Inicializamos la colección de productos más vendidos como vacía por defecto
        $productosMasVendidos = collect();
        // Bandera para saber si ya se realizó una búsqueda (para controlar la visibilidad de la tabla)
        $busquedaRealizada = $request->has('fecha_inicio') || $request->has('fecha_fin') || $request->has('buscar');

        // Solo realizamos la consulta y el procesamiento si se ha activado la búsqueda
        if ($busquedaRealizada) {
            // Construir la consulta base para las ventas
            $query = Venta::query();

            // Aplicar los filtros de fecha si existen
            if ($fechaInicio) {
                $query->whereDate('fecha_hora', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                // Usar endOfDay para incluir todas las ventas hasta el final del día final
                $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
            }

            // *** CAMBIO CLAVE AQUÍ: Eager load las relaciones anidadas para obtener el nombre de la característica ***
            $ventasConProductos = $query->with([
                'productos',
                'productos.categoria.caracteristica', // Carga Producto -> Categoria -> Caracteristica
                'productos.marca.caracteristica'      // Carga Producto -> Marca -> Caracteristica
            ])->get();

            // Inicializar una colección temporal para acumular los productos vendidos
            $productosVendidosAcumulados = collect();

            // Iterar sobre cada venta y luego sobre cada producto dentro de esa venta
            foreach ($ventasConProductos as $venta) {
                foreach ($venta->productos as $producto) {
                    // Acceder a la cantidad y precio de venta desde la tabla pivote
                    $cantidad = $producto->pivot->cantidad;
                    $precioVenta = $producto->pivot->precio_venta;
                    $ingresoPorProducto = $cantidad * $precioVenta; // Calcular el ingreso por este producto en esta venta

                    // Si el producto ya ha sido procesado, actualizar sus totales
                    if ($productosVendidosAcumulados->has($producto->id)) {
                        $existing = $productosVendidosAcumulados->get($producto->id);
                        $existing['cantidad_total'] += $cantidad;
                        $existing['ingreso_total'] += $ingresoPorProducto;
                        $productosVendidosAcumulados->put($producto->id, $existing);
                    } else {
                        // Si es un producto nuevo, añadirlo a la colección
                        $productosVendidosAcumulados->put($producto->id, [
                            'nombre' => $producto->nombre,
                            'codigo' => $producto->codigo,
                            'cantidad_total' => $cantidad,
                            'ingreso_total' => $ingresoPorProducto,
                            // *** CAMBIO CLAVE AQUÍ: Acceder al nombre a través de caracteristica ***
                            'categoria' => $producto->categoria->caracteristica->nombre ?? 'N/A',
                            'marca' => $producto->marca->caracteristica->nombre ?? 'N/A',
                        ]);
                    }
                }
            }

            // Ordenar los productos de mayor a menor cantidad vendida para obtener los "más vendidos"
            $productosMasVendidos = $productosVendidosAcumulados->sortByDesc('cantidad_total')->values();
        }

        // Retornar la vista con los datos procesados y la bandera de búsqueda
        return view('productos_mas_vendidos.index', compact('productosMasVendidos', 'fechaInicio', 'fechaFin', 'busquedaRealizada'));
    }
}