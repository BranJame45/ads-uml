<?php

require_once __DIR__ . '/controlAtenderReclamo.php';

class indexAtenderReclamo
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlAtenderReclamo();
        $control->mostrarVentanaReclamo();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexAtenderReclamo())->activar();
}
