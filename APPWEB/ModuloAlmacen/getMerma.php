<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlRegistrarMerma.php';

class getMerma
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarTipoYBusqueda(string $tipo, string $textoBusqueda): bool
    {
        return ($tipo === 'Insumo' || $tipo === 'Terminado') && trim($textoBusqueda) !== '';
    }

    public function validarItemEnSesion(int $id_prod): bool
    {
        return $id_prod > 0;
    }

    public function validarCantidadYMotivo(float $cantidad, string $motivo): bool
    {
        return $cantidad > 0 && trim($motivo) !== '';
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

        $control = new controlRegistrarMerma();

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnBuscarItem'])) {
            $tipo = trim((string)($_POST['cboTipoItem'] ?? ''));
            $textoBusqueda = trim((string)($_POST['txtBuscarItem'] ?? ''));

            if (!$this->validarTipoYBusqueda($tipo, $textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe seleccionar el tipo de ítem e ingresar un nombre o código',
                    'indexRegistrarMerma.php'
                );
                return;
            }

            $control->buscarItem($tipo, $textoBusqueda);
            return;
        }

        if (isset($_POST['btnConfirmarMerma'])) {
            if (!$this->validarBoton((string)$_POST['btnConfirmarMerma'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }

            $id_prod = (int)($_POST['id_prod'] ?? ($_SESSION['merma_item']['id_prod'] ?? 0));
            if (!$this->validarItemEnSesion($id_prod)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe buscar y seleccionar un ítem antes de confirmar',
                    'indexRegistrarMerma.php'
                );
                return;
            }

            $cantidad = (float)($_POST['cantidad'] ?? 0.0);
            $motivo = trim((string)($_POST['motivo'] ?? ''));
            if (!$this->validarCantidadYMotivo($cantidad, $motivo)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar una cantidad mayor a cero y seleccionar un motivo',
                    'indexRegistrarMerma.php'
                );
                return;
            }

            $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);
            $control->confirmarMerma($id_prod, $id_usuario, $cantidad, $motivo);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexRegistrarMerma.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getMerma())->procesarPOST();
}
