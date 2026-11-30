<?php

require_once __DIR__ . '/controlRegistrarProduccion.php';

class indexRegistrarProduccion
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlRegistrarProduccion();
        $control->mostrarFormularioProduccion();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexRegistrarProduccion())->activar();
}
