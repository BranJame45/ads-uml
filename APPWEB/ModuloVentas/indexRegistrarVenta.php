<?php

require_once __DIR__ . '/controlRegistrarVenta.php';

class indexRegistrarVenta
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlRegistrarVenta();
        $control->mostrarSeleccionCliente();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexRegistrarVenta())->activar();
}
