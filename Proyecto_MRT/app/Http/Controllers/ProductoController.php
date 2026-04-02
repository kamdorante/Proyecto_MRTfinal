<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Modelo; // <--- Importa el modelo Modelo
use App\Models\Presentacione;
use App\Models\Producto;
use App\Services\ActivityLogService;
use App\Services\ProductoService;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductoController extends Controller
{
    protected $productoService;

    function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
        $this->middleware('permission:ver-producto|crear-producto|editar-producto|eliminar-producto', ['only' => ['index']]);
        $this->middleware('permission:crear-producto', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-producto', ['only' => ['edit', 'update']]);
        $this->middleware('permission:eliminar-producto', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Carga las relaciones necesarias, incluyendo 'modelo' y su 'caracteristica'
        $productos = Producto::with([
            'categoria.caracteristica',
            'marca.caracteristica',
            'presentacione.caracteristica',
            'modelo.caracteristica' // Agregada la carga de la relación de modelo
        ])->latest()->get();

        return view('producto.index', compact('productos'));
    }

    /**
     * Handle AJAX request to verify product code availability.
     */
    public function verificarCodigo(Request $request)
    {
        $codigo = $request->input('codigo');
        $existe = Producto::where('codigo', $codigo)->exists();
        return response()->json(['disponible' => !$existe]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $marcas = Marca::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        $presentaciones = Presentacione::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        $categorias = Categoria::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        // No pasamos 'modelos' aquí, se cargarán dinámicamente vía AJAX.
        // Si el formulario usa 'old()' para repoblar, el JS manejará la carga inicial.
        return view('producto.create', compact('marcas', 'presentaciones', 'categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductoRequest $request, ProductoService $productoService): RedirectResponse
    {
        try {
            // StoreProductoRequest ahora debe incluir la validación para 'modelo_id'.
            // Los datos validados del request ya incluirán 'modelo_id' si se envió.
            $productoService->crearProducto($request->validated());

            ActivityLogService::log('Creación de producto', 'Productos', $request->validated());
            return redirect()->route('productos.index')->with('success', 'Producto registrado');

        } catch (Throwable $e) {
            Log::error('Error al crear el producto', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return redirect()->route('productos.index')->with('error', 'No se logró registrar el producto');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Tu lógica actual para show()
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto): View
    {
        // Carga la relación de modelo del producto para el valor actual del select
        // y para que el JavaScript pueda precargar los modelos.
        $producto->load('modelo');

        $marcas = Marca::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        $presentaciones = Presentacione::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        $categorias = Categoria::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

        // En la edición, pasamos los 'modelos' de la marca actual del producto
        // para que el select de modelos no esté vacío inicialmente antes de que el JS cargue.
        // Esto mejora la experiencia del usuario y maneja la precarga de datos existentes.
        $modelos = $producto->marca_id ?
                   Modelo::with('caracteristica')
                         ->where('marca_id', $producto->marca_id)
                         ->whereHas('caracteristica', function ($query) {
                             $query->where('estado', 1);
                         })
                         ->get()
                   : collect(); // Colección vacía si no hay marca_id

        return view('producto.edit', compact('producto', 'marcas', 'presentaciones', 'categorias', 'modelos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductoRequest $request, Producto $producto): RedirectResponse
    {
        try {
            // UpdateProductoRequest ahora debe incluir la validación para 'modelo_id'.
            // Los datos validados del request ya incluirán 'modelo_id' si se envió.
            $this->productoService->editarProducto($request->validated(), $producto);

            ActivityLogService::log('Edición de producto', 'Productos', $request->validated());
            return redirect()->route('productos.index')->with('success', 'Producto editado');

        } catch (Throwable $e) {
            Log::error('Error al editar el producto', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return redirect()->route('productos.index')->with('error', 'No se logró editar el producto');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // ... (tu lógica actual para destroy)
    }

    /**
     * Obtiene los modelos activos para una marca específica.
     * Utilizado para cargar dinámicamente el dropdown de modelos.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getModelosPorMarca(Request $request)
    {
        $marcaId = $request->input('marca_id');

        if (!$marcaId) {
            return response()->json([]); // Si no hay marca_id, devuelve un array vacío
        }

        // Carga los modelos asociados a la marca, con su característica, y filtra por estado.
        $modelos = Modelo::with('caracteristica')
            ->where('marca_id', $marcaId)
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1); // Solo modelos activos
            })
            ->get(); // Recupera todos los campos, el accesor 'nombre' se encargará de formatearlos

        // Mapea los modelos para devolver solo el ID y el nombre (obtenido vía accesor)
        $data = $modelos->map(function ($modelo) {
            return [
                'id' => $modelo->id,
                'nombre' => $modelo->nombre // Asume que tienes un accesor getNombreAttribute() en tu modelo Modelo
            ];
        });

        return response()->json($data);

        
    }
    
}