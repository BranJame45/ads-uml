<?php

require_once __DIR__ . '/controlRecuperarClave.php';

class indexRecuperarClave
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlRecuperarClave();
        $control->mostrarFormularioBuscarUsuario();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexRecuperarClave())->activar();
}
