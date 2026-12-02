<?php

require_once __DIR__ . '/controlActualizarClave.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario']['id_usu'])) {
    header('Location: indexAutenticarUsuario.php');
    exit;
}

$control = new controlActualizarClave();
$control->mostrarFormularioActualizarClave();

