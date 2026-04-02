<?php

namespace App\Http\Middleware;

use App\Models\Producto;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProductoInicializado
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $producto = Producto::findOrfail($request->producto_id);
        if ($producto->estado == 1){
            return redirect()->route('productos.index')->with('error', 'Ya el producto esta activo, no es posible acceder a esta opcion');
            
        }
        return $next($request);
    }
}
