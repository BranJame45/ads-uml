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
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getUsuario();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexGestionarUsuario.php'
            );
        };
        $extraerRoles = static function (array $rolesRaw): array {
            $roles = [];
            foreach ($rolesRaw as $r) {
                $id = (int)$r;
                if ($id > 0) {
                    $roles[] = $id;
                }
            }
            return array_values(array_unique($roles));
        };

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarUsuario();

        if (isset($_POST['btnBuscar'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$get->validarCampoBusqueda($textoBusqueda)) {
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
            if (!$get->validarBoton((string)$_POST['btnNuevoUsuario'])) {
                $mostrarAccesoNoPermitido();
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
            if (!$get->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $documento = trim((string)($_POST['documento'] ?? ''));
            $nombre_completo = trim((string)($_POST['nombre_completo'] ?? ''));
            $username = trim((string)($_POST['username'] ?? ''));
            $password = trim((string)($_POST['password'] ?? ''));
            $roles = $extraerRoles((array)($_POST['roles'] ?? []));

            if ($get->validarCampos($documento, $nombre_completo, $username, $password) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El DNI, nombre, usuario y contraseña son obligatorios',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            if (!$get->validarRolesSeleccionados($roles)) {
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
            if (!$get->validarBoton((string)$_POST['btnEditarUsuario'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $control->mostrarFormularioEditar($id_usu);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$get->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $nombre_completo = trim((string)($_POST['nombre_completo'] ?? ''));
            $username = trim((string)($_POST['username'] ?? ''));
            $password = trim((string)($_POST['password'] ?? ''));
            $roles = $extraerRoles((array)($_POST['roles'] ?? []));

            if ($get->validarCamposEdicion($nombre_completo, $username) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre y el usuario son obligatorios',
                    'indexGestionarUsuario.php'
                );
                return;
            }

            if (!$get->validarRolesSeleccionados($roles)) {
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
            if (!$get->validarBoton((string)$_POST['btnCambiarEstado'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_usu = (int)($_POST['id_usu'] ?? 0);
            $control->cambiarEstadoUsuario($id_usu);
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
