<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlRecuperarClave.php';

class getRecuperarClave
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoUsername(string $username): bool
    {
        return trim($username) !== '';
    }

    public function validarCampoRespuesta(string $respuesta_secreta): bool
    {
        return trim($respuesta_secreta) !== '';
    }

    public function validarLongitudClave(string $claveNueva): bool
    {
        return mb_strlen($claveNueva, 'UTF-8') >= 8;
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getRecuperarClave();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexRecuperarClave.php'
            );
        };

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlRecuperarClave();

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnBuscarUsuario'])) {
            if (!$get->validarBoton((string)$_POST['btnBuscarUsuario'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $username = trim((string)($_POST['username'] ?? ''));
            if (!$get->validarCampoUsername($username)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar su nombre de usuario',
                    'indexRecuperarClave.php'
                );
                return;
            }
            $control->buscarUsuario($username);
            return;
        }

        if (isset($_POST['btnVerificarRespuesta'])) {
            if (!$get->validarBoton((string)$_POST['btnVerificarRespuesta'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $respuesta_secreta = trim((string)($_POST['respuesta_secreta'] ?? ''));
            if (!$get->validarCampoRespuesta($respuesta_secreta)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar su respuesta secreta',
                    'indexRecuperarClave.php'
                );
                return;
            }
            $id_usu = (int)($_SESSION['recuperar_id_usu'] ?? 0);
            if ($id_usu <= 0) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $control->verificarRespuesta($id_usu, $respuesta_secreta);
            return;
        }

        if (isset($_POST['btnGuardarClave'])) {
            if (!$get->validarBoton((string)$_POST['btnGuardarClave'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $claveNueva = trim((string)($_POST['claveNueva'] ?? ''));
            if (!$get->validarLongitudClave($claveNueva)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La nueva contraseña debe tener al menos 8 caracteres',
                    'indexRecuperarClave.php'
                );
                return;
            }
            $id_usu = (int)($_SESSION['recuperar_id_usu'] ?? 0);
            if ($id_usu <= 0 || empty($_SESSION['recuperar_verificado'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $control->guardarNuevaClave($id_usu, $claveNueva);
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
