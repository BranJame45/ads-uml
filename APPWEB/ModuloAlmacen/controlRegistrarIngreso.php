<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/ingreso_mercancia.php';
require_once __DIR__ . '/../Modelos/detalle_ingreso.php';
require_once __DIR__ . '/../Modelos/proveedor.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/formGestionarIngreso.php';
require_once __DIR__ . '/formDetalleIngreso.php';
require_once __DIR__ . '/formRegistrarIngreso.php';

class controlRegistrarIngreso
{
    public function mostrarHistorial(): void
    {
        $modelo = new ingreso_mercancia();
        $historialIngresos = $modelo->obtenerHistorialIngresos();

        $vista = new formGestionarIngreso();
        $vista->formGestionarIngresoShow($historialIngresos);
    }

    public function verDetalleIngreso(int $id_ingreso): void
    {
        $modelo = new detalle_ingreso();
        $detalleIngreso = $modelo->obtenerDetalleIngreso($id_ingreso);

        if (empty($detalleIngreso)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El ingreso seleccionado no existe',
                'indexRegistrarIngreso.php'
            );
            return;
        }

        $vista = new formDetalleIngreso();
        $vista->formDetalleIngresoShow($detalleIngreso);
    }

    public function mostrarFormularioIngreso(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['ingreso_prov'] = $_SESSION['ingreso_prov'] ?? [];
        $_SESSION['ingreso_detalle'] = $_SESSION['ingreso_detalle'] ?? [];

        $listadoItems = (new producto())->obtenerItemsActivos();

        $vista = new formRegistrarIngreso();
        $vista->formRegistrarIngresoShow([
            'listadoItems' => $listadoItems,
            'datosProveedor' => $_SESSION['ingreso_prov'],
            'listadoDetalle' => $_SESSION['ingreso_detalle'],
        ]);
    }

    public function buscarProveedor(string $textoBusqueda): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $listadoProveedores = $textoBusqueda !== ''
            ? (new proveedor())->obtenerProveedoresFiltrados($textoBusqueda)
            : [];

        if (empty($listadoProveedores)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'Proveedor no encontrado',
                'indexRegistrarIngreso.php'
            );
            return;
        }

        $_SESSION['ingreso_prov'] = $listadoProveedores[0];
        $listadoItems = (new producto())->obtenerItemsActivos();

        $vista = new formRegistrarIngreso();
        $vista->formRegistrarIngresoShow([
            'listadoItems' => $listadoItems,
            'datosProveedor' => $_SESSION['ingreso_prov'],
            'listadoDetalle' => $_SESSION['ingreso_detalle'] ?? [],
        ]);
    }

    public function agregarItemDetalle(int $id_prod, float $cantidad, float $costo_unitario): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $listadoItems = (new producto())->obtenerItemsActivos();
        $nombreItem = 'Ítem #' . $id_prod;
        foreach ($listadoItems as $it) {
            if ((int)$it['id_prod'] === $id_prod) {
                $nombreItem = (string)$it['nombre'];
                break;
            }
        }

        $detalle = $_SESSION['ingreso_detalle'] ?? [];
        $cantFinal = isset($detalle[$id_prod]) ? ((float)$detalle[$id_prod]['cantidad'] + $cantidad) : $cantidad;
        $detalle[$id_prod] = [
            'id_prod' => $id_prod,
            'nombre' => $nombreItem,
            'cantidad' => $cantFinal,
            'costo_unitario' => $costo_unitario,
            'subtotal' => round($cantFinal * $costo_unitario, 2),
        ];
        $_SESSION['ingreso_detalle'] = $detalle;

        $vista = new formRegistrarIngreso();
        $vista->formRegistrarIngresoShow([
            'listadoItems' => $listadoItems,
            'datosProveedor' => $_SESSION['ingreso_prov'] ?? [],
            'listadoDetalle' => $_SESSION['ingreso_detalle'],
        ]);
    }

    public function eliminarItemDetalle(int $id_prod): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['ingreso_detalle'][$id_prod]);

        $listadoItems = (new producto())->obtenerItemsActivos();

        $vista = new formRegistrarIngreso();
        $vista->formRegistrarIngresoShow([
            'listadoItems' => $listadoItems,
            'datosProveedor' => $_SESSION['ingreso_prov'] ?? [],
            'listadoDetalle' => $_SESSION['ingreso_detalle'] ?? [],
        ]);
    }

    public function confirmarIngreso(int $id_prov, int $id_usuario, string $num_comprobante_prov): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $detalle = $_SESSION['ingreso_detalle'] ?? [];
        $costo_total = 0.0;
        foreach ($detalle as $it) {
            $costo_total += (float)$it['subtotal'];
        }
        $costo_total = round($costo_total, 2);

        $modeloIngreso = new ingreso_mercancia();
        $modeloDetalle = new detalle_ingreso();
        $modeloProducto = new producto();

        $num_ingreso = $modeloIngreso->obtenerCorrelativoIngreso();
        $id_ingreso = $modeloIngreso->registrarIngreso(
            $id_prov,
            $id_usuario,
            $num_ingreso,
            $num_comprobante_prov,
            $costo_total
        );

        foreach ($detalle as $it) {
            $modeloDetalle->registrarDetalleIngreso(
                $id_ingreso,
                (int)$it['id_prod'],
                (float)$it['cantidad'],
                (float)$it['costo_unitario'],
                (float)$it['subtotal']
            );
            $modeloProducto->sumarStockFisico((int)$it['id_prod'], (float)$it['cantidad']);
        }

        unset($_SESSION['ingreso_prov'], $_SESSION['ingreso_detalle']);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Ingreso de mercancía registrado correctamente',
            'indexRegistrarIngreso.php'
        );
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['ingreso_prov'], $_SESSION['ingreso_detalle']);

        $this->mostrarHistorial();
    }
}
