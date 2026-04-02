<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Facades\Storage;
// use Spatie\LaravelIgnition\Http\Requests\UpdateConfigRequest; // Eliminado: No se utiliza
// use Throwable; // Eliminado: No se utiliza directamente en los catch blocks proporcionados

class ProductoService
{
    /**
     * Crear un registro de producto.
     */
    public function crearProducto(array $data): Producto
    {
        $producto = Producto::create([
            'codigo' => $data['codigo'],
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'img_path' => isset($data['img_path']) && $data['img_path']
                ? $this->handleUploadImage($data['img_path'])
                : null,
            'marca_id' => $data['marca_id'],
            'categoria_id' => $data['categoria_id'],
            'presentacione_id' => $data['presentacione_id'],
            'modelo_id' => $data['modelo_id'] ?? null, // Aseguramos que 'modelo_id' se guarde
        ]);

        return $producto;
    }

    /**
     * Editar un registro de producto existente.
     */
    public function editarProducto(array $data, Producto $producto): Producto
    {
        $imgPathToUpdate = $producto->img_path;

        // Si se envió una nueva imagen
        if (isset($data['img_path']) && $data['img_path']) {
            $imgPathToUpdate = $this->handleUploadImage($data['img_path'], $producto->img_path);
        }
        // Si se marcó para eliminar la imagen existente y no se subió una nueva
        else if (isset($data['img_path_deleted']) && $data['img_path_deleted']) {
            $imgPathToUpdate = $this->deleteImage($producto->img_path);
        }

        $producto->update([
            'codigo' => $data['codigo'],
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'img_path' => $imgPathToUpdate,
            'marca_id' => $data['marca_id'],
            'categoria_id' => $data['categoria_id'],
            'presentacione_id' => $data['presentacione_id'],
            'modelo_id' => $data['modelo_id'] ?? null, // Aseguramos que 'modelo_id' se actualice
        ]);

        return $producto;
    }

    /**
     * Sube una imagen al almacenamiento y elimina la anterior si existe.
     */
    private function handleUploadImage($image, string $old_img_path = null): string
    {
        if ($old_img_path) {
            $this->deleteImage($old_img_path); // Elimina la imagen antigua
        }

        $name = uniqid() . '.' . $image->getClientOriginalExtension();
        // Guardar la imagen en la carpeta 'productos' del disco 'public'
        $path = 'storage/' . $image->storeAs('productos', $name, 'public');
        return $path;
    }

    /**
     * Elimina una imagen existente del almacenamiento.
     */
    private function deleteImage(string $img_path = null): ?string
    {
        if ($img_path) {
            // Eliminar 'storage/' del inicio para obtener la ruta relativa al disco
            $relative_path = str_replace('storage/', '', $img_path);

            if (Storage::disk('public')->exists($relative_path)) {
                Storage::disk('public')->delete($relative_path);
            }
        }
        return null; // Devuelve null para la ruta de la imagen en la base de datos
    }
}