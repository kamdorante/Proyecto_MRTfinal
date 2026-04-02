<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                <x-nav.heading>Inicio</x-nav.heading>

                <x-nav.nav-link content='Panel' icon='fas fa-tachometer-alt' :href="route('panel')"/>

                <x-nav.heading>Modulos</x-nav.heading>
               
                <!----Compras---->
                @can('ver-compra')

                <x-nav.link-collapse id="collapseCompras"
                 icon="fa-solid fa-store"
                 content="Compras">
                 @can('ver-compra')
                 <x-nav.link-collapse-item :href="route('compras.index')" content="Ver"/>
                 @endcan
                 
                 @can('crear-compra')
                 <x-nav.link-collapse-item :href="route('compras.create')" content="Crear"/>
                 @endcan

                </x-nav.link-collapse>
                @endcan
              
                <!----ventas---->
                @can('ver-venta')

                <x-nav.link-collapse id="collapseVentas"
                 icon="fa-solid fa-store"
                 content="Ventas">
                 @can('ver-venta')
                 <x-nav.link-collapse-item :href="route('ventas.index')" content="Ver"/>
                 @endcan
                 
                 @can('crear-venta')
                 <x-nav.link-collapse-item :href="route('ventas.create')" content="Crear"/>
                 @endcan

                </x-nav.link-collapse>
                @endcan

                @can('ver-categoria')
                <x-nav.nav-link content='Categorías' icon='fa-solid fa-tag' :href="route('categorias.index')"/>
                @endcan

                @can('ver-presentacione')
                <x-nav.nav-link content='Presentaciones' icon='fa-solid fa-box-archive' :href="route('presentaciones.index')"/>
                @endcan

                @can('ver-marca')
                <x-nav.nav-link content='Marcas' icon='fa-solid fa-bullhorn' :href="route('marcas.index')"/>
                @endcan

               
               @can('ver-modelo') {{-- Nuevo permiso para Modelos --}}
                <x-nav.nav-link content='Modelos' icon='fa-solid fa-car' :href="route('modelos.index')"/>
                @endcan
             

                
               
                {{-- Sección de Servicios (con @canany para el colapso principal) --}}
                @canany(['ver-servicio', 'ver-vehiculo', 'ver-recepcion-vehiculo', 'ver-diagnostico', 'ver-asignacion-servicio'])
                <x-nav.link-collapse id="collapseServicios"
                    icon="fas fa-cogs"
                    content="Servicios">

                    @can('ver-servicio')
                    <x-nav.link-collapse-item :href="route('servicios.index')" content="Ver" />
                    @endcan
                    @can('ver-vehiculo')
                    <x-nav.link-collapse-item :href="route('vehiculos.index')" content="Vehiculos" />
                    @endcan
                    @can('ver-recepcion-vehiculo')
                    <x-nav.link-collapse-item :href="route('recepcionVehiculos.index')" content="Recepción de vehículo" />
                    @endcan
                    @can('ver-diagnostico')
                    <x-nav.link-collapse-item :href="route('diagnosticos.index')" content="Diagnóstico" />
                    @endcan
                    @can('ver-asignacion-servicio')
                    <x-nav.link-collapse-item :href="route('asignacionVehiculos.index')" content="Asignación de servicio" />
                    @endcan
                </x-nav.link-collapse>
                @endcanany

                @can('ver-producto')
                <x-nav.nav-link content='Productos' icon='fa-brands fa-shopify' :href="route('productos.index')"/>
                @endcan

                @can('ver-inventario')
                <x-nav.nav-link content='Inventario' icon='fa-solid fa-book' :href="route('inventario.index')"/>
                @endcan

            
               @can('ver-kardex')
                    <x-nav.nav-link content='Kardex' icon='fa-solid fa-file' :href="route('kardex.index')"/>
               @endcan
               

                @can('ver-cliente')
                <x-nav.nav-link content='Clientes' icon='fa-solid fa-users' :href="route('clientes.index')"/>
                @endcan

                @can('ver-proveedore')
                <x-nav.nav-link content='Proveedores' icon='fa-solid fa-user-group' :href="route('proveedores.index')"/>
                @endcan

                @can('ver-caja')
                     <x-nav.nav-link content='Caja' icon='fa-solid fa-money-bill' :href="route('cajas.index')"/>
                @endcan
              

               {{-- --- Sección de Reportes como menú desplegable --- --}}
                {{-- --- Sección de Reportes como menú desplegable --- --}}
                
                @can('ver-reportes') {{-- Permiso general para ver la sección de reportes --}}
                <x-nav.link-collapse id="collapseReportes"
                    icon="fa-solid fa-chart-bar" 
                    content="Ver Reportes">

                    {{-- Enlace al reporte de ventas por fechas --}}
                    @can('ver-reporte-ventas-fechas')
                    <x-nav.link-collapse-item :href="route('reportes.ventas.index')" content="Ventas por Fechas"/>
                    @endcan

                    {{-- Enlace al reporte de compras por fechas --}}
                    @can('ver-reporte-compras-fechas')
                    <x-nav.link-collapse-item :href="route('reportes.compras.index')" content="Compras por Fechas"/>
                    @endcan

                    {{-- Enlace al reporte de productos más vendidos --}}
                    @can('ver-reporte-productos-mas-vendidos')
                    <x-nav.link-collapse-item :href="route('reportes.productos_mas_vendidos.index')" content="Productos Más Vendidos"/>
                    @endcan

                    {{-- Enlace al reporte de marcas más vendidas --}}
                    @can('ver-reporte-marcas-mas-vendidas')
                    <x-nav.link-collapse-item :href="route('reportes.marcas_mas_vendidas.index')" content="Marcas Más Vendidas"/>
                    @endcan

                    {{-- enlace para el Reporte de Búsqueda General --}}
                    @can('ver-reporte-busqueda-general')
                    <x-nav.link-collapse-item :href="route('reportes.busqueda.index')" content="Búsqueda General"/>
                    @endcan

                    {{--  enlace para el Reporte de Servicios Más Realizados --}}
                    @can('ver-reporte-servicios-mas-realizados')
                    <x-nav.link-collapse-item :href="route('reportes.serviciosMasRealizados')" content="Servicios Más Realizados"/>
                    @endcan

                    {{--  ENLACE PARA EL REPORTE DE SERVICIOS POR CLIENTE! --}}
                    @can('ver-reporte-servicios-por-cliente')
                    <x-nav.link-collapse-item :href="route('reportes.clienteServicios.index')" content="Servicios por Cliente"/>
                    @endcan

                    {{--  ENLACE PARA EL REPORTE DE SERVICIOS POR EMPLEADO! --}}
                    @can('ver-reporte-servicios-por-empleado')
                    <x-nav.link-collapse-item :href="route('reportes.empleadoServicios.index')" content="Servicios por Empleado"/>
                    @endcan

                    {{--  ENLACE PARA EL REPORTE DE SERVICIOS Y PRODUCTOS POR FECHA! --}}
                    @can('ver-reporte-venta-servicio')
                    <x-nav.link-collapse-item :href="route('reportes.servicioProductoFecha.index')" content="Venta de Servicio"/>
                    @endcan

                    {{--  ENLACE PARA EL REPORTE DE SERVICIOS POR VEHÍCULO! --}}
                    @can('ver-reporte-servicios-por-vehiculo')
                    <x-nav.link-collapse-item :href="route('reportes.vehiculoServicios.index')" content="Servicios por Vehículo"/>
                    @endcan

                </x-nav.link-collapse>
                @endcan
                
                @hasrole('administrador')
                <x-nav.heading>OTROS</x-nav.heading>
                @endhasrole

                

                @can('ver-empresa')
                <x-nav.nav-link content='Empresa' icon='fa-solid fa-city' :href="route('empresa.index')"/>
                @endcan

                @can('ver-empleado')
                <x-nav.nav-link content='Empleados' icon='fa-solid fa-file' :href="route('empleados.index')"/>
                @endcan


                @can('ver-user')
                <x-nav.nav-link content='Usuarios' icon='fa-solid fa-user' :href="route('users.index')"/>
                @endcan

                @can('ver-role')
                <x-nav.nav-link content='Roles' icon='fa-solid fa-person-circle-plus' :href="route('roles.index')"/>
                @endcan


            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Bienvenido:</div>
            {{ auth()->user()->name }}
        </div>
    </nav>
</div>