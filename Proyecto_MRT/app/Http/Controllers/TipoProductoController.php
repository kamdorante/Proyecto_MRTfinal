<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoProductoRequest;
use App\Http\Requests\UpdateTipoProductoRequest;
use App\Models\TipoProducto;
use App\Services\ActivityLogService; // Suponiendo que tienes un servicio de logs
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request; // Para loguear errores
use Throwable; // Para capturar cualquier tipo de excepción

class TipoProductoController extends Controller
{
    function __construct()
    {
        // Puedes añadir middlewares de permisos aquí si los tienes configurados
        // COMENTADAS TEMPORALMENTE PARA FACILITAR LAS PRUEBAS
        // $this->middleware('permission:ver-tipo-producto|crear-tipo-producto|editar-tipo-producto|eliminar-tipo-producto', ['only' => ['index']]);
         //$this->middleware('permission:crear-tipo-producto', ['only' => ['create', 'store']]);
        // $this->middleware('permission:editar-tipo-producto', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:eliminar-tipo-producto', ['only' => ['destroy']]);
    }

    /**
     * Muestra una lista de los tipos de producto.
     */
    public function index(): View
    {
        $tiposProducto = TipoProducto::latest()->get(); // Obtiene todos los tipos de producto, ordenados por los más recientes
        return view('tipos_producto.index', compact('tiposProducto')); // 'tiposProducto' es el nombre de la colección en la vista
    }

    /**
     * Muestra el formulario para crear un nuevo tipo de producto.
     */
    public function create(): View
    {
        return view('tipos_producto.create');
    }

    /**
     * Almacena un nuevo tipo de producto en la base de datos.
     */
    public function store(StoreTipoProductoRequest $request): RedirectResponse
    {
        try {
            TipoProducto::create($request->validated()); // Crea el tipo de producto con los datos validados

            // Opcional: Registrar actividad
            // ActivityLogService::log('Creación de Tipo de Producto', 'Tipos de Producto', $request->validated());

            return redirect()->route('tipos_producto.index')->with('success', 'Tipo de producto creado con éxito.');
        } catch (Throwable $e) {
            Log::error('Error al crear tipo de producto: ' . $e->getMessage(), ['request' => $request->all()]);
            return redirect()->route('tipos_producto.index')->with('error', 'Error al crear el tipo de producto: ' . $e->getMessage());
        }
    }

    /**
     * Muestra los detalles de un tipo de producto específico (no se usará para este CRUD sencillo).
     */
    public function show(string $id)
    {
        // No implementado para este CRUD básico
    }

    /**
     * Muestra el formulario para editar un tipo de producto existente.
     * El parámetro $tipos_producto debe coincidir con el nombre del parámetro de la ruta ('tipos_producto').
     */
    public function edit(TipoProducto $tipos_producto): View // <<-- ¡CAMBIO CLAVE AQUÍ: $tipos_producto (en plural)!
    {
        // Laravel inyecta el modelo TipoProducto en la variable $tipos_producto
        return view('tipos_producto.edit', compact('tipos_producto')); // Pasamos la variable $tipos_producto a la vista
    }

    /**
     * Actualiza un tipo de producto existente en la base de datos.
     * El parámetro $tipos_producto debe coincidir con el nombre del parámetro de la ruta.
     */
    public function update(UpdateTipoProductoRequest $request, TipoProducto $tipos_producto): RedirectResponse // <<-- ¡CAMBIO CLAVE AQUÍ: $tipos_producto (en plural)!
    {
        try {
            $tipos_producto->update($request->validated()); // Actualiza el tipo de producto con los datos validados

            // Opcional: Registrar actividad
            // ActivityLogService::log('Actualización de Tipo de Producto', 'Tipos de Producto', $request->validated());

            return redirect()->route('tipos_producto.index')->with('success', 'Tipo de producto actualizado con éxito.');
        } catch (Throwable $e) {
            Log::error('Error al actualizar tipo de producto: ' . $e->getMessage(), ['request' => $request->all()]);
            return redirect()->route('tipos_producto.index')->with('error', 'Error al actualizar el tipo de producto: ' . $e->getMessage());
        }
    }

    /**
     * Desactiva (o reactiva) un tipo de producto cambiando su estado.
     * El parámetro $tipos_producto debe coincidir con el nombre del parámetro de la ruta.
     */
    public function destroy(TipoProducto $tipos_producto): RedirectResponse // <<-- ¡CAMBIO CLAVE AQUÍ: $tipos_producto (en plural)!
    {
        try {
            // Cambiamos el estado (0 = inactivo, 1 = activo)
            $newState = !$tipos_producto->estado; // Invierte el estado actual
            $tipos_producto->update(['estado' => $newState]);

            $action = $newState ? 'activado' : 'desactivado';
            // Opcional: Registrar actividad
            // ActivityLogService::log("{$action} Tipo de Producto", 'Tipos de Producto', ['id' => $tipos_producto->id, 'estado' => $newState]);

            return redirect()->route('tipos_producto.index')->with('success', "Tipo de producto {$tipos_producto->nombre} ha sido {$action} con éxito.");
        } catch (Throwable $e) {
            Log::error('Error al cambiar el estado del tipo de producto: ' . $e->getMessage(), ['id' => $tipos_producto->id]);
            return redirect()->route('tipos_producto.index')->with('error', 'Error al cambiar el estado del tipo de producto: ' . $e->getMessage());
        }
    }

    /**
     * Verifica si un nombre de tipo de producto ya existe.
     * Utilizado para validación en tiempo real vía AJAX.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verificarNombre(Request $request)
    {
        $nombre = $request->input('nombre');
        $ignoreId = $request->input('ignore_id'); // Para edición

        $query = TipoProducto::where('nombre', $nombre);

        // Si se proporciona un ignore_id (en edición), ignoramos ese registro
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }
}
