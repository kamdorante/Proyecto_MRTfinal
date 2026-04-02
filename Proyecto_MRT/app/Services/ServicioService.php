<?php

namespace App\Services;

use App\Models\Servicio;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelIgnition\Http\Requests\UpdateConfigRequest;
use Throwable;

class ServicioService
{
    /**
     * Crear un registro 
     */
   
     public function crearServicio(array $data): Servicio
    {
            $servicio = Servicio::create([
                'codigo' => $data['codigo'],
                'nombre' => $data['nombre'],
                'precio_estimado' => $data['precio_estimado'],
                'descripcion' => $data['descripcion'],
                'duracion_estimada' => $data['duracion_estimada'],
                'img_path' => isset($data['img_path']) && $data['img_path']
                    ? $this->handleUploadImage($data['img_path'])
                    : null,
                'categoria_id' => $data['categoria_id'],
            ]);

            return $servicio;
        } 

        public function editarServicio(array $data, Servicio $servicio): Servicio
    {
            $servicio->update([
                'codigo' => $data['codigo'],
                'nombre' => $data['nombre'],
                'precio_estimado' => $data['precio_estimado'],
                'descripcion' => $data['descripcion'],
                'duracion_estimada' => $data['duracion_estimada'],
                'img_path' => isset($data['img_path']) && $data['img_path']
                    ? $this->handleUploadImage($data['img_path'], $servicio->img_path)
                    : $servicio->img_path,
                'categoria_id' => $data['categoria_id'],
            ]);

            return $servicio;
        } 


    private function handleUploadImage($image, string $img_path = null): string
    {
        if ($img_path) {
            $relative_path = str_replace('storage/', '', $img_path);

            if(Storage::disk('public')->exists($relative_path)) {
               Storage::disk('public')->delete($relative_path);
            }

        }

        $name = uniqid() . '.' . $image->getClientOriginalExtension();
        $path = 'storage/' . $image->storeAs('Servicios', $name);
        return $path;
    }
}