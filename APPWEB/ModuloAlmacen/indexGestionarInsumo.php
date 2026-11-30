<?php

require_once __DIR__ . '/controlGestionarInsumo.php';

class indexGestionarInsumo
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlGestionarInsumo();
        $control->mostrarListado();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexGestionarInsumo())->activar();
}
