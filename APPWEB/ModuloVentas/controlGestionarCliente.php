<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../shared/mensajeConfirmacion.php';
require_once __DIR__ . '/../Modelos/cliente.php';
require_once __DIR__ . '/../Modelos/venta.php';
require_once __DIR__ . '/formGestionarCliente.php';
require_once __DIR__ . '/formAgregarCliente.php';
require_once __DIR__ . '/formEditarCliente.php';
require_once __DIR__ . '/formHistorialCliente.php';

class controlGestionarCliente
{
    public function mostrarListado(): void
    {
        $modeloCliente = new cliente();
        $listadoClientes = $modeloCliente->obtenerClientesActivos();

        $vista = new formGestionarCliente();
        $vista->formGestionarClienteShow($listadoClientes);
    }

    public function buscarClientes(string $textoBusqueda): void
    {
        $modeloCliente = new cliente();
        $listadoClientes = $modeloCliente->obtenerClientesFiltrados($textoBusqueda);

        $vista = new formGestionarCliente();
        $vista->formGestionarClienteShow($listadoClientes, $textoBusqueda);
    }

    public function mostrarFormularioAgregar(): void
    {
        $vista = new formAgregarCliente();
        $vista->formAgregarClienteShow();
    }

    public function agregarCliente(
        string $tipo_documento,
        string $documento,
        string $nombre,
        string $telefono,
        string $correo,
        string $direccion
    ): void {
        $modeloCliente = new cliente();
        $existe = $modeloCliente->verificarDocumentoDuplicado($documento);

        if ($existe !== 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Ya existe un cliente registrado con ese número de documento',
                'indexGestionarCliente.php'
            );
            return;
        }

        $modeloCliente->registrarCliente($tipo_documento, $documento, $nombre, $telefono, $correo, $direccion);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Cliente registrado correctamente',
            'indexGestionarCliente.php'
        );
    }

    public function mostrarFormularioEditar(int $id_cliente): void
    {
        $modeloCliente = new cliente();
        $datosCliente = $modeloCliente->obtenerDatosCliente($id_cliente);

        if ($datosCliente === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El cliente solicitado no existe',
                'indexGestionarCliente.php'
            );
            return;
        }

        $vista = new formEditarCliente();
        $vista->formEditarClienteShow($datosCliente);
    }

    public function editarCliente(
        int $id_cliente,
        string $nombre,
        string $telefono,
        string $correo,
        string $direccion
    ): void {
        $modeloCliente = new cliente();
        $modeloCliente->actualizarCliente($id_cliente, $nombre, $telefono, $correo, $direccion);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Datos del cliente actualizados correctamente',
            'indexGestionarCliente.php'
        );
    }

    public function confirmarEliminacion(int $id_cliente): void
    {
        $confirm = new mensajeConfirmacion();
        $confirm->mensajeConfirmacionShow(
            '¿Está seguro de eliminar este cliente?',
            $id_cliente,
            'getCliente.php'
        );
    }

    public function eliminarCliente(int $id_cliente): void
    {
        $modeloCliente = new cliente();
        $existe = $modeloCliente->verificarExistenciaActiva($id_cliente);

        if ($existe === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El cliente solicitado no existe',
                'indexGestionarCliente.php'
            );
            return;
        }

        $modeloVenta = new venta();
        $totalVentas = $modeloVenta->contarVentasCliente($id_cliente);

        if ($totalVentas > 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'No se puede eliminar el cliente porque tiene ventas asociadas',
                'indexGestionarCliente.php'
            );
            return;
        }

        $modeloCliente->desactivarCliente($id_cliente);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Cliente eliminado correctamente',
            'indexGestionarCliente.php'
        );
    }

    public function verHistorialCliente(int $id_cliente): void
    {
        $modeloVenta = new venta();
        $historialCompras = $modeloVenta->obtenerHistorialCliente($id_cliente);

        $vista = new formHistorialCliente();
        $vista->formHistorialClienteShow($historialCompras);
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }
}
