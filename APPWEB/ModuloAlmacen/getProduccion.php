<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlRegistrarProduccion.php';

class getProduccion
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoBusqueda(string $textoBusqueda): bool
    {
        return trim($textoBusqueda) !== '';
    }

    public function validarProductoEnSesion(int $id_producto): bool
    {
        return $id_producto > 0;
    }

    public function validarCantidadProducir(int $cantidad_producir): bool
    {
        return $cantidad_producir > 0;
    }

    public function validarRecetaEnSesion(array $recetaCalculada): bool
    {
        return !empty($recetaCalculada);
    }

    public function procesarPOST(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlRegistrarProduccion();

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnBuscarProducto'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscarProducto'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un nombre o código de producto',
                    'indexRegistrarProduccion.php'
                );
                return;
            }
            $control->buscarProductoTerminado($textoBusqueda);
            return;
        }

        if (isset($_POST['btnCalcularInsumos'])) {
            if (!$this->validarBoton((string)$_POST['btnCalcularInsumos'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_producto = (int)($_POST['id_producto'] ?? ($_SESSION['prod_producto']['id_prod'] ?? 0));
            if (!$this->validarProductoEnSesion($id_producto)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe buscar y seleccionar un producto antes de calcular',
                    'indexRegistrarProduccion.php'
                );
                return;
            }

            $cantidad_producir = (int)($_POST['cantidad_producir'] ?? 0);
            if (!$this->validarCantidadProducir($cantidad_producir)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La cantidad a producir debe ser mayor a cero',
                    'indexRegistrarProduccion.php'
                );
                return;
            }

            $control->calcularInsumos($id_producto, $cantidad_producir);
            return;
        }

        if (isset($_POST['btnConfirmarProduccion'])) {
            if (!$this->validarBoton((string)$_POST['btnConfirmarProduccion'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $recetaCalculada = $_SESSION['prod_receta'] ?? [];
            if (!$this->validarRecetaEnSesion($recetaCalculada)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe calcular los insumos requeridos antes de confirmar',
                    'indexRegistrarProduccion.php'
                );
                return;
            }

            $id_producto = (int)($_POST['id_producto'] ?? ($_SESSION['prod_producto']['id_prod'] ?? 0));
            $cantidad_producida = (int)($_POST['cantidad_producida'] ?? ($_SESSION['prod_cantidad'] ?? 0));
            $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);

            $control->confirmarProduccion($id_producto, $cantidad_producida, $id_usuario);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexRegistrarProduccion.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getProduccion())->procesarPOST();
}
