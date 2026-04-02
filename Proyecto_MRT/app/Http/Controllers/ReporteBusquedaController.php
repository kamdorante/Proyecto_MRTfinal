<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Categoria;
use App\Models\Presentacione;
use App\Models\Caracteristica;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Empresa; // Necesaria si usas $empresa en la vista del PDF

class ReporteBusquedaController extends Controller
{
    public function __construct()
    {
        // Se ha eliminado/comentado la línea del middleware de permisos.
        // Esto significa que cualquier usuario autenticado podrá acceder a este reporte.
        // $this->middleware('permission:ver-reportes-busqueda', ['only' => ['index', 'search']]);
    }

    /**
     * Muestra el formulario de búsqueda de reportes.
     * Esta función se ejecuta cuando el usuario accede a la URL por primera vez
     * o cuando limpia los filtros.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        // Carga las marcas, categorías y presentaciones activas para los filtros del formulario.
        // Se utiliza whereHas para filtrar por el estado de la característica asociada.
        $marcas = Marca::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();
        $categorias = Categoria::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();
        $presentaciones = Presentacione::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();

        // Inicializa las variables que se pasarán a la vista cuando no hay búsqueda (primera carga).
        $productos = collect(); // Colección vacía de productos
        $query = null; // Término de búsqueda
        $marcaId = null;
        $categoriaId = null;
        $presentacionId = null;
        $minPrice = null;
        $maxPrice = null;
        $estado = null;

        // Pasa las variables a la vista 'reportes.busqueda'.
        return view('reportes.busqueda', compact('productos', 'query', 'marcas', 'categorias', 'presentaciones', 'marcaId', 'categoriaId', 'presentacionId', 'minPrice', 'maxPrice', 'estado'));
    }

    /**
     * Realiza la búsqueda de productos y muestra los resultados.
     * Esta función se ejecuta cuando el usuario envía el formulario de búsqueda.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Contracts\View\View
     */
    public function search(Request $request): View
    {
        // Obtiene los parámetros de búsqueda y filtro del request.
        $query = $request->input('query'); // Término de búsqueda principal (ej. "Toyota")
        $marcaId = $request->input('marca_id');
        $categoriaId = $request->input('categoria_id');
        $presentacionId = $request->input('presentacion_id');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $estado = $request->input('estado'); // Estado del producto (activo/inactivo)

        // Construcción de la consulta base para productos
        $productosQuery = Producto::query()
            // Realiza uniones (JOINs) con las tablas relacionadas para poder acceder a sus datos
            // para la búsqueda de texto completo y para mostrar en los resultados.
            ->leftJoin('marcas as m', 'productos.marca_id', '=', 'm.id')
            ->leftJoin('modelos as mod', 'productos.modelo_id', '=', 'mod.id')
            ->leftJoin('categorias as cat', 'productos.categoria_id', '=', 'cat.id')
            ->leftJoin('presentaciones as pres', 'productos.presentacione_id', '=', 'pres.id') // Para la sigla de Presentación

            // Uniones con la tabla 'caracteristicas' para obtener los nombres reales
            // de marcas, modelos y categorías, ya que sus nombres están en 'caracteristicas'.
            ->leftJoin('caracteristicas as car_m', 'm.caracteristica_id', '=', 'car_m.id') // Característica de Marca
            ->leftJoin('caracteristicas as car_mod', 'mod.caracteristica_id', '=', 'car_mod.id') // Característica de Modelo
            ->leftJoin('caracteristicas as car_cat', 'cat.caracteristica_id', '=', 'car_cat.id') // Característica de Categoría

            // Selecciona las columnas de productos y añade las columnas de los nombres
            // de las características y la sigla de presentación con alias.
            // Esto permite acceder directamente a $producto->marca_nombre, etc., en la vista.
            ->select(
                'productos.*',
                'car_m.nombre as marca_nombre',
                'car_mod.nombre as modelo_nombre',
                'car_cat.nombre as categoria_nombre',
                'pres.sigla as presentacion_sigla'
            )
            // Carga las relaciones de inventario y ubicación para mostrar el stock.
            ->with(['inventario.ubicacione']);

        // Aplica la lógica de búsqueda de texto completo (MATCH AGAINST) si hay un término de búsqueda
        if (!empty($query)) {
            // Prepara el término de búsqueda para el modo booleano de MySQL Full-Text Search.
            $searchTerm = '+' . implode('* +', explode(' ', $query)) . '*';

            $productosQuery->addSelect(
                DB::raw("
                    (
                        MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_m.nombre, car_m.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_mod.nombre, car_mod.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_cat.nombre, car_cat.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(pres.sigla) AGAINST('{$searchTerm}' IN BOOLEAN MODE)
                    ) as score
                ")
            );

            $productosQuery->whereRaw(
                "
                MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_m.nombre, car_m.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_mod.nombre, car_mod.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_cat.nombre, car_cat.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(pres.sigla) AGAINST('{$searchTerm}' IN BOOLEAN MODE)
                "
            )
            ->having('score', '>', 0)
            ->orderByDesc('score');
        }

        // Aplica filtros adicionales según los parámetros del request.
        $productosQuery->when($marcaId, fn($q) => $q->where('productos.marca_id', $marcaId))
                        ->when($categoriaId, fn($q) => $q->where('productos.categoria_id', $categoriaId))
                        ->when($presentacionId, fn($q) => $q->where('productos.presentacione_id', $presentacionId))
                        ->when($minPrice, fn($q) => $q->where('productos.precio', '>=', $minPrice))
                        ->when($maxPrice, fn($q) => $q->where('productos.precio', '<=', $maxPrice))
                        ->when(isset($estado) && $estado !== '', fn($q) => $q->where('productos.estado', $estado));

        // Ejecuta la consulta y obtiene la colección de productos.
        $productos = $productosQuery->get();

        // Vuelve a cargar las listas de marcas, categorías y presentaciones activas
        // para que los dropdowns del formulario de búsqueda mantengan sus opciones.
        $marcas = Marca::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();
        $categorias = Categoria::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();
        $presentaciones = Presentacione::whereHas('caracteristica', function($query) {
            $query->where('estado', 1);
        })->get();

        // Pasa todos los datos a la vista.
        return view('reportes.busqueda', compact('productos', 'query', 'marcas', 'categorias', 'presentaciones', 'marcaId', 'categoriaId', 'presentacionId', 'minPrice', 'maxPrice', 'estado'));
    }

    /**
     * Exporta el reporte de búsqueda de productos a PDF.
     * Reutiliza la lógica de búsqueda para obtener los mismos datos.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request)
    {
        // Obtiene los parámetros de búsqueda y filtro del request, igual que en ReporteBusquedaController.
        $query = $request->input('query');
        $marcaId = $request->input('marca_id');
        $categoriaId = $request->input('categoria_id');
        $presentacionId = $request->input('presentacion_id');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $estado = $request->input('estado');

        // Construcción de la consulta base para productos, replicando la lógica de ReporteBusquedaController.
        $productosQuery = Producto::query()
            // Uniones necesarias para acceder a los nombres en la tabla 'caracteristicas'
            ->leftJoin('marcas as m', 'productos.marca_id', '=', 'm.id')
            ->leftJoin('modelos as mod', 'productos.modelo_id', '=', 'mod.id')
            ->leftJoin('categorias as cat', 'productos.categoria_id', '=', 'cat.id')
            ->leftJoin('presentaciones as pres', 'productos.presentacione_id', '=', 'pres.id') // Para la sigla

            // Uniones con la tabla 'caracteristicas' para obtener los nombres reales
            ->leftJoin('caracteristicas as car_m', 'm.caracteristica_id', '=', 'car_m.id') // Característica de Marca
            ->leftJoin('caracteristicas as car_mod', 'mod.caracteristica_id', '=', 'car_mod.id') // Característica de Modelo
            ->leftJoin('caracteristicas as car_cat', 'cat.caracteristica_id', '=', 'car_cat.id') // Característica de Categoría

            // Selecciona las columnas de productos y las columnas de los nombres con alias.
            ->select(
                'productos.*',
                'car_m.nombre as marca_nombre',
                'car_mod.nombre as modelo_nombre',
                'car_cat.nombre as categoria_nombre',
                'pres.sigla as presentacion_sigla'
            )
            // Carga las relaciones de inventario y ubicación para mostrar el stock en el PDF.
            ->with(['inventario.ubicacione']);

        // Aplica la lógica de búsqueda de texto completo (MATCH AGAINST) si hay un término de búsqueda.
        if (!empty($query)) {
            $searchTerm = '+' . implode('* +', explode(' ', $query)) . '*';

            $productosQuery->addSelect(
                DB::raw("
                    (
                        MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_m.nombre, car_m.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_mod.nombre, car_mod.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(car_cat.nombre, car_cat.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) +
                        MATCH(pres.sigla) AGAINST('{$searchTerm}' IN BOOLEAN MODE)
                    ) as score
                ")
            );

            $productosQuery->whereRaw(
                "
                MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_m.nombre, car_m.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_mod.nombre, car_mod.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(car_cat.nombre, car_cat.descripcion) AGAINST('{$searchTerm}' IN BOOLEAN MODE) OR
                MATCH(pres.sigla) AGAINST('{$searchTerm}' IN BOOLEAN MODE)
                "
            )
            ->having('score', '>', 0)
            ->orderByDesc('score');
        }

        // Aplica filtros adicionales según los parámetros del request.
        $productosQuery->when($marcaId, fn($q) => $q->where('productos.marca_id', $marcaId))
                        ->when($categoriaId, fn($q) => $q->where('productos.categoria_id', $categoriaId))
                        ->when($presentacionId, fn($q) => $q->where('productos.presentacione_id', $presentacionId))
                        ->when($minPrice, fn($q) => $q->where('productos.precio', '>=', $minPrice))
                        ->when($maxPrice, fn($q) => $q->where('productos.precio', '<=', $maxPrice))
                        ->when(isset($estado) && $estado !== '', fn($q) => $q->where('productos.estado', $estado));

        // Obtiene la colección de productos.
        $productos = $productosQuery->get();
        $empresa = Empresa::first(); // Obtener datos de la empresa

        // Carga la vista PDF con los productos y el término de búsqueda.
        $pdf = Pdf::loadView('reportes.pdf.busqueda_productos', compact('productos', 'query', 'empresa'));

        // Define el nombre del archivo PDF a descargar.
        $filename = 'reporte_busqueda_productos_' . now()->format('Ymd_His') . '.pdf';

        // --- ¡AQUÍ ESTÁ EL CAMBIO! ---
        return $pdf->stream($filename); // Cambiado de download() a stream()
    }
}