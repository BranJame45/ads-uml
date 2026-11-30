<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarCliente.php';

class getCliente
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoBusqueda(string $textoBusqueda): bool
    {
        return trim($textoBusqueda) !== '';
    }

    public function validarCampos(string $tipo_documento, string $documento, string $nombre): int
    {
        if (trim($tipo_documento) === '' || trim($documento) === '' || trim($nombre) === '') {
            return 0;
        }
        return 1;
    }

    public function validarFormatoDocumento(string $tipo_documento, string $documento): bool
    {
        if (!ctype_digit($documento)) {
            return false;
        }
        if ($tipo_documento === 'DNI') {
            return strlen($documento) === 8;
        }
        if ($tipo_documento === 'RUC') {
            return strlen($documento) === 11;
        }
        return false;
    }

    public function validarCamposEdicion(string $nombre): int
    {
        return trim($nombre) === '' ? 0 : 1;
    }

    public function procesarPOST(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarCliente();

        if (isset($_POST['btnBuscar'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un documento o nombre para buscar',
                    'indexGestionarCliente.php'
                );
                return;
            }
            $control->buscarClientes($textoBusqueda);
            return;
        }

        if (isset($_POST['btnCancelar']) || isset($_POST['btnCerrar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnNuevoCliente'])) {
            if (!$this->validarBoton((string)$_POST['btnNuevoCliente'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $control->mostrarFormularioAgregar();
            return;
        }

        if (isset($_POST['btnGuardarNuevo'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $tipo_documento = trim((string)($_POST['tipo_documento'] ?? ''));
            $documento = trim((string)($_POST['documento'] ?? ''));
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $telefono = trim((string)($_POST['telefono'] ?? ''));
            $correo = trim((string)($_POST['correo'] ?? ''));
            $direccion = trim((string)($_POST['direccion'] ?? ''));

            if ($this->validarCampos($tipo_documento, $documento, $nombre) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El tipo de documento, número de documento y nombre son obligatorios',
                    'indexGestionarCliente.php'
                );
                return;
            }

            if (!$this->validarFormatoDocumento($tipo_documento, $documento)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El DNI debe tener 8 dígitos o el RUC 11 dígitos',
                    'indexGestionarCliente.php'
                );
                return;
            }

            $control->agregarCliente($tipo_documento, $documento, $nombre, $telefono, $correo, $direccion);
            return;
        }

        if (isset($_POST['btnEditarCliente'])) {
            if (!$this->validarBoton((string)$_POST['btnEditarCliente'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? 0);
            $control->mostrarFormularioEditar($id_cliente);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? 0);
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $telefono = trim((string)($_POST['telefono'] ?? ''));
            $correo = trim((string)($_POST['correo'] ?? ''));
            $direccion = trim((string)($_POST['direccion'] ?? ''));

            if ($this->validarCamposEdicion($nombre) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre o razón social es obligatorio',
                    'indexGestionarCliente.php'
                );
                return;
            }

            $control->editarCliente($id_cliente, $nombre, $telefono, $correo, $direccion);
            return;
        }

        if (isset($_POST['btnEliminarCliente'])) {
            if (!$this->validarBoton((string)$_POST['btnEliminarCliente'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? 0);
            $control->confirmarEliminacion($id_cliente);
            return;
        }

        if (isset($_POST['btnAceptar'])) {
            if (!$this->validarBoton((string)$_POST['btnAceptar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_prod'] ?? ($_POST['id'] ?? 0));
            $control->eliminarCliente($id_cliente);
            return;
        }

        if (isset($_POST['btnHistorialCliente'])) {
            if (!$this->validarBoton((string)$_POST['btnHistorialCliente'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? 0);
            $control->verHistorialCliente($id_cliente);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexGestionarCliente.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getCliente())->procesarPOST();
}
