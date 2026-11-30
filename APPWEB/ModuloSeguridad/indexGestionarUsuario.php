<?php

require_once __DIR__ . '/controlGestionarUsuario.php';

class indexGestionarUsuario
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlGestionarUsuario();
        $control->mostrarListado();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexGestionarUsuario())->activar();
}
