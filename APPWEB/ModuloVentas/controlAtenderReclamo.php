<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/venta.php';
require_once __DIR__ . '/../Modelos/detalle_venta.php';
require_once __DIR__ . '/../Modelos/reclamo.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/formAtenderReclamo.php';
require_once __DIR__ . '/formRegistrarReclamo.php';

class controlAtenderReclamo
{
    public function mostrarVentanaReclamo(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['reclamo_venta'], $_SESSION['reclamo_detalle']);

        $vista = new formAtenderReclamo();
        $vista->formAtenderReclamoShow();
    }

    public function buscarVenta(string $num_comprobante): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloVenta = new venta();
        $datosVenta = $modeloVenta->obtenerVentaPorComprobante($num_comprobante);

        if ($datosVenta === null) {
            unset($_SESSION['reclamo_venta'], $_SESSION['reclamo_detalle']);
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'No se encontró una venta completada con ese comprobante',
                'indexAtenderReclamo.php'
            );
            return;
        }

        $modeloDetalle = new detalle_venta();
        $detalleVenta = $modeloDetalle->obtenerDetalleVenta((int)$datosVenta['id_venta']);

        $_SESSION['reclamo_venta'] = $datosVenta;
        $_SESSION['reclamo_detalle'] = $detalleVenta;

        $vista = new formAtenderReclamo();
        $vista->formAtenderReclamoShow($datosVenta, $detalleVenta, $num_comprobante);
    }

    public function mostrarFormularioReclamo(int $id_venta): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $datosVenta = $_SESSION['reclamo_venta'] ?? ['id_venta' => $id_venta];
        $detalleVenta = $_SESSION['reclamo_detalle'] ?? (new detalle_venta())->obtenerDetalleVenta($id_venta);

        $vista = new formRegistrarReclamo();
        $vista->formRegistrarReclamoShow($datosVenta, $detalleVenta);
    }

    public function registrarReclamo(
        int $id_venta,
        int $id_prod,
        int $id_usuario,
        int $cantidad,
        float $precio_unitario,
        string $motivo,
        string $tipo_resolucion
    ): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $monto_devuelto = $this->calcularMontoDevuelto($tipo_resolucion, $cantidad, $precio_unitario);

        $modeloReclamo = new reclamo();
        $modeloReclamo->registrarReclamo(
            $id_venta,
            $id_prod,
            $id_usuario,
            $motivo,
            $cantidad,
            $tipo_resolucion,
            $monto_devuelto
        );

        $modeloProducto = new producto();
        $modeloProducto->sumarStockFisico($id_prod, $cantidad);

        if ($tipo_resolucion === 'Cambio de producto') {
            $modeloProducto->descontarStockFisico($id_prod, $cantidad);
        }

        unset($_SESSION['reclamo_venta'], $_SESSION['reclamo_detalle']);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Reclamo y devolución registrados correctamente',
            'indexAtenderReclamo.php'
        );
    }

    public function calcularMontoDevuelto(string $tipo_resolucion, int $cantidad, float $precio_unitario): float
    {
        if ($tipo_resolucion === 'Devolución de dinero') {
            return round($cantidad * $precio_unitario, 2);
        }
        return 0.0;
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $datosVenta = $_SESSION['reclamo_venta'] ?? [];
        $detalleVenta = $_SESSION['reclamo_detalle'] ?? [];

        $vista = new formAtenderReclamo();
        $vista->formAtenderReclamoShow($datosVenta, $detalleVenta);
    }
}
