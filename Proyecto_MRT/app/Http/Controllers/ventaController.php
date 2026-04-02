<?php

namespace App\Http\Controllers;

use App\Enums\MetodoPagoEnum;
use App\Enums\TipoPersonaEnum;
use App\Events\CreateVentaDetalleEvent;
use App\Events\CreateVentaEvent;
use App\Http\Requests\StoreVentaRequest;
use App\Models\ActivityLog;
use App\Models\AsignacionVehiculo;
use App\Models\Cliente;
use App\Models\Comprobante;
use App\Models\Documento;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Venta;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
// Barryvdh\DomPDF\Facade\Pdf; // <--- Ya no se usará en este método 'show', si la utilizas en otro controlador para PDF, déjala allí.

class VentaController extends Controller // La 'V' de VentaController se recomienda en mayúscula por convención PSR
{

    function __construct()
    {
        $this->middleware('permission:ver-venta|crear-venta|mostrar-venta|eliminar-venta', ['only' => ['index']]);
        $this->middleware('permission:crear-venta', ['only' => ['create', 'store']]);
        $this->middleware('permission:mostrar-venta', ['only' => ['show']]);
        //$this->middleware('permission:eliminar-venta', ['only' => ['destroy']]);
        $this->middleware('check-caja-aperturada-user', ['only' => ['create', 'store']]);
        $this->middleware('check-show-venta-user', ['only' => ['show']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $ventas = Venta::with(['comprobante','cliente.persona','user'])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('venta.index',compact('ventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $productos = Producto::join('inventario as i', function ($join) {
            $join->on('i.producto_id', '=', 'productos.id');
        })
            ->join('presentaciones as p', function ($join) {
                $join->on('p.id', '=', 'productos.presentacione_id');
            })
            ->select(
                'p.sigla',
                'productos.nombre',
                'productos.codigo',
                'productos.id',
                'i.cantidad',
                'productos.precio'
                )
            ->where('productos.estado', 1)
            ->where('i.cantidad', '>', 0)
            ->get();

            $asignaciones = AsignacionVehiculo::with([
            'recepcionVehiculo.vehiculo',
            'recepcionVehiculo.cliente.persona',
            'productos', // Correcto: Relación BelongsToMany a Productos
            'servicios'  // Correcto: Relación BelongsToMany a Servicios
        ])
            ->whereDoesntHave('venta')
            ->where('estado', 1)
            ->get();

        $clientes = Cliente::whereHas('persona', function ($query) {
            $query->where('estado', 1);
        })->get();
        $comprobantes = Comprobante::all();
        $optionsMetodoPago = MetodoPagoEnum::cases();
        $empresa = Empresa::first();
        $documentos = Documento::all();
        $optionsTipoPersona = TipoPersonaEnum::cases();

        return view('venta.create', compact('productos', 'clientes', 'comprobantes', 'optionsMetodoPago', 'empresa', 'documentos', 'optionsTipoPersona', 'asignaciones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVentaRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            // Preparar datos para la venta
            $ventaData = $request->validated();
            $ventaData['user_id'] = Auth::id(); // Asegúrate de que el user_id se establezca
            $ventaData['fecha_hora'] = now(); // O el campo de fecha que estés usando

            // Inicializar asignacion_vehiculo_id a null por defecto
            $ventaData['asignacion_vehiculo_id'] = null;

            // Determinar si la venta incluye una asignación de vehículo.
            $items = $request->get('array_items');

            // Verificar si hay exactamente un ítem y es un servicio de asignación
            if (count($items) === 1 && $items[0]['tipo'] === 'servicio') {
                // Validar que la asignación no esté ya en otra venta (doble chequeo de seguridad)
                $asignacionId = $items[0]['id'];
                $asignacion = AsignacionVehiculo::find($asignacionId);
                if ($asignacion && $asignacion->venta_id) {
                    throw new Exception("La asignación de vehículo {$asignacion->codigo} ya ha sido facturada.");
                }
                $ventaData['asignacion_vehiculo_id'] = $asignacionId;
            }


            // Crear la venta
            $venta = Venta::create($ventaData);

            // Procesar cada ítem de la venta
            foreach ($items as $item) {
                if ($item['tipo'] === 'producto') {
                    $productoId = $item['id'];
                    $cantidad = $item['cantidad'];
                    $precioVenta = $item['precio_unitario'];

                    // Vincular producto a la venta y descontar inventario
                    $venta->productos()->syncWithoutDetaching([
                        $productoId => [
                            'cantidad' => $cantidad,
                            'precio_venta' => $precioVenta
                        ]
                    ]);

                    // Despachar evento para actualizar inventario (si tu evento ya lo hace)
                    CreateVentaDetalleEvent::dispatch(
                        $venta,
                        $productoId,
                        $cantidad,
                        $precioVenta
                    );
                } elseif ($item['tipo'] === 'servicio') {
                    $asignacionId = $item['id'];
                    // Para servicios, la cantidad siempre es 1 y el precio es el costo total de la asignación
                    $precioVenta = $item['precio_unitario']; // Esto es el costo_total de la asignación

                    // Ahora, necesitamos descontar los productos que se usaron en esa asignación de vehículo.
                    $asignacion = AsignacionVehiculo::with('productos.inventario')->find($asignacionId);

                    if (!$asignacion) {
                        throw new Exception("Asignación de vehículo no encontrada: {$asignacionId}");
                    }


                    // Iterar sobre los productos usados en la asignación y descontarlos del inventario
                    foreach ($asignacion->productos as $productoAsignado) { // Cambié el nombre de la variable para mayor claridad
                        $producto = $productoAsignado; // 'productoAsignado' es una instancia del modelo Producto
                        $cantidadUsada = $productoAsignado->pivot->cantidad; // Accede a la cantidad desde la tabla pivote

                        if ($producto && $producto->inventario) {
                            $inventario = $producto->inventario;
                            if ($inventario->cantidad < $cantidadUsada) {
                                throw new Exception("Inventario insuficiente para el producto '{$producto->nombre}' (ID: {$producto->id}) usado en la asignación.");
                            }
                            $inventario->decrement('cantidad', $cantidadUsada);

                            // Registrar este producto de la asignación en la venta_producto también
                            $venta->productos()->syncWithoutDetaching([
                                $producto->id => [
                                    'cantidad' => $cantidadUsada,
                                    'precio_venta' => 0 // El precio ya se considera en el costo_total de la asignación
                                ]
                            ]);

                            CreateVentaDetalleEvent::dispatch(
                                $venta,
                                $producto->id,
                                $cantidadUsada,
                                0 // No se cobra extra por estos productos
                            );
                        } else {
                            throw new Exception("Producto o inventario no encontrado para ID {$productoAsignado->id} en la asignación.");
                        }
                    }

                    // Marcar la asignación como "facturada"
                    if (isset($ventaData['asignacion_vehiculo_id']) && $ventaData['asignacion_vehiculo_id'] == $asignacionId) {
                        $asignacion->update(['venta_id' => $venta->id]);
                    }
                }
            }

            // Despachar evento principal de venta
            CreateVentaEvent::dispatch($venta);

            DB::commit();
            ActivityLogService::log('Creación de una venta', 'Ventas', $request->validated());

            return redirect()->route('movimientos.index', ['caja_id' => $venta->caja_id])
                ->with('success', 'Venta registrada');
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Error al crear la venta', ['error' => $e->getMessage()]);
            return redirect()->route('ventas.index')->with('error', '¡Ups! La venta no se pudo crear: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta): View // <--- El tipo de retorno ahora es View
    {
        $empresa = Empresa::first();

        // Simplemente retorna la vista HTML para mostrar los detalles de la venta
        return view('venta.show', compact('venta', 'empresa'));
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
    public function destroy(string $id)
    {
        /*Venta::where('id',$id)
        ->update([
            'estado' => 0
        ]);

        return redirect()->route('ventas.index')->with('success','Venta eliminada');*/
    }
}
