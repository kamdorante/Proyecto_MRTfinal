<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpleadoRequest;
use App\Models\Empleado;
use App\Services\ActivityLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $empleados = Empleado::latest()->get();
        return view('empleado.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('empleado.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmpleadoRequest $request): RedirectResponse
    {
        try {
            $empleado = new Empleado();
            $request->merge([
                'img_path' => isset($request->img)
                ? $empleado->handleUploadImage($request->img)
                : null,
            ]);
            $empleado->create($request->all());
            ActivityLogService::log('Creación de empleado', 'Empleados', $request->validated());
            return redirect()->route('empleados.index')->with('success', 'Empleado editado');
        } catch (Throwable $e) {
            Log::error('Error al crear al empleado', ['error' => $e->getMessage()]);
            return redirect()->route('empleados.index')->with('error', 'Ups, no se logro registrar al empleado');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado): View
    {
        return view('empleado.edit', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( $request, Empleado $empleado): RedirectResponse
    {
        try {
            $request->merge([
                'img_path' => isset($request->img)
                ? $empleado->handleUploadImage($request->img, $empleado->img_path)
                : $empleado->img_path,
            ]);
            $empleado->update($request->all());
            ActivityLogService::log('Edición de empleado', 'Empleados', $request->validated());
            return redirect()->route('empleado.index')->with('success', 'Empleado editado');
        } catch (Throwable $e) {
            Log::error('Error al editar al empleado', ['error' => $e->getMessage()]);
            return redirect()->route('empleados.index')->with('error', 'Ups, no se logro editar al empleado');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
