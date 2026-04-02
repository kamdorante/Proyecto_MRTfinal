<?php

namespace App\Http\Controllers;

use App\Enums\TipoPersonaEnum;
use App\Http\Requests\StoreVehiculoRequest;
use App\Http\Requests\UpdateVehiculoRequest;
use App\Services\ActivityLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Vehiculo;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::with(['cliente.persona', 'marca.caracteristica', 'modelo'])->latest()->get();
        return view('vehiculo.index', compact('vehiculos'));
    }


    
    public function create()
    { 
        $clientes = Cliente::with('persona')->get();

        $marcas = Marca::with('caracteristica')
            ->whereHas('caracteristica', function ($query) {
                $query->where('estado', 1);
            })
            ->get();

          $modelos = Modelo::join('caracteristicas as c', 'modelos.caracteristica_id', '=', 'c.id')
            ->select('modelos.id as id', 'c.nombre as nombre')
            ->where('c.estado', 1)
            ->get(); 
              
        $documentos = Documento::all();
        $optionsTipoPersona = TipoPersonaEnum::cases();

        return view('vehiculo.create', compact('clientes', 'marcas', 'modelos', 'documentos', 'optionsTipoPersona'));
    }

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
    
    public function store(StoreVehiculoRequest $request)
    {
        try {
            // Llama al método del servicio para crear el vehículo con los datos validados
            $data = $request->validated();

            // Crea un nuevo vehículo con los datos validados
            Vehiculo::create($data);

            // Registra la actividad en el log (si usas ActivityLogService)
            ActivityLogService::log('Creación de vehículo', 'Vehículos', $request->validated());

            // Redirecciona con un mensaje de éxito
            return redirect()->route('vehiculos.index')->with('success', 'Vehículo registrado exitosamente.');
        } catch (Throwable $e) {
            // Registra cualquier error que ocurra durante el proceso
            Log::error('Error al crear el vehículo', ['error' => $e->getMessage()]);

            // Redirecciona con un mensaje de error
            return redirect()->route('vehiculos.index')->with('error', 'No se logró registrar el vehículo.');

        }
    }

    public function getModelosByMarca(Request $request)
    {
        $marcaId = $request->input('marca_id');
        
        // Validar que se haya proporcionado un ID de marca
        if (is_null($marcaId)) {
            return response()->json(['error' => 'Se requiere el ID de la marca.'], 400);
        }

        try {
            $modelos = Modelo::join('caracteristicas as c', 'modelos.caracteristica_id', '=', 'c.id')
                            ->where('modelos.marca_id', $marcaId)
                            ->where('c.estado', 1) // Asumiendo que el estado se refiere al estado de la característica del modelo
                            ->select('modelos.id', 'c.nombre as nombre')
                            ->get();

            return response()->json($modelos);
        } catch (Throwable $e) {
            Log::error('Error al obtener modelos por marca', ['error' => $e->getMessage(), 'marca_id' => $marcaId]);
            return response()->json(['error' => 'Error al obtener los modelos.'], 500);
        }
    } 


    public function show(string $id)
    {
        //
    }

       public function edit(string $id): View
    {
        // 1. Cargar el vehículo específico por su ID, junto con sus relaciones necesarias.
        //    'cliente.persona' para acceder a los datos del cliente y su persona asociada.
        //    'marca.caracteristica' para la marca y su característica asociada (nombre).
        //    'modelo' para el modelo del vehículo.
        //    findOrFail lanzará una excepción 404 si el vehículo no se encuentra.
        $vehiculo = Vehiculo::with(['cliente.persona', 'marca.caracteristica', 'modelo'])->findOrFail($id);
        
        // 2. Obtener todos los clientes para poblar el select de clientes en el formulario.
        $clientes = Cliente::with('persona.documento')->get();

        // 3. Obtener todas las marcas activas para poblar el select de marcas.
        $marcas = Marca::join('caracteristicas as c', 'marcas.caracteristica_id', '=', 'c.id')
            ->select('marcas.id as id', 'c.nombre as nombre')
            ->where('c.estado', 1)
            ->get();

        // 4. Obtener los modelos específicos de la marca actual del vehículo.
        //    Esto es crucial para que el select de modelos en la vista se pre-rellene correctamente
        //    cuando se carga la página de edición, mostrando solo los modelos relevantes para la marca seleccionada.
        $modelosPorMarca = collect(); // Inicializa una colección vacía
        if ($vehiculo->marca_id) { // Solo si el vehículo tiene una marca asignada
            $modelosPorMarca = Modelo::join('caracteristicas as c', 'modelos.caracteristica_id', '=', 'c.id')
                ->where('modelos.marca_id', $vehiculo->marca_id) // Filtrar por la marca del vehículo
                ->where('c.estado', 1) // Filtrar por modelos activos
                ->select('modelos.id', 'c.nombre as nombre')
                ->get();
        }

        // 5. Retornar la vista 'vehiculo.edit' y pasar todas las variables necesarias.
        return view('vehiculo.edit', compact('vehiculo', 'clientes', 'marcas', 'modelosPorMarca'));
    }

    /**
     * Actualiza los datos de un vehículo existente en la base de datos.
     *
     * @param \App\Http\Requests\UpdateVehiculoRequest $request El Request validado con los datos del formulario.
     * @param string $id El ID del vehículo a actualizar.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateVehiculoRequest $request, string $id): RedirectResponse
    {
        try {
            // 1. Encontrar el vehículo por su ID. findOrFail lanzará un 404 si no se encuentra.
            $vehiculo = Vehiculo::findOrFail($id);
            
            // 2. Obtener los datos validados del Request.
            //    UpdateVehiculoRequest se encarga de toda la lógica de validación,
            //    incluyendo la regla 'unique' para 'placa' que ignora el ID del vehículo actual.
            $data = $request->validated();

            // 3. Actualizar el registro del vehículo en la base de datos con los nuevos datos.
            $vehiculo->update($data);

            // 4. Registrar la actividad de actualización del vehículo (usando ActivityLogService).
            ActivityLogService::log('Actualización de vehículo', 'Vehículos', $data);

            // 5. Redireccionar a la lista de vehículos con un mensaje de éxito.
            return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado exitosamente.');
        } catch (Throwable $e) {
            // 6. Capturar cualquier excepción o error que ocurra durante el proceso de actualización.
            //    Registrar el error para depuración.
            Log::error('Error al actualizar el vehículo', ['error' => $e->getMessage(), 'vehiculo_id' => $id]);
            
            // 7. Redireccionar a la lista de vehículos con un mensaje de error.
            return redirect()->route('vehiculos.index')->with('error', 'No se logró actualizar el vehículo.');
        }
    }


    public function destroy(string $id)
    {
        //
    }
}