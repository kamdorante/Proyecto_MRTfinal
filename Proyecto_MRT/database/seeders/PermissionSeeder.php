<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [

            //registro de actividad
            'ver-registro-actividad',

            //cajas
            'ver-caja',
            'aperturar-caja',
            'cerrar-caja',

            //kardex
            'ver-kardex',
    
            //categorías
            'ver-categoria',
            'crear-categoria',
            'editar-categoria',
            'eliminar-categoria',

            //Cliente
            'ver-cliente',
            'crear-cliente',
            'editar-cliente',
            'eliminar-cliente',

            //Compra
            'ver-compra',
            'crear-compra',
            'mostrar-compra',

            //empleado
            'ver-empleado',
            'crear-empleado',
            'editar-empleado',
            'eliminar-empleado',

            //empresa
            'ver-empresa',
            'update-empresa',

            //nventario
            'ver-inventario',
            'crear-inventario',

            //Marca
            'ver-marca',
            'crear-marca',
            'editar-marca',
            'eliminar-marca',

            //movimientos
            'ver-movimiento',
            'crear-movimiento',

            //Presentacione
            'ver-presentacione',
            'crear-presentacione',
            'editar-presentacione',
            'eliminar-presentacione',

            //Producto
            'ver-producto',
            'crear-producto',
            'editar-producto',

            //perfil
            'ver-perfil',
            'editar-perfil',

            //Proveedore
            'ver-proveedore',
            'crear-proveedore',
            'editar-proveedore',
            'eliminar-proveedore',

            //Venta
            'ver-venta',
            'crear-venta',
            'mostrar-venta',

            //Roles
            'ver-role',
            'crear-role',
            'editar-role',
            'eliminar-role',

            //User
            'ver-user',
            'crear-user',
            'editar-user',
            'eliminar-user',

            //modelo
             'ver-modelo',
            'crear-modelo',
            'editar-modelo',
            'eliminar-modelo', 

            // Permisos para el módulo de Servicios (generales)
            'ver-servicio',
            'crear-servicio',
            'editar-servicio',
            'eliminar-servicio', // Usado para activar/desactivar

            // Permisos para el módulo de Vehículos
            'ver-vehiculo',
            'crear-vehiculo',
            'editar-vehiculo',
            'eliminar-vehiculo', // Usado para eliminar/cambiar estado

            // Permisos para el módulo de Recepción de Vehículos
            'ver-recepcion-vehiculo',
            'crear-recepcion-vehiculo',
            'editar-recepcion-vehiculo',
            'eliminar-recepcion-vehiculo', // Usado para eliminar/cambiar estado

            // Permisos para el módulo de Diagnóstico
            'ver-diagnostico',
            'crear-diagnostico',
            'editar-diagnostico',
            'eliminar-diagnostico', // Usado para eliminar/cambiar estado

            // Permisos para el módulo de Asignación de Servicios/Vehículos
            'ver-asignacion-servicio',
            'crear-asignacion-servicio',
            'editar-asignacion-servicio',
            'eliminar-asignacion-servicio', // Usado para cambiar estado (finalizar/reactivar)

            // Permisos para Reportes (un permiso general y luego específicos si quieres granularidad)
            'ver-reportes', // Permiso general para ver la sección de reportes
            'ver-reporte-ventas-fechas',
            'ver-reporte-compras-fechas',
            'ver-reporte-productos-mas-vendidos',
            'ver-reporte-marcas-mas-vendidas',
            'ver-reporte-busqueda-general',
            'ver-reporte-servicios-mas-realizados',
            'ver-reporte-servicios-por-cliente',
            'ver-reporte-servicios-por-empleado',
            'ver-reporte-venta-servicio',
            'ver-reporte-servicios-por-vehiculo',
            
             

        ];

        foreach($permisos as $permiso){
            Permission::firstOrCreate(['name' => $permiso]);
        }
    }
}
