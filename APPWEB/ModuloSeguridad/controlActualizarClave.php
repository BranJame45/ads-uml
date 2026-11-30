<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/usuario.php';
require_once __DIR__ . '/formActualizarClave.php';
require_once __DIR__ . '/formPanelPrincipal.php';

class controlActualizarClave
{
    public function mostrarFormularioActualizarClave(): void
    {
        $vista = new formActualizarClave();
        $vista->formActualizarClaveShow();
    }

    public function actualizarClave(int $id_usu, string $claveActual, string $claveNueva): void
    {
        $modeloUsuario = new usuario();
        $passwordBD = $modeloUsuario->obtenerPasswordActual($id_usu);

        if ($passwordBD === null || !$this->verificarPasswordActual($claveActual, $passwordBD)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'La contraseña actual ingresada es incorrecta',
                'indexActualizarClave.php'
            );
            return;
        }

        $passwordEncriptada = $this->encriptarPassword($claveNueva);
        $modeloUsuario->actualizarPassword($id_usu, $passwordEncriptada);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Contraseña actualizada correctamente',
            'indexActualizarClave.php'
        );
    }

    public function verificarPasswordActual(string $claveActual, string $passwordBD): bool
    {
        if ($passwordBD === '') {
            return false;
        }
        $info = password_get_info($passwordBD);
        if (!empty($info['algo'])) {
            return password_verify($claveActual, $passwordBD);
        }
        return hash_equals($passwordBD, $claveActual);
    }

    public function encriptarPassword(string $claveNueva): string
    {
        return password_hash($claveNueva, PASSWORD_BCRYPT);
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $datosUsuario = $_SESSION['usuario'] ?? [];
        $listadoRoles = $_SESSION['roles'] ?? [];

        $panel = new formPanelPrincipal();
        $panel->formPanelPrincipalShow($datosUsuario, $listadoRoles);
    }
}
