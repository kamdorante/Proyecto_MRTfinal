<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\User;
use App\Models\Proveedore;
use App\Models\Comprobante;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Marca;
use App\Models\Caracteristica;
use App\Models\Kardex;
use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\AsignacionVehiculo;
use App\Models\Servicio;
use App\Models\Documento;
use App\Models\Empleado;
use App\Models\Diagnostico; // Importar el modelo Diagnostico
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RecepcionVehiculo;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Collection;


class ExportPDFController extends Controller
{

    public function exportPdfComprobanteVenta(Request $request)
    {
        $id = Crypt::decrypt($request->id);

        $venta = Venta::with([
            'comprobante',
            'cliente.persona.documento',
            'productos.presentacione',
            'user.empleado'
        ])->findOrFail($id);

        $empresa = Empresa::first();

        $tipoComprobante = strtolower($venta->comprobante->nombre ?? '');

        $vista = '';

        if (str_contains($tipoComprobante, 'factura')) {
            $vista = 'pdf.comprobante-venta';
        } elseif (str_contains($tipoComprobante, 'boleta')) {
            $vista = 'pdf.boleta_venta';
        } else {
            $vista = 'pdf.comprobante-venta';
            Log::warning("Tipo de comprobante desconocido: " . ($venta->comprobante->nombre ?? 'N/A') . ". Se usará la vista de factura por defecto.");
        }

        $pdf = Pdf::loadView($vista, compact('venta', 'empresa'));

        return $pdf->stream('comprobante_' . $venta->numero_comprobante . '.pdf');
    }


