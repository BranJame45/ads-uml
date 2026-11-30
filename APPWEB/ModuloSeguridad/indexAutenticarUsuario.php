<?php

require_once __DIR__ . '/formLogin.php';
require_once __DIR__ . '/formPanelPrincipal.php';

class indexAutenticarUsuario
{
    public function activar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_GET['logout']) && $_GET['logout'] === '1') {
            session_unset();
            session_destroy();
            header('Location: indexAutenticarUsuario.php');
            exit;
        }

        if (!empty($_SESSION['usuario']) && !empty($_SESSION['roles'])) {
            (new formPanelPrincipal())->formPanelPrincipalShow($_SESSION['usuario'], $_SESSION['roles']);
            return;
        }

        $vista = new formLogin();
        $vista->formLoginShow();
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new indexAutenticarUsuario())->activar();
}
