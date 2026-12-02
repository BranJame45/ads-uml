<?php

require_once __DIR__ . '/controlRegistrarMerma.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario']['id_usu'])) {
    header('Location: ../ModuloSeguridad/indexAutenticarUsuario.php');
    exit;
}

$control = new controlRegistrarMerma();
$control->mostrarFormularioMerma();