    public function exportPdfComprobanteProducto(Request $request)
    {
        $productos = Producto::all();
        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-producto', [
            'productos' => $productos,
            'empresa' => $empresa
        ]);

        return $pdf->stream('producto');
    }


    public function exportPdfComprobanteCliente()
    {
        $clientes = Cliente::with('persona.documento')->get();
        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-cliente', [
            'clientes' => $clientes,
            'empresa' => $empresa
        ]);

        return $pdf->stream('clientes-reporte.pdf');
    }


    public function exportPdfComprobanteProveedor()
    {
        $proveedores = Proveedore::with('persona.documento')->get();
        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-proveedor', [
            'proveedores' => $proveedores,
            'empresa' => $empresa
        ]);

        return $pdf->stream('proveedores-reporte.pdf');
    }


    public function exportPdfComprobanteKardex(Request $request)
    {
        $producto_id = $request->input('producto_id');

        if (!$producto_id) {
            return redirect()->back()->with('error', 'Debe seleccionar un producto para generar el reporte de Kardex.');
        }

        $producto = Producto::findOrFail($producto_id);

        $kardex = Kardex::where('producto_id', $producto_id)->orderBy('created_at', 'asc')->get();

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-kardex', [
            'producto' => $producto,
            'kardex' => $kardex,
            'empresa' => $empresa
        ]);

        return $pdf->stream('kardex-producto-' . $producto->codigo . '.pdf');
    }

    public function exportPdfReporteVentas(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $ventas = collect();

        if ($fechaInicio || $fechaFin) {
            $ventas = Venta::with(['user', 'cliente.persona', 'productos.presentacione'])
                ->when($fechaInicio, function ($query, $fechaInicio) {
                    $query->whereDate('fecha_hora', '>=', $fechaInicio);
                })
                ->when($fechaFin, function ($query, $fechaFin) {
                    $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
                })
                ->orderBy('fecha_hora', 'desc')
                ->get();
        }

        $totalVentas = $ventas->sum('total');
        $totalMontoRecibido = $ventas->sum('monto_recibido');
        $totalVueltoEntregado = $ventas->sum('vuelto_entregado');

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-venta-fecha', [
            'ventas' => $ventas,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'totalVentas' => $totalVentas,
            'totalMontoRecibido' => $totalMontoRecibido,
            'totalVueltoEntregado' => $totalVueltoEntregado,
            'empresa' => $empresa
        ]);

        $filename = 'reporte_ventas_'. ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de compras por rango de fechas.
     */
    public function exportPdfReporteCompras(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $compras = collect();

        if ($fechaInicio || $fechaFin) {
            $compras = Compra::with(['user', 'proveedore.persona', 'comprobante', 'productos.presentacione'])
                ->when($fechaInicio, function ($query, $fechaInicio) {
                    $query->whereDate('fecha_hora', '>=', $fechaInicio);
                })
                ->when($fechaFin, function ($query, $fechaFin) {
                    $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
                })
                ->orderBy('fecha_hora', 'desc')
                ->get();
        }

        $totalCompras = $compras->sum('total');
        $totalImpuesto = $compras->sum('impuesto');
        $totalSubtotal = $compras->sum('subtotal');

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-compra-fecha', [
            'compras' => $compras,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'totalCompras' => $totalCompras,
            'totalImpuesto' => $totalImpuesto,
            'totalSubtotal' => $totalSubtotal,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_compras_'. ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de productos más vendidos.
     */
    public function exportPdfMostSoldProducts(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $query = Venta::query();

        if ($fechaInicio) {
            $query->whereDate('fecha_hora', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
        }

        $ventasConProductos = $query->with([
            'productos',
            'productos.categoria.caracteristica',
            'productos.marca.caracteristica'
        ])->get();

        $productosVendidos = collect();

        foreach ($ventasConProductos as $venta) {
            foreach ($venta->productos as $producto) {
                $cantidad = $producto->pivot->cantidad;
                $precioVenta = $producto->pivot->precio_venta;
                $subtotalProducto = $cantidad * $precioVenta;

                if ($productosVendidos->has($producto->id)) {
                    $existing = $productosVendidos->get($producto->id);
                    $existing['cantidad_total'] += $cantidad;
                    $existing['ingreso_total'] += $subtotalProducto;
                    $productosVendidos->put($producto->id, $existing);
                } else {
                    $productosVendidos->put($producto->id, [
                        'nombre' => $producto->nombre,
                        'codigo' => $producto->codigo,
                        'cantidad_total' => $cantidad,
                        'ingreso_total' => $subtotalProducto,
                        'categoria' => $producto->categoria->caracteristica->nombre ?? 'N/A',
                        'marca' => $producto->marca->caracteristica->nombre ?? 'N/A',
                    ]);
                }
            }
        }

        $productosMasVendidos = $productosVendidos->sortByDesc('cantidad_total')->values();

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-productos-mas-vendidos', [
            'productosMasVendidos' => $productosMasVendidos,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_productos_mas_vendidos_'. ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de las marcas más vendidas.
     */
    public function exportPdfMostSoldBrands(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $query = Venta::query();

        if ($fechaInicio) {
            $query->whereDate('fecha_hora', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('fecha_hora', '<=', Carbon::parse($fechaFin)->endOfDay());
        }

        $ventasConProductos = $query->with([
            'productos',
            'productos.marca.caracteristica'
        ])->get();

        $marcasAcumuladas = collect();

        foreach ($ventasConProductos as $venta) {
            foreach ($venta->productos as $producto) {
                if ($producto->marca && $producto->marca->caracteristica) {
                    $marcaId = $producto->marca->id;
                    $marcaNombre = $producto->marca->caracteristica->nombre;
                    $cantidad = $producto->pivot->cantidad;
                    $precioVenta = $producto->pivot->precio_venta;
                    $ingresoPorProducto = $cantidad * $precioVenta;

                    if ($marcasAcumuladas->has($marcaId)) {
                        $existing = $marcasAcumuladas->get($marcaId);
                        $existing['cantidad_total'] += $cantidad;
                        $existing['ingreso_total'] += $ingresoPorProducto;
                        $marcasAcumuladas->put($marcaId, $existing);
                    } else {
                        $marcasAcumuladas->put($marcaId, [
                            'nombre' => $marcaNombre,
                            'cantidad_total' => $cantidad,
                            'ingreso_total' => $ingresoPorProducto,
                        ]);
                    }
                }
            }
        }

        $marcasVendidas = $marcasAcumuladas->sortByDesc('cantidad_total')->values();

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-marcas-mas-vendidas', [
            'marcasVendidas' => $marcasVendidas,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_marcas_mas_vendidas_'. ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de los servicios más realizados.
     */
    public function exportPdfMostPerformedServices(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $query = DB::table('asignacion_vehiculos')
            ->join('asignacion_servicios', 'asignacion_vehiculos.id', '=', 'asignacion_servicios.asignacion_vehiculo_id')
            ->join('servicios', 'asignacion_servicios.servicio_id', '=', 'servicios.id');

        if ($fechaInicio) {
            $query->whereDate('asignacion_vehiculos.fecha_asignacion', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('asignacion_vehiculos.fecha_asignacion', '<=', Carbon::parse($fechaFin)->endOfDay());
        }

        $serviciosReporte = $query->select(
                'servicios.id',
                'servicios.nombre',
                DB::raw('COUNT(servicios.id) as total_realizaciones')
            )
            ->groupBy('servicios.id', 'servicios.nombre')
            ->orderByDesc('total_realizaciones')
            ->get();

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-servicios-realizados', [
            'serviciosReporte' => $serviciosReporte,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_servicios_mas_realizados_'. ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }


    /**
     * Exporta el reporte de búsqueda de productos a PDF.
     * Reutiliza la lógica de búsqueda del ReporteBusquedaController para obtener los mismos datos.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdfReporteBusqueda(Request $request)
    {
        $query = $request->input('query');
        $marcaId = $request->input('marca_id');
        $categoriaId = $request->input('categoria_id');
        $presentacionId = $request->input('presentacion_id');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $estado = $request->input('estado');

        $productosQuery = Producto::query()
            ->leftJoin('marcas as m', 'productos.marca_id', '=', 'm.id')
            ->leftJoin('modelos as mod', 'productos.modelo_id', '=', 'mod.id')
            ->leftJoin('categorias as cat', 'productos.categoria_id', '=', 'cat.id')
            ->leftJoin('presentaciones as pres', 'productos.presentacione_id', '=', 'pres.id')
            ->leftJoin('caracteristicas as car_m', 'm.caracteristica_id', '=', 'car_m.id')
            ->leftJoin('caracteristicas as car_mod', 'mod.caracteristica_id', '=', 'car_mod.id')
            ->leftJoin('caracteristicas as car_cat', 'cat.caracteristica_id', '=', 'car_cat.id')
            ->select(
                'productos.*',
                'car_m.nombre as marca_nombre',
                'car_mod.nombre as modelo_nombre',
                'car_cat.nombre as categoria_nombre',
                'pres.sigla as presentacion_sigla'
            )
            ->with(['inventario.ubicacione']);

        if (!empty($query)) {
            $searchTerm = '+' . implode('* +', explode(' ', $query)) . '*';

            $productosQuery->addSelect(
                DB::raw("
                    (
                        MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST(? IN BOOLEAN MODE) +
                        MATCH(car_m.nombre, car_m.descripcion) AGAINST(? IN BOOLEAN MODE) +
                        MATCH(car_mod.nombre, car_mod.descripcion) AGAINST(? IN BOOLEAN MODE) +
                        MATCH(car_cat.nombre, car_cat.descripcion) AGAINST(? IN BOOLEAN MODE) +
                        MATCH(pres.sigla) AGAINST(? IN BOOLEAN MODE)
                    ) as score
                ")
            );

            $bindings = array_fill(0, 5, $searchTerm);

            $productosQuery->whereRaw(
                "
                MATCH(productos.nombre, productos.descripcion, productos.codigo) AGAINST(? IN BOOLEAN MODE) OR
                MATCH(car_m.nombre, car_m.descripcion) AGAINST(? IN BOOLEAN MODE) OR
                MATCH(car_mod.nombre, car_mod.descripcion) AGAINST(? IN BOOLEAN MODE) OR
                MATCH(car_cat.nombre, car_cat.descripcion) AGAINST(? IN BOOLEAN MODE) OR
                MATCH(pres.sigla) AGAINST(? IN BOOLEAN MODE)
                ", $bindings
            )
            ->having('score', '>', 0)
            ->orderByDesc('score');
        }

        $productosQuery->when($marcaId, fn($q) => $q->where('productos.marca_id', $marcaId))
                        ->when($categoriaId, fn($q) => $q->where('productos.categoria_id', $categoriaId))
                        ->when($presentacionId, fn($q) => $q->where('productos.presentacione_id', $presentacionId))
                        ->when($minPrice, fn($q) => $q->where('productos.precio', '>=', $minPrice))
                        ->when($maxPrice, fn($q) => $q->where('productos.precio', '<=', $maxPrice))
                        ->when(isset($estado) && $estado !== '', fn($q) => $q->where('productos.estado', $estado));

        $productos = $productosQuery->get();

        $pdf = Pdf::loadView('reportes.pdf.busqueda_productos', compact('productos', 'query'));

        $filename = 'reporte_busqueda_productos_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Genera un reporte PDF de servicios por nombre de cliente.
     */
    public function exportPdfServicesByClient(Request $request)
    {
        // Validar los campos de búsqueda
        $request->validate([
            'client_name' => 'nullable|string|max:255',
            'numero_documento' => 'nullable|string|max:20',
            'documento_id' => 'nullable|exists:documentos,id',
        ]);

        $clientName = $request->input('client_name');
        $numeroDocumento = $request->input('numero_documento');
        $documentoId = $request->input('documento_id');
        
        $serviciosPorCliente = collect();

        // Variable para el nombre del tipo de documento seleccionado (para mostrar en el PDF)
        $tipoDocumentoSeleccionadoNombre = null;
        if ($documentoId) {
            $tipoDocumentoSeleccionado = Documento::find($documentoId);
            $tipoDocumentoSeleccionadoNombre = $tipoDocumentoSeleccionado->nombre ?? 'N/A';
        }


        if ($clientName || $numeroDocumento || $documentoId) {
            // Construir la consulta para buscar clientes.
            $clientes = Cliente::where(function ($query) use ($clientName, $numeroDocumento, $documentoId) {
                $firstCondition = true;

                if ($clientName) {
                    $query->whereHas('persona', function ($q) use ($clientName) {
                        $q->where('razon_social', 'like', '%' . $clientName . '%');
                    });
                    $firstCondition = false;
                }
                
                if ($numeroDocumento) {
                    if ($firstCondition) {
                        $query->whereHas('persona', function ($q) use ($numeroDocumento) {
                            $q->where('numero_documento', 'like', '%' . $numeroDocumento . '%');
                        });
                    } else {
                        $query->orWhereHas('persona', function ($q) use ($numeroDocumento) {
                            $q->where('numero_documento', 'like', '%' . $numeroDocumento . '%');
                        });
                    }
                    $firstCondition = false;
                }

                if ($documentoId) {
                    if ($firstCondition) {
                        $query->whereHas('persona.documento', function ($q) use ($documentoId) {
                            $q->where('documentos.id', $documentoId);
                        });
                    } else {
                        $query->orWhereHas('persona.documento', function ($q) use ($documentoId) {
                            $q->where('documentos.id', $documentoId);
                        });
                    }
                }
            })
            ->with([
                'persona.documento',
                'recepciones' => function($query) {
                    $query->with([
                        'vehiculo' => function($q_vehiculo){
                            $q_vehiculo->with('modelo');
                        },
                        'asignacionVehiculos' => function($query) {
                            $query->with('servicios');
                        }
                    ]);
                }
            ])->get();

            foreach ($clientes as $cliente) {
                $clienteData = [
                    'id' => $cliente->id,
                    'razon_social' => $cliente->persona->razon_social ?? 'N/A',
                    'tipo_documento' => $cliente->persona->documento->nombre ?? 'N/A',
                    'numero_documento' => $cliente->persona->numero_documento ?? 'N/A',
                    'servicios' => collect(),
                ];

                foreach ($cliente->recepciones as $recepcionVehiculo) {
                    $vehiculoInfo = [
                        'placa' => $recepcionVehiculo->vehiculo->placa ?? 'N/A',
                        'modelo' => $recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    ];

                    foreach ($recepcionVehiculo->asignacionVehiculos as $asignacionVehiculo) {
                        if ($asignacionVehiculo->servicios instanceof Collection) {
                            foreach ($asignacionVehiculo->servicios as $servicio) {
                                $clienteData['servicios']->push([
                                    'id' => $servicio->id,
                                    'nombre' => $servicio->nombre,
                                    'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                    'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                    'vehiculo' => $vehiculoInfo,
                                ]);
                            }
                        }
                    }
                }
                if ($clienteData['servicios']->isNotEmpty()) {
                    $serviciosPorCliente->push($clienteData);
                }
            }
        }

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-servicios-por-cliente', [
            'serviciosPorCliente' => $serviciosPorCliente,
            'clientName' => $clientName,
            'numeroDocumento' => $numeroDocumento,
            'tipoDocumentoSeleccionadoNombre' => $tipoDocumentoSeleccionadoNombre,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_servicios_por_cliente_' . ($clientName ? str_replace(' ', '_', $clientName) : 'todos') . ($numeroDocumento ? '_' . $numeroDocumento : '') . ($tipoDocumentoSeleccionadoNombre ? '_' . str_replace(' ', '_', $tipoDocumentoSeleccionadoNombre) : '') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de servicios por nombre de empleado.
     */
    public function exportPdfServicesByEmployee(Request $request)
    {
        $request->validate([
            'employee_name' => 'nullable|string|max:255',
        ]);

        $employeeName = $request->input('employee_name');
        $serviciosPorEmpleado = collect();

        if ($employeeName) {
            $empleados = Empleado::whereHas('user', function ($query) use ($employeeName) {
                $query->where('name', 'like', '%' . $employeeName . '%');
            })
            ->with([
                'user',
                'asignacionVehiculos' => function($query) {
                    $query->with([
                        'recepcionVehiculo.vehiculo.modelo',
                        'servicios'
                    ]);
                }
            ])->get();

            foreach ($empleados as $empleado) {
                $empleadoData = [
                    'id' => $empleado->id,
                    'nombre_empleado' => $empleado->user->name ?? 'N/A',
                    'servicios_realizados' => collect(),
                ];

                foreach ($empleado->asignacionVehiculos as $asignacionVehiculo) {
                    $vehiculoInfo = [
                        'placa' => $asignacionVehiculo->recepcionVehiculo->vehiculo->placa ?? 'N/A',
                        'modelo' => $asignacionVehiculo->recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    ];

                    if ($asignacionVehiculo->servicios instanceof Collection) {
                        foreach ($asignacionVehiculo->servicios as $servicio) {
                            $empleadoData['servicios_realizados']->push([
                                'id' => $servicio->id,
                                'nombre_servicio' => $servicio->nombre,
                                'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                'vehiculo' => $vehiculoInfo,
                            ]);
                        }
                    }
                }
                if ($empleadoData['servicios_realizados']->isNotEmpty()) {
                    $serviciosPorEmpleado->push($empleadoData);
                }
            }
        }

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-servicios-por-empleado', [
            'serviciosPorEmpleado' => $serviciosPorEmpleado,
            'employeeName' => $employeeName,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_servicios_por_empleado_' . ($employeeName ? str_replace(' ', '_', $employeeName) : 'todos') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de servicios y productos por rango de fechas.
     */
    public function exportPdfServicesAndProductsByDateRange(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        
        $asignacionesConDetalle = collect();

        if ($fechaInicio || $fechaFin) {
            $query = AsignacionVehiculo::query()
                ->with([
                    'recepcionVehiculo.vehiculo.modelo',
                    'servicios',
                    'productos' => function($q) {
                        $q->withPivot('cantidad');
                    },
                    'empleado.user'
                ]);

            if ($fechaInicio) {
                $query->whereDate('fecha_asignacion', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                $query->whereDate('fecha_asignacion', '<=', Carbon::parse($fechaFin)->endOfDay());
            }

            $asignaciones = $query->orderBy('fecha_asignacion', 'desc')->get();

            foreach ($asignaciones as $asignacion) {
                if ($asignacion->servicios->isEmpty() && $asignacion->productos->isEmpty()) {
                    continue;
                }

                $detalleAsignacion = [
                    'id' => $asignacion->id,
                    'codigo' => $asignacion->codigo ?? 'N/A',
                    'descripcion_asignacion' => $asignacion->descripcion ?? 'N/A',
                    'fecha_asignacion' => $asignacion->fecha_asignacion,
                    'empleado_nombre' => $asignacion->empleado->user->name ?? 'N/A',
                    'vehiculo_placa' => $asignacion->recepcionVehiculo->vehiculo->placa ?? 'N/A',
                    'vehiculo_modelo' => $asignacion->recepcionVehiculo->vehiculo->modelo->nombre ?? 'N/A',
                    'servicios_asociados' => collect(),
                    'productos_asociados' => collect(),
                ];

                if ($asignacion->servicios instanceof Collection) {
                    foreach ($asignacion->servicios as $servicio) {
                        $detalleAsignacion['servicios_asociados']->push([
                            'id' => $servicio->id,
                            'nombre' => $servicio->nombre,
                        ]);
                    }
                }

                if ($asignacion->productos instanceof Collection) {
                    foreach ($asignacion->productos as $producto) {
                        $detalleAsignacion['productos_asociados']->push([
                            'id' => $producto->id,
                            'nombre' => $producto->nombre,
                            'cantidad' => $producto->pivot->cantidad ?? 'N/A',
                            'precio' => $producto->precio ?? 'N/A',
                        ]);
                    }
                }
                
                if ($detalleAsignacion['servicios_asociados']->isNotEmpty() || $detalleAsignacion['productos_asociados']->isNotEmpty()) {
                    $asignacionesConDetalle->push($detalleAsignacion);
                }
            }
        }

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-servicios-productos-fecha', [
            'asignacionesConDetalle' => $asignacionesConDetalle,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_servicios_productos_' . ($fechaInicio ? Carbon::parse($fechaInicio)->format('Ymd') : 'todo') . '_' . ($fechaFin ? Carbon::parse($fechaFin)->format('Ymd') : 'todo') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF de servicios por placa de vehículo.
     */
    public function exportPdfServicesByVehicle(Request $request)
    {
        $request->validate([
            'vehicle_plate' => 'nullable|string|max:15',
        ]);

        $vehiclePlate = $request->input('vehicle_plate');
        $serviciosPorVehiculo = collect();

        if ($vehiclePlate) {
            $vehiculos = Vehiculo::where('placa', 'like', '%' . $vehiclePlate . '%')
                ->with([
                    'recepciones' => function($query) {
                        $query->with([
                            'asignacionVehiculos' => function($q_asignacion) {
                                $q_asignacion->with('servicios');
                            }
                        ]);
                    },
                    'modelo'
                ])->get();

            foreach ($vehiculos as $vehiculo) {
                $vehiculoData = [
                    'id' => $vehiculo->id,
                    'placa' => $vehiculo->placa ?? 'N/A',
                    'modelo_nombre' => $vehiculo->modelo->nombre ?? 'N/A',
                    'servicios_asociados' => collect(),
                ];

                foreach ($vehiculo->recepciones as $recepcionVehiculo) {
                    foreach ($recepcionVehiculo->asignacionVehiculos as $asignacionVehiculo) {
                        if ($asignacionVehiculo->servicios instanceof Collection) {
                            foreach ($asignacionVehiculo->servicios as $servicio) {
                                $vehiculoData['servicios_asociados']->push([
                                    'id' => $servicio->id,
                                    'nombre_servicio' => $servicio->nombre,
                                    'fecha_asignacion' => $asignacionVehiculo->fecha_asignacion,
                                    'descripcion_asignacion' => $asignacionVehiculo->descripcion,
                                ]);
                            }
                        }
                    }
                }
                if ($vehiculoData['servicios_asociados']->isNotEmpty()) {
                    $serviciosPorVehiculo->push($vehiculoData);
                }
            }
        }

        $empresa = Empresa::first();

        $pdf = Pdf::loadView('pdf.comprobante-servicios-por-vehiculo', [
            'serviciosPorVehiculo' => $serviciosPorVehiculo,
            'vehiclePlate' => $vehiclePlate,
            'empresa' => $empresa,
        ]);

        $filename = 'reporte_servicios_por_vehiculo_' . ($vehiclePlate ? str_replace(' ', '_', $vehiclePlate) : 'todos') . '.pdf';
        return $pdf->stream($filename);
    }

    /**
     * Genera un reporte PDF para un diagnóstico específico.
     * Recibe el ID del diagnóstico (encriptado) y devuelve un PDF con sus detalles.
     */
    public function exportPdfDiagnostico(Request $request)
    {
        // Desencriptar el ID del diagnóstico
        $id = Crypt::decrypt($request->id);

        // Cargar el diagnóstico con todas las relaciones necesarias
        $diagnostico = Diagnostico::with([
            'recepcionVehiculo.vehiculo.modelo', // Vehículo y su modelo
            'recepcionVehiculo.vehiculo.marca.caracteristica', // Para la marca del vehículo
            'recepcionVehiculo.cliente.persona.documento', // Cliente, su persona y tipo de documento
            'recepcionVehiculo.servicios', // IMPORTANTE: Cargar los servicios de la recepción del vehículo
            'empleado.user', // Empleado que realizó el diagnóstico
            'serviciosRecomendados' // Servicios asociados directamente al diagnóstico (ahora coincide con el modelo)
        ])->findOrFail($id); // Si no se encuentra, Laravel lanzará una excepción 404

        $empresa = Empresa::first(); // Obtener la información de la empresa

        // Cargar la vista PDF con los datos del diagnóstico y la empresa
        $pdf = Pdf::loadView('pdf.comprobante-diagnostico', compact('diagnostico', 'empresa'));

        // Generar un nombre de archivo para el PDF
        $filename = 'diagnostico_' . $diagnostico->id . '_' . \Carbon\Carbon::parse($diagnostico->fecha_diagnostico)->format('Ymd') . '.pdf';
        
        // Devolver el PDF para ser visualizado en el navegador
        return $pdf->stream($filename);
    }
}
