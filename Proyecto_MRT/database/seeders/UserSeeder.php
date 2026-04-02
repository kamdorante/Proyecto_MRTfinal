<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === CORRECCIÓN CLAVE: Usar firstOrCreate para evitar duplicados del usuario ===
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'], // Criterio de búsqueda: busca por este email
            [
                'name' => 'Paola Romero',
                'password' => bcrypt('12345678') // Datos para crear si el usuario no existe
            ]
        );

        // === CORRECCIÓN CLAVE: Usar firstOrCreate para evitar duplicados del rol ===
        $rol = Role::firstOrCreate(['name' => 'administrador']);

        // Obtiene TODOS los permisos existentes en la base de datos.
        // Esto es crucial para que el administrador obtenga los permisos nuevos.
        $permisos = Permission::pluck('id','id')->all();

        // Sincroniza todos los permisos obtenidos con el rol 'administrador'.
        // Esto elimina cualquier permiso que el rol ya no deba tener y añade los nuevos.
        $rol->syncPermissions($permisos);

        // Asigna el rol 'administrador' al usuario.
        // Si el usuario ya tiene este rol, Spatie lo maneja sin duplicados.
        $user->assignRole($rol);

        // --- Ejemplo para otros roles si los tuvieras y quisieras agregarles los nuevos permisos ---
        // (Descomenta y adapta si tienes estos roles)
        /*
        $rolVendedor = Role::firstOrCreate(['name' => 'vendedor']);
        $rolVendedor->givePermissionTo([
            'ver-venta', 'crear-venta', 'mostrar-venta',
            'ver-cliente', 'crear-cliente',
            'ver-modelo',
        ]);

        $rolGerenteServicios = Role::firstOrCreate(['name' => 'gerente-servicios']);
        $rolGerenteServicios->givePermissionTo([
            'ver-servicio', 'crear-servicio', 'editar-servicio', 'eliminar-servicio',
            'ver-vehiculo', 'crear-vehiculo', 'editar-vehiculo', 'eliminar-vehiculo',
            'ver-recepcion-vehiculo', 'crear-recepcion-vehiculo',
            'ver-diagnostico', 'crear-diagnostico',
            'ver-asignacion-servicio', 'crear-asignacion-servicio',
            'ver-reportes',
            'ver-reporte-servicios-mas-realizados',
        ]);
        */
    }
}
