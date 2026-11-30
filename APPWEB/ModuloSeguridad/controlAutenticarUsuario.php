<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/usuario.php';
require_once __DIR__ . '/../Modelos/usuario_rol.php';
require_once __DIR__ . '/formPanelPrincipal.php';

class controlAutenticarUsuario
{
    public function autenticarUsuario(string $username, string $password): void
    {
        $modeloUsuario = new usuario();
        $datosUsuario = $modeloUsuario->obtenerUsuarioPorUsername($username);

        if ($datosUsuario === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario ingresado no existe',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        if (!$this->verificarPassword($password, (string)($datosUsuario['password'] ?? ''))) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Contraseña incorrecta',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        if (!$this->verificarEstadoActivo((string)($datosUsuario['estado'] ?? ''))) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario se encuentra inactivo',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        $modeloRoles = new usuario_rol();
        $listadoRoles = $modeloRoles->obtenerRolesUsuario((int)$datosUsuario['id_usu']);

        unset($datosUsuario['password']);

        $panel = new formPanelPrincipal();
        $panel->formPanelPrincipalShow($datosUsuario, $listadoRoles);
    }

    public function verificarPassword(string $password, string $passwordHash): bool
    {
        if ($passwordHash === '') {
            return false;
        }
        $info = password_get_info($passwordHash);
        if (!empty($info['algo'])) {
            return password_verify($password, $passwordHash);
        }
        return hash_equals($passwordHash, $password);
    }

    public function verificarEstadoActivo(string $estado): bool
    {
        return $estado === 'Activo';
    }
}
