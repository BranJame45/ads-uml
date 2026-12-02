<?php

require_once __DIR__ . '/controlGestionarUsuario.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario']['id_usu'])) {
    header('Location: indexAutenticarUsuario.php');
    exit;
}

$control = new controlGestionarUsuario();
$control->mostrarListado();

