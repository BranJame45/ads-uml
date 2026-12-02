<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlActualizarClave.php';

class getActualizarClave
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampos(string $claveActual, string $claveNueva): int
    {
        if (trim($claveActual) === '' || trim($claveNueva) === '') {
            return 0;
        }
        return 1;
    }

    public function validarLongitudClave(string $claveNueva): bool
    {
        return mb_strlen($claveNueva, 'UTF-8') >= 8;
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getActualizarClave();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexActualizarClave.php'
            );
            return;
        }

        $control = new controlActualizarClave();

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        $btnGuardar = (string)($_POST['btnGuardar'] ?? '');
        if (!$get->validarBoton($btnGuardar)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexActualizarClave.php'
            );
            return;
        }

        $claveActual = trim((string)($_POST['claveActual'] ?? ''));
        $claveNueva = trim((string)($_POST['claveNueva'] ?? ''));

        if ($get->validarCampos($claveActual, $claveNueva) === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Debe completar la contraseña actual y la nueva contraseña',
                'indexActualizarClave.php'
            );
            return;
        }

        if (!$get->validarLongitudClave($claveNueva)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'La nueva contraseña debe tener al menos 8 caracteres',
                'indexActualizarClave.php'
            );
            return;
        }

        $id_usu = (int)($_SESSION['usuario']['id_usu'] ?? 0);
        if ($id_usu <= 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        $control->actualizarClave($id_usu, $claveActual, $claveNueva);
    
    })();
}
