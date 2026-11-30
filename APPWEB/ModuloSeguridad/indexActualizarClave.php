<?php

require_once __DIR__ . '/controlActualizarClave.php';

class indexActualizarClave
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $control = new controlActualizarClave();
        $control->mostrarFormularioActualizarClave();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexActualizarClave())->activar();
}
