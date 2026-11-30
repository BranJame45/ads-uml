<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/movimiento_inventario.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/formGestionarMovimientos.php';
require_once __DIR__ . '/formDetalleMovimiento.php';
require_once __DIR__ . '/formAnularMovimiento.php';

class controlGestionarMovimientos
{
    public function mostrarListado(): void
    {
        $modelo = new movimiento_inventario();
        $listadoMovimientos = $modelo->obtenerMovimientos();

        $vista = new formGestionarMovimientos();
        $vista->formGestionarMovimientosShow($listadoMovimientos);
    }

    public function filtrarMovimientos(
        string $tipo,
        string $item,
        string $fechaInicio,
        string $fechaFin
    ): void {
        $modelo = new movimiento_inventario();
        $listadoFiltrado = $modelo->obtenerMovimientosFiltrados($tipo, $item, $fechaInicio, $fechaFin);

        $vista = new formGestionarMovimientos();
        $vista->formGestionarMovimientosShow($listadoFiltrado, [
            'tipo' => $tipo,
            'item' => $item,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
        ]);
    }

    public function verDetalleMovimiento(int $id_movimiento): void
    {
        $modelo = new movimiento_inventario();
        $datosMovimiento = $modelo->obtenerDetalleMovimiento($id_movimiento);

        if ($datosMovimiento === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El movimiento solicitado no existe',
                'indexGestionarMovimientos.php'
            );
            return;
        }

        $kardexItem = $modelo->obtenerKardexItem((int)$datosMovimiento['id_prod']);

        $vista = new formDetalleMovimiento();
        $vista->formDetalleMovimientoShow($datosMovimiento, $kardexItem);
    }

    public function mostrarFormularioAnulacion(int $id_movimiento): void
    {
        $modelo = new movimiento_inventario();
        $datosAnulacion = $modelo->obtenerDatosAnulacion($id_movimiento);

        if ($datosAnulacion === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El movimiento no existe o ya se encuentra anulado',
                'indexGestionarMovimientos.php'
            );
            return;
        }

        $vista = new formAnularMovimiento();
        $vista->formAnularMovimientoShow($datosAnulacion);
    }

    public function anularMovimiento(int $id_movimiento, int $id_usuario, string $motivo_anulacion): void
    {
        $modelo = new movimiento_inventario();
        $datosAnulacion = $modelo->obtenerDatosAnulacion($id_movimiento);

        if ($datosAnulacion === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El movimiento no existe o ya se encuentra anulado',
                'indexGestionarMovimientos.php'
            );
            return;
        }

        $id_prod = (int)$datosAnulacion['id_prod'];
        $cantidad = (float)$datosAnulacion['cantidad'];
        $tipo = mb_strtolower((string)$datosAnulacion['tipo_movimiento'], 'UTF-8');
        $esEntrada = in_array($tipo, ['ingreso', 'producción', 'produccion', 'entrada'], true);

        $modeloProducto = new producto();
        if ($esEntrada) {
            $modeloProducto->descontarStockFisico($id_prod, $cantidad);
        } else {
            $modeloProducto->sumarStockFisico($id_prod, $cantidad);
        }

        $modelo->anularMovimiento($id_movimiento, $id_usuario, $motivo_anulacion);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Movimiento anulado y stock revertido correctamente',
            'indexGestionarMovimientos.php'
        );
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }
}
