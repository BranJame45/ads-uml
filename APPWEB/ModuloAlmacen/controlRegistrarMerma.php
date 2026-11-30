<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/../Modelos/merma.php';
require_once __DIR__ . '/../ModuloSeguridad/formPanelPrincipal.php';
require_once __DIR__ . '/formRegistrarMerma.php';

class controlRegistrarMerma
{
    public function mostrarFormularioMerma(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['merma_item']);

        $vista = new formRegistrarMerma();
        $vista->formRegistrarMermaShow();
    }

    public function buscarItem(string $tipo, string $textoBusqueda): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloProducto = new producto();
        $datosItem = $modeloProducto->buscarItemPorTipo($tipo, $textoBusqueda);

        if ($datosItem === null) {
            unset($_SESSION['merma_item']);
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'Ítem no encontrado',
                'indexRegistrarMerma.php'
            );
            return;
        }

        $_SESSION['merma_item'] = $datosItem;

        $vista = new formRegistrarMerma();
        $vista->formRegistrarMermaShow($datosItem, $tipo);
    }

    public function confirmarMerma(int $id_prod, int $id_usuario, float $cantidad, string $motivo): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloProducto = new producto();
        $stockYCosto = $modeloProducto->obtenerStockYCosto($id_prod);

        if ($stockYCosto === null || !$this->validarStockDisponible($cantidad, (float)$stockYCosto['stock_fisico'])) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'La cantidad de merma no puede superar el stock existente',
                'indexRegistrarMerma.php'
            );
            return;
        }

        $costo_estimado = $this->calcularCostoEstimado($cantidad, (float)$stockYCosto['costo_unitario']);

        $modeloMerma = new merma();
        $modeloMerma->registrarMerma($id_prod, $id_usuario, $cantidad, $motivo, $costo_estimado);
        $modeloProducto->descontarStockFisico($id_prod, $cantidad);

        unset($_SESSION['merma_item']);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Merma registrada y stock actualizado correctamente',
            'indexRegistrarMerma.php'
        );
    }

    public function validarStockDisponible(float $cantidad, float $stock_fisico): bool
    {
        return $cantidad > 0 && $cantidad <= $stock_fisico;
    }

    public function calcularCostoEstimado(float $cantidad, float $costo_unitario): float
    {
        return round($cantidad * $costo_unitario, 2);
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['merma_item']);

        $datosUsuario = $_SESSION['usuario'] ?? [];
        $listadoRoles = $_SESSION['roles'] ?? [];

        $panel = new formPanelPrincipal();
        $panel->formPanelPrincipalShow($datosUsuario, $listadoRoles);
    }
}
