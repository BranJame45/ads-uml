<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../shared/mensajeConfirmacion.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/../Modelos/categoria.php';
require_once __DIR__ . '/../Modelos/unidad_medida.php';
require_once __DIR__ . '/formGestionarProducto.php';
require_once __DIR__ . '/formAgregarProducto.php';
require_once __DIR__ . '/formEditarProducto.php';

class controlGestionarProducto
{
    public function mostrarListado(): void
    {
        $modeloProducto = new producto();
        $listadoProductos = $modeloProducto->obtenerProductosActivos();

        $vista = new formGestionarProducto();
        $vista->formGestionarProductoShow($listadoProductos);
    }

    public function buscarProductos(string $textoBusqueda): void
    {
        $modeloProducto = new producto();
        $listadoFiltrado = $modeloProducto->obtenerProductosFiltrados($textoBusqueda);

        $vista = new formGestionarProducto();
        $vista->formGestionarProductoShow($listadoFiltrado, $textoBusqueda);
    }

    public function mostrarFormularioAgregar(): void
    {
        $modeloCategoria = new categoria();
        $listadoCategorias = $modeloCategoria->obtenerCategoriasActivas();

        $modeloUnidad = new unidad_medida();
        $listadoUnidades = $modeloUnidad->obtenerUnidadesActivas();

        $vista = new formAgregarProducto();
        $vista->formAgregarProductoShow($listadoCategorias, $listadoUnidades);
    }

    public function agregarProducto(
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        float $precio_venta,
        float $stock_minimo
    ): void {
        $modeloProducto = new producto();
        $resultado = $modeloProducto->verificarNombreDuplicado($nombre);

        if ($resultado !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Ya existe un producto registrado con ese nombre',
                'indexGestionarProducto.php'
            );
            return;
        }

        $modeloProducto->registrarProducto(
            $nombre,
            $descripcion,
            $id_categoria,
            $id_unidad,
            $precio_venta,
            $stock_minimo
        );

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Producto registrado correctamente',
            'indexGestionarProducto.php'
        );
    }

    public function mostrarFormularioEditar(int $id_prod): void
    {
        $modeloProducto = new producto();
        $datosProducto = $modeloProducto->obtenerDatosProducto($id_prod);

        if ($datosProducto === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El producto solicitado no existe',
                'indexGestionarProducto.php'
            );
            return;
        }

        $modeloCategoria = new categoria();
        $listadoCategorias = $modeloCategoria->obtenerCategoriasActivas();

        $modeloUnidad = new unidad_medida();
        $listadoUnidades = $modeloUnidad->obtenerUnidadesActivas();

        $vista = new formEditarProducto();
        $vista->formEditarProductoShow($datosProducto, $listadoCategorias, $listadoUnidades);
    }

    public function editarProducto(
        int $id_prod,
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        float $precio_venta,
        float $stock_minimo
    ): void {
        $modeloProducto = new producto();
        $resultado = $modeloProducto->verificarNombreEnOtroProducto($nombre, $id_prod);

        if ($resultado !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El nombre ya está siendo usado por otro producto',
                'indexGestionarProducto.php'
            );
            return;
        }

        $modeloProducto->actualizarProducto(
            $id_prod,
            $nombre,
            $descripcion,
            $id_categoria,
            $id_unidad,
            $precio_venta,
            $stock_minimo
        );

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Datos del producto actualizados correctamente',
            'indexGestionarProducto.php'
        );
    }

    public function confirmarBaja(int $id_prod): void
    {
        $confirmacion = new mensajeConfirmacion();
        $confirmacion->mensajeConfirmacionShow(
            '¿Está seguro de dar de baja este producto?',
            $id_prod,
            'getProducto.php'
        );
    }

    public function darBajaProducto(int $id_prod): void
    {
        $modeloProducto = new producto();
        $resultado = $modeloProducto->verificarExistenciaActiva($id_prod);

        if ($resultado === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El producto solicitado no existe',
                'indexGestionarProducto.php'
            );
            return;
        }

        $modeloProducto->desactivarProducto($id_prod);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Producto dado de baja correctamente',
            'indexGestionarProducto.php'
        );
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }
}
