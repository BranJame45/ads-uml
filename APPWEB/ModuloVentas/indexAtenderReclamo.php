<?php

require_once __DIR__ . '/controlAtenderReclamo.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario']['id_usu'])) {
    header('Location: ../ModuloSeguridad/indexAutenticarUsuario.php');
    exit;
}

$control = new controlAtenderReclamo();
$control->mostrarVentanaReclamo();

