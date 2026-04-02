<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class homeController extends Controller
{
    public function index(): View
      {
        if (!Auth::check()) {
            return view('welcome');
        }

        // --- 1. Para 'Ventas en los ultimos 7 dias' ---
        // Primero, obtenemos los datos de ventas reales de los últimos 7 días.
        // Solo los días que tuvieron ventas aparecerán aquí.
        $rawSalesData = DB::table('ventas')
            ->selectRaw('DATE(created_at) as fecha, SUM(total) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay()) // Filtra desde hace 6 días (para cubrir 7 días completos hasta hoy)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('fecha', 'asc')
            ->get();

        // Ahora, creamos un rango de 7 días y rellenamos con las ventas, poniendo 0 si no hubo ventas.
        $totalVentasPorDia = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->subDays(6 - $i); // Obtenemos cada uno de los últimos 7 días
            $formattedDate = $date->format('Y-m-d'); // Formateamos la fecha para comparar

            // Buscamos si hay datos de ventas para este día en particular
            $salesForDay = $rawSalesData->where('fecha', $formattedDate)->first();

            $totalVentasPorDia[] = [
                'fecha' => $formattedDate,
                // Si encontramos ventas, usamos su total; si no, ponemos 0
                'total' => $salesForDay ? (float) $salesForDay->total : 0
            ];
        }

    
      $productosMasVendidos = DB::table('productos')
    ->join('producto_venta', 'productos.id', '=', 'producto_venta.producto_id')
    ->whereMonth('producto_venta.created_at', Carbon::now()->month)
    ->whereYear('producto_venta.created_at', Carbon::now()->year)
    ->groupBy('productos.id', 'productos.nombre')
    ->select(
        'productos.nombre',
        DB::raw('SUM(producto_venta.cantidad) as total_vendido')
    )
    ->orderBy('total_vendido', 'desc')
    ->limit(5)
    ->get();

        return view('panel.index',compact('totalVentasPorDia','productosMasVendidos'));
    }

}
