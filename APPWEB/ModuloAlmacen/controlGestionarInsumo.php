<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../shared/mensajeConfirmacion.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/../Modelos/categoria.php';
require_once __DIR__ . '/../Modelos/unidad_medida.php';
require_once __DIR__ . '/../Modelos/proveedor.php';
require_once __DIR__ . '/formGestionarInsumo.php';
require_once __DIR__ . '/formAgregarInsumo.php';
require_once __DIR__ . '/formEditarInsumo.php';

class controlGestionarInsumo
{
    public function mostrarListado(): void
    {
        $modelo = new producto();
        $listadoInsumos = $modelo->obtenerInsumosActivos();

        $vista = new formGestionarInsumo();
        $vista->formGestionarInsumoShow($listadoInsumos);
    }

    public function buscarInsumos(string $textoBusqueda): void
    {
        $modelo = new producto();
        $listadoInsumos = $modelo->obtenerInsumosFiltrados($textoBusqueda);

        $vista = new formGestionarInsumo();
        $vista->formGestionarInsumoShow($listadoInsumos, $textoBusqueda);
    }

    public function mostrarFormularioAgregar(): void
    {
        $listadoCategorias = (new categoria())->obtenerCategoriasActivas();
        $listadoUnidades = (new unidad_medida())->obtenerUnidadesActivas();
        $listadoProveedores = (new proveedor())->obtenerProveedoresActivos();

        $vista = new formAgregarInsumo();
        $vista->formAgregarInsumoShow($listadoCategorias, $listadoUnidades, $listadoProveedores);
    }

    public function agregarInsumo(
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        int $id_prov,
        float $costo_unitario,
        float $stock_minimo
    ): void {
        $modelo = new producto();
        if ($modelo->verificarNombreInsumoDuplicado($nombre) !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Ya existe un insumo registrado con ese nombre',
                'indexGestionarInsumo.php'
            );
            return;
        }

        $modelo->registrarInsumo($nombre, $descripcion, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Insumo registrado correctamente',
            'indexGestionarInsumo.php'
        );
    }

    public function mostrarFormularioEditar(int $id_prod): void
    {
        $modelo = new producto();
        $datosInsumo = $modelo->obtenerDatosInsumo($id_prod);

        if ($datosInsumo === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El insumo solicitado no existe',
                'indexGestionarInsumo.php'
            );
            return;
        }

        $listadoCategorias = (new categoria())->obtenerCategoriasActivas();
        $listadoUnidades = (new unidad_medida())->obtenerUnidadesActivas();
        $listadoProveedores = (new proveedor())->obtenerProveedoresActivos();

        $vista = new formEditarInsumo();
        $vista->formEditarInsumoShow($datosInsumo, $listadoCategorias, $listadoUnidades, $listadoProveedores);
    }

    public function editarInsumo(
        int $id_prod,
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        int $id_prov,
        float $costo_unitario,
        float $stock_minimo
    ): void {
        $modelo = new producto();
        if ($modelo->verificarNombreEnOtroInsumo($nombre, $id_prod) !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El nombre ya está siendo usado por otro insumo',
                'indexGestionarInsumo.php'
            );
            return;
        }

        $modelo->actualizarInsumo($id_prod, $nombre, $descripcion, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Datos del insumo actualizados correctamente',
            'indexGestionarInsumo.php'
        );
    }

    public function confirmarBaja(int $id_prod): void
    {
        $confirm = new mensajeConfirmacion();
        $confirm->mensajeConfirmacionShow(
            '¿Está seguro de dar de baja este insumo?',
            $id_prod,
            'getInsumo.php'
        );
    }

    public function darBajaInsumo(int $id_prod): void
    {
        $modelo = new producto();
        if ($modelo->verificarExistenciaInsumoActiva($id_prod) === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El insumo solicitado no existe',
                'indexGestionarInsumo.php'
            );
            return;
        }

        $modelo->desactivarInsumo($id_prod);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Insumo dado de baja correctamente',
            'indexGestionarInsumo.php'
        );
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }
}
