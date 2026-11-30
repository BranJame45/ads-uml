<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarProveedor.php';

class getProveedor
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoBusqueda(string $textoBusqueda): bool
    {
        return trim($textoBusqueda) !== '';
    }

    public function validarCampos(
        string $razon_social,
        string $ruc,
        string $telefono,
        string $correo,
        string $direccion
    ): int {
        if (
            trim($razon_social) === '' ||
            trim($ruc) === '' ||
            trim($telefono) === '' ||
            trim($correo) === '' ||
            trim($direccion) === ''
        ) {
            return 0;
        }
        return 1;
    }

    public function validarCamposEdicion(
        string $razon_social,
        string $telefono,
        string $correo,
        string $direccion
    ): int {
        if (
            trim($razon_social) === '' ||
            trim($telefono) === '' ||
            trim($correo) === '' ||
            trim($direccion) === ''
        ) {
            return 0;
        }
        return 1;
    }

    public function procesarPOST(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarProveedor();

        if (isset($_POST['btnBuscar'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar una razón social o RUC para buscar',
                    'indexGestionarProveedor.php'
                );
                return;
            }
            $control->buscarProveedores($textoBusqueda);
            return;
        }

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnNuevoProveedor'])) {
            if (!$this->validarBoton((string)$_POST['btnNuevoProveedor'])) {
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
            $razon_social = trim((string)($_POST['razon_social'] ?? ''));
            $ruc = trim((string)($_POST['ruc'] ?? ''));
            $telefono = trim((string)($_POST['telefono'] ?? ''));
            $correo = trim((string)($_POST['correo'] ?? ''));
            $direccion = trim((string)($_POST['direccion'] ?? ''));

            if ($this->validarCampos($razon_social, $ruc, $telefono, $correo, $direccion) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La razón social, RUC, teléfono, correo y dirección son obligatorios',
                    'indexGestionarProveedor.php'
                );
                return;
            }

            $control->agregarProveedor($razon_social, $ruc, $telefono, $correo, $direccion);
            return;
        }

        if (isset($_POST['btnEditarProveedor'])) {
            if (!$this->validarBoton((string)$_POST['btnEditarProveedor'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prov = (int)($_POST['id_prov'] ?? 0);
            $control->mostrarFormularioEditar($id_prov);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prov = (int)($_POST['id_prov'] ?? 0);
            $razon_social = trim((string)($_POST['razon_social'] ?? ''));
            $telefono = trim((string)($_POST['telefono'] ?? ''));
            $correo = trim((string)($_POST['correo'] ?? ''));
            $direccion = trim((string)($_POST['direccion'] ?? ''));

            if ($this->validarCamposEdicion($razon_social, $telefono, $correo, $direccion) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La razón social, teléfono, correo y dirección son obligatorios',
                    'indexGestionarProveedor.php'
                );
                return;
            }

            $control->editarProveedor($id_prov, $razon_social, $telefono, $correo, $direccion);
            return;
        }

        if (isset($_POST['btnEliminarProveedor'])) {
            if (!$this->validarBoton((string)$_POST['btnEliminarProveedor'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prov = (int)($_POST['id_prov'] ?? 0);
            $control->confirmarEliminacion($id_prov);
            return;
        }

        if (isset($_POST['btnAceptar'])) {
            if (!$this->validarBoton((string)$_POST['btnAceptar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prov = (int)($_POST['id_prod'] ?? ($_POST['id_prov'] ?? 0));
            $control->eliminarProveedor($id_prov);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexGestionarProveedor.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getProveedor())->procesarPOST();
}
