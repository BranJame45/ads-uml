<?php

require_once __DIR__ . '/controlGestionarMovimientos.php';

class indexGestionarMovimientos
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlGestionarMovimientos();
        $control->mostrarListado();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexGestionarMovimientos())->activar();
}
