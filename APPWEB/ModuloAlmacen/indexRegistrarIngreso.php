<?php

require_once __DIR__ . '/controlRegistrarIngreso.php';

class indexRegistrarIngreso
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlRegistrarIngreso();
        $control->mostrarHistorial();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexRegistrarIngreso())->activar();
}
