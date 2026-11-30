<?php

require_once __DIR__ . '/controlGestionarProducto.php';

class indexGestionarProducto
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlGestionarProducto();
        $control->mostrarListado();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexGestionarProducto())->activar();
}
