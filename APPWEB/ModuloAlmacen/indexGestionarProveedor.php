<?php

require_once __DIR__ . '/controlGestionarProveedor.php';

class indexGestionarProveedor
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlGestionarProveedor();
        $control->mostrarListado();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexGestionarProveedor())->activar();
}
