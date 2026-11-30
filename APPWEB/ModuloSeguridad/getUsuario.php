<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarUsuario.php';

class getUsuario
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
        string $documento,
        string $nombre_completo,
        string $username,
        string $password
    ): int {
        if (
            trim($documento) === '' ||
            trim($nombre_completo) === '' ||
            trim($username) === '' ||
            trim($password) === ''
        ) {
            return 0;
        }
        return 1;
    }

    public function validarCamposEdicion(string $nombre_completo, string $username): int
    {
        if (trim($nombre_completo) === '' || trim($username) === '') {
            return 0;
        }
        return 1;
    }

    public function validarRolesSeleccionados(array $roles): bool
    {
        $rolesValidos = array_filter(
            array_map('intval', $roles),
            static fn(int $idRol): bool => $idRol > 0
        );
        return count($rolesValidos) > 0;
    }

    public function procesarPOST(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarUsuario();

        if (isset($_POST['btnBuscar'])) {
            if (!$this->validarBoton((string)$_POST['btnBuscar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un DNI, nombre o rol para buscar',
                    'indexGestionarUsuario.php'
                );
                return;
            }
            $control->buscarUsuarios($textoBusqueda);
            return;
        }

        if (isset($_POST['btnNuevoUsuario'])) {
            if (!$this->validarBoton((string)$_POST['btnNuevoUsuario'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $control->mostrarFormularioAgregar();
            return;
        }

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnGuardarNuevo'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $documento = htmlspecialchars(trim((string)($_POST['documento'] ?? '')), ENT_QUOTES, 'UTF-8');
            $nombre_completo = htmlspecialchars(trim((string)($_POST['nombre_completo'] ?? '')), ENT_QUOTES, 'UTF-8');
            $username = htmlspecialchars(trim((string)($_POST['username'] ?? '')), ENT_QUOTES, 'UTF-8');
            $password = trim((string)($_POST['password'] ?? ''));
            $roles = $this->extraerRoles((array)($_POST['roles'] ?? []));

            if ($this->validarCampos($documento, $nombre_completo, $username, $password) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El DNI, nombre, usuario y contraseña son obligatorios',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            if (!$this->validarRolesSeleccionados($roles)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe asignar al menos un rol al usuario',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            $control->agregarUsuario($documento, $nombre_completo, $username, $password, $roles);
            return;
        }

        if (isset($_POST['btnEditarUsuario'])) {
            if (!$this->validarBoton((string)$_POST['btnEditarUsuario'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $control->mostrarFormularioEditar($id_usu);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $nombre_completo = htmlspecialchars(trim((string)($_POST['nombre_completo'] ?? '')), ENT_QUOTES, 'UTF-8');
            $username = htmlspecialchars(trim((string)($_POST['username'] ?? '')), ENT_QUOTES, 'UTF-8');
            $password = trim((string)($_POST['password'] ?? ''));
            $roles = $this->extraerRoles((array)($_POST['roles'] ?? []));

            if ($this->validarCamposEdicion($nombre_completo, $username) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre y el usuario son obligatorios',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            if (!$this->validarRolesSeleccionados($roles)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe asignar al menos un rol al usuario',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            $control->editarUsuario($id_usu, $nombre_completo, $username, $password, $roles);
            return;
        }

        if (isset($_POST['btnCambiarEstado'])) {
            if (!$this->validarBoton((string)$_POST['btnCambiarEstado'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $control->cambiarEstadoUsuario($id_usu);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexGestionarUsuario.php'
        );
    }

    private function extraerRoles(array $rolesCrudos): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', $rolesCrudos),
            static fn(int $idRol): bool => $idRol > 0
        )));
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getUsuario())->procesarPOST();
}
