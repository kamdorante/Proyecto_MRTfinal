<?php

namespace App\Http\Controllers;

use App\Models\AsignacionVehiculo;
use App\Models\Diagnostico;
use App\Models\Empleado;
use App\Models\Producto;
use App\Models\RecepcionVehiculo;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AsignacionVehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $asignacionVehiculos = AsignacionVehiculo::with(['recepcionVehiculo.vehiculo', 
       'recepcionVehiculo.cliente', 'empleado'])->get();
      
        return view('asignacionVehiculo.index', compact('asignacionVehiculos'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        // Escenario 1: Filtrar por el campo 'estado' en recepcion_vehiculos
        $recepcionesPendientes = RecepcionVehiculo::where('estado', 1) // Suponiendo 1 es "activo"
                                                ->with(['diagnosticos', 'vehiculo.marca', 'vehiculo.modelo.caracteristica', 'cliente.persona']) // Carga las relaciones necesarias para la vista
                                                ->get();

      

        $empleados = Empleado::all();
        $servicios = Servicio::all();
        $productos = Producto::all();
        $nextCodigo = 'ASIG-' . Carbon::now()->format('YmdHis');

        return view('asignacionVehiculo.create', compact('recepcionesPendientes', 'empleados', 'servicios', 'productos', 'nextCodigo'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'recepcion_vehiculo_id' => 'required|exists:recepcion_vehiculos,id',
        'empleado_id' => 'required|exists:empleados,id',
        'codigo' => 'required|string|max:50|unique:asignacion_vehiculos,codigo',
        'fecha_asignacion' => 'required|date',
        'descripcion' => 'nullable|string|max:255',
        'servicios_ids' => 'nullable|array',
        'servicios_ids.*' => 'exists:servicios,id', // Valida que cada ID de servicio exista
        'productos_ids' => 'nullable|array',
        'productos_ids.*' => 'exists:productos,id', // Valida que cada ID de producto exista
        'productos_cantidades' => 'nullable|array',
        'productos_cantidades.*' => 'integer|min:1', // Valida que cada cantidad sea un entero > 0
    ]);

    // Crear la asignación de vehículo
    $asignacionVehiculo = AsignacionVehiculo::create([
        'recepcion_vehiculo_id' => $request->recepcion_vehiculo_id,
        'empleado_id' => $request->empleado_id,
        'codigo' => $request->codigo, 
        'descripcion' => $request->descripcion,
        'costo_total' => 0, // Se actualizará después de adjuntar servicios/productos o con JS
        'fecha_asignacion' => $request->fecha_asignacion,
        'estado' => 1, // Por defecto activo
    ]);

    // Adjuntar servicios (relación muchos a muchos)
    if ($request->has('servicios_ids')) {
        $asignacionVehiculo->servicios()->attach($request->servicios_ids);
    }

    // Adjuntar productos con sus cantidades (relación muchos a muchos con pivot)
    if ($request->has('productos_ids') && $request->has('productos_cantidades')) {
        $syncData = [];
        foreach ($request->productos_ids as $index => $productoId) {
            $syncData[$productoId] = ['cantidad' => $request->productos_cantidades[$index]];
        }
        $asignacionVehiculo->productos()->attach($syncData);
    }

    // Opcional: Recalcular y guardar costo_total después de adjuntar todo
    // Esto es importante si el costo total depende de los precios reales guardados en la DB
    // y no solo de lo que se muestra en JS.
    $totalCalculado = 0;
    foreach ($asignacionVehiculo->servicios as $servicio) {
        $totalCalculado += $servicio->precio_estimado;
    }
    foreach ($asignacionVehiculo->productos as $producto) {
        $totalCalculado += $producto->precio * $producto->pivot->cantidad;
    }
    $asignacionVehiculo->update(['costo_total' => $totalCalculado]);


    return redirect()->route('asignacionVehiculos.index')->with('success', 'Asignación de vehículo creada exitosamente!');
}

    /**
     * Display the specified resource.
     */
        public function show(AsignacionVehiculo $asignacionVehiculo)
    {
        // Cargar las relaciones necesarias para la vista de detalle
        $asignacionVehiculo->load([
            'recepcionVehiculo.cliente.persona',
            'recepcionVehiculo.vehiculo.marca.caracteristica',
            'recepcionVehiculo.vehiculo.modelo.caracteristica',
            'empleado',
            'servicios', // Relación con los servicios asignados
            'productos' // Relación con los productos asignados, incluyendo la tabla pivote para la cantidad
        ]);

        return view('asignacionVehiculo.show', compact('asignacionVehiculo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(AsignacionVehiculo $asignacion_vehiculo)
    {
        // En lugar de eliminar, cambia el estado
        if ($asignacion_vehiculo->estado == 1) {
            $asignacion_vehiculo->estado = 0; // Cambia a inactivo/finalizado/anulado
            $asignacion_vehiculo->save();
            return redirect()->route('asignacion-vehiculos.index')->with('success', 'Asignación finalizada/anulada exitosamente.');
        } else {
            $asignacion_vehiculo->estado = 1; // Reactiva la asignación
            $asignacion_vehiculo->save();
            return redirect()->route('asignacion-vehiculos.index')->with('success', 'Asignación reactivada exitosamente.');
        }
    }

    // Nuevo método para actualizar el estado (ejemplo, asegúrate de tener la ruta)
    public function updateStatus(Request $request, AsignacionVehiculo $asignacion_vehiculo)
    {
        $request->validate([
            'estado' => 'required|integer|in:0,1,2,3', // Valida los posibles valores de estado
        ]);

        $asignacion_vehiculo->update(['estado' => $request->estado]);

        return redirect()->route('asignacion-vehiculos.index')->with('success', 'Estado de la asignación actualizado.');
    }
}