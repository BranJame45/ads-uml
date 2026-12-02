<?php

require_once __DIR__ . '/controlRecuperarClave.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$control = new controlRecuperarClave();
$control->mostrarFormularioBuscarUsuario();

