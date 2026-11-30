<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/usuario.php';
require_once __DIR__ . '/formBuscarUsuario.php';
require_once __DIR__ . '/formPreguntaSecreta.php';
require_once __DIR__ . '/formNuevaClave.php';
require_once __DIR__ . '/formLogin.php';

class controlRecuperarClave
{
    public function mostrarFormularioBuscarUsuario(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['recuperar_id_usu'], $_SESSION['recuperar_verificado']);

        $vista = new formBuscarUsuario();
        $vista->formBuscarUsuarioShow();
    }

    public function buscarUsuario(string $username): void
    {
        $modeloUsuario = new usuario();
        $datosUsuario = $modeloUsuario->obtenerUsuarioPorUsername($username);

        if ($datosUsuario === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario ingresado no existe',
                'indexRecuperarClave.php'
            );
            return;
        }

        if (!$this->verificarEstadoActivo((string)($datosUsuario['estado'] ?? ''))) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario se encuentra inactivo',
                'indexRecuperarClave.php'
            );
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['recuperar_id_usu'] = (int)$datosUsuario['id_usu'];
        unset($_SESSION['recuperar_verificado']);

        $vista = new formPreguntaSecreta();
        $vista->formPreguntaSecretaShow((string)($datosUsuario['pregunta_secreta'] ?? ''));
    }

    public function verificarEstadoActivo(string $estado): bool
    {
        return $estado === 'Activo';
    }

    public function verificarRespuesta(int $id_usu, string $respuesta_secreta): void
    {
        $modeloUsuario = new usuario();
        $resultado = $modeloUsuario->verificarRespuestaSecreta($id_usu, $respuesta_secreta);

        if ($resultado === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'La respuesta secreta ingresada es incorrecta',
                'indexRecuperarClave.php'
            );
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['recuperar_verificado'] = true;

        $vista = new formNuevaClave();
        $vista->formNuevaClaveShow();
    }

    public function guardarNuevaClave(int $id_usu, string $claveNueva): void
    {
        $passwordEncriptada = $this->encriptarPassword($claveNueva);

        $modeloUsuario = new usuario();
        $modeloUsuario->actualizarPassword($id_usu, $passwordEncriptada);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['recuperar_id_usu'], $_SESSION['recuperar_verificado']);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Contraseña restablecida correctamente',
            'indexAutenticarUsuario.php'
        );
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
        unset($_SESSION['recuperar_id_usu'], $_SESSION['recuperar_verificado']);

        $login = new formLogin();
        $login->formLoginShow();
    }
}
