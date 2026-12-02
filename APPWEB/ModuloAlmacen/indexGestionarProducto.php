<?php

require_once __DIR__ . '/controlGestionarProducto.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario']['id_usu'])) {
    header('Location: ../ModuloSeguridad/indexAutenticarUsuario.php');
    exit;
}

$control = new controlGestionarProducto();
$control->mostrarListado();

