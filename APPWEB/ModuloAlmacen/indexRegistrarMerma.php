<?php

require_once __DIR__ . '/controlRegistrarMerma.php';

class indexRegistrarMerma
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlRegistrarMerma();
        $control->mostrarFormularioMerma();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexRegistrarMerma())->activar();
}
