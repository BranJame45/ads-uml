<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../shared/mensajeConfirmacion.php';
require_once __DIR__ . '/../Modelos/proveedor.php';
require_once __DIR__ . '/formGestionarProveedor.php';
require_once __DIR__ . '/formAgregarProveedor.php';
require_once __DIR__ . '/formEditarProveedor.php';

class controlGestionarProveedor
{
    public function mostrarListado(): void
    {
        $modelo = new proveedor();
        $listadoProveedores = $modelo->obtenerProveedoresActivos();

        $vista = new formGestionarProveedor();
        $vista->formGestionarProveedorShow($listadoProveedores);
    }

    public function buscarProveedores(string $textoBusqueda): void
    {
        $modelo = new proveedor();
        $listadoProveedores = $modelo->obtenerProveedoresFiltrados($textoBusqueda);

        $vista = new formGestionarProveedor();
        $vista->formGestionarProveedorShow($listadoProveedores, $textoBusqueda);
    }

    public function mostrarFormularioAgregar(): void
    {
        $vista = new formAgregarProveedor();
        $vista->formAgregarProveedorShow();
    }

    public function agregarProveedor(
        string $razon_social,
        string $ruc,
        string $telefono,
        string $correo,
        string $direccion
    ): void {
        $modelo = new proveedor();
        $existe = $modelo->verificarRucDuplicado($ruc);

        if ($existe !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Ya existe un proveedor registrado con ese RUC',
                'indexGestionarProveedor.php'
            );
            return;
        }

        $modelo->registrarProveedor($razon_social, $ruc, $telefono, $correo, $direccion);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Proveedor registrado correctamente',
            'indexGestionarProveedor.php'
        );
    }

    public function mostrarFormularioEditar(int $id_prov): void
    {
        $modelo = new proveedor();
        $datosProveedor = $modelo->obtenerDatosProveedor($id_prov);

        if ($datosProveedor === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El proveedor solicitado no existe',
                'indexGestionarProveedor.php'
            );
            return;
        }

        $vista = new formEditarProveedor();
        $vista->formEditarProveedorShow($datosProveedor);
    }

    public function editarProveedor(
        int $id_prov,
        string $razon_social,
        string $telefono,
        string $correo,
        string $direccion
    ): void {
        $modelo = new proveedor();
        $modelo->actualizarProveedor($id_prov, $razon_social, $telefono, $correo, $direccion);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Datos del proveedor actualizados correctamente',
            'indexGestionarProveedor.php'
        );
    }

    public function confirmarEliminacion(int $id_prov): void
    {
        $confirm = new mensajeConfirmacion();
        $confirm->mensajeConfirmacionShow(
            '¿Está seguro de eliminar este proveedor?',
            $id_prov,
            'getProveedor.php'
        );
    }

    public function eliminarProveedor(int $id_prov): void
    {
        $modelo = new proveedor();
        $existe = $modelo->verificarExistenciaActiva($id_prov);

        if ($existe === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El proveedor solicitado no existe',
                'indexGestionarProveedor.php'
            );
            return;
        }

        $modelo->desactivarProveedor($id_prov);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Proveedor eliminado (inhabilitado) correctamente',
            'indexGestionarProveedor.php'
        );
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }
}
