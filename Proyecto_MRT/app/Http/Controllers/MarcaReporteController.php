<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;    // Necesitamos el modelo Venta para consultar las ventas
use App\Models\Producto; // Necesitamos el modelo Producto para sus detalles (y su relación a Marca)
use App\Models\Marca;    // Necesitamos el modelo Marca para sus detalles (y su relación a Caracteristica)
use App\Models\Caracteristica; // Necesitamos el modelo Caracteristica para obtener el nombre de la marca
use Carbon\Carbon;       // Para trabajar con fechas
use Illuminate\Contracts\View\View; // Para el tipo de retorno de la vista

class MarcaReporteController extends Controller
{
    /**
     * Muestra el reporte de las marcas más vendidas.
     * Incluye filtros por rango de fechas.
     */
    public function mostSoldBrands(Request $request): View
    {
        // Validar las fechas si vienen en el request
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // Inicializamos la colección de marcas vendidas como vacía por defecto
        $marcasVendidas = collect();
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

            // *** CAMBIO CLAVE AQUÍ: Eager load las relaciones anidadas para obtener el nombre de la marca ***
            // Cargamos las ventas con sus productos asociados, y para cada producto,
            // cargamos su marca y la característica de esa marca (para obtener el nombre).
            $ventasConProductos = $query->with([
                'productos',
                'productos.marca.caracteristica' // Carga Producto -> Marca -> Caracteristica (para el nombre de la marca)
            ])->get();

            // Inicializar una colección temporal para acumular las ventas por marca
            $marcasAcumuladas = collect();

            // Iterar sobre cada venta y luego sobre cada producto dentro de esa venta
            foreach ($ventasConProductos as $venta) {
                foreach ($venta->productos as $producto) {
                    // Asegurarse de que el producto tiene una marca y que esa marca tiene una característica asociada
                    if ($producto->marca && $producto->marca->caracteristica) {
                        $marcaId = $producto->marca->id;
                        $marcaNombre = $producto->marca->caracteristica->nombre; // Acceder al nombre de la marca desde Caracteristica
                        $cantidad = $producto->pivot->cantidad;
                        $precioVenta = $producto->pivot->precio_venta;
                        $ingresoPorProducto = $cantidad * $precioVenta; // Calcular el ingreso por este producto

                        // Si la marca ya ha sido procesada, actualizar sus totales
                        if ($marcasAcumuladas->has($marcaId)) {
                            $existing = $marcasAcumuladas->get($marcaId);
                            $existing['cantidad_total'] += $cantidad;
                            $existing['ingreso_total'] += $ingresoPorProducto;
                            $marcasAcumuladas->put($marcaId, $existing);
                        } else {
                            // Si es una marca nueva, añadirla a la colección
                            $marcasAcumuladas->put($marcaId, [
                                'nombre' => $marcaNombre,
                                'cantidad_total' => $cantidad,
                                'ingreso_total' => $ingresoPorProducto,
                            ]);
                        }
                    }
                }
            }

            // Ordenar las marcas de mayor a menor cantidad total vendida para obtener las "más vendidas"
            $marcasVendidas = $marcasAcumuladas->sortByDesc('cantidad_total')->values();
        }

        // Retornar la vista con los datos procesados y la bandera de búsqueda
        return view('marcas_mas_vendidas.index', compact('marcasVendidas', 'fechaInicio', 'fechaFin', 'busquedaRealizada'));
    }
}