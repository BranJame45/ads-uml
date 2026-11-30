<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlAutenticarUsuario.php';

class getAutenticar
{
    public function validarBoton(string $btnIngresar): bool
    {
        return trim($btnIngresar) !== '';
    }

    public function validarCampos(string $username, string $password): int
    {
        if (trim($username) === '' || trim($password) === '') {
            return 0;
        }
        return 1;
    }

    public function procesarPOST(): void
    {
        $btnIngresar = $_SERVER['REQUEST_METHOD'] === 'POST' ? (string)($_POST['btnIngresar'] ?? '') : '';

        if (!$this->validarBoton($btnIngresar)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        $username = htmlspecialchars(trim((string)($_POST['username'] ?? '')), ENT_QUOTES, 'UTF-8');
        $password = trim((string)($_POST['password'] ?? ''));

        if ($this->validarCampos($username, $password) === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Debe ingresar su usuario y contraseña',
                'indexAutenticarUsuario.php'
            );
            return;
        }

        $control = new controlAutenticarUsuario();
        $control->autenticarUsuario($username, $password);
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getAutenticar())->procesarPOST();
}
