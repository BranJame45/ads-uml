<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/../Modelos/receta.php';
require_once __DIR__ . '/../Modelos/produccion.php';
require_once __DIR__ . '/../Modelos/produccion_detalle.php';
require_once __DIR__ . '/../ModuloSeguridad/formPanelPrincipal.php';
require_once __DIR__ . '/formRegistrarProduccion.php';

class controlRegistrarProduccion
{
    public function mostrarFormularioProduccion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['prod_producto'], $_SESSION['prod_receta'], $_SESSION['prod_cantidad']);

        $vista = new formRegistrarProduccion();
        $vista->formRegistrarProduccionShow();
    }

    public function buscarProductoTerminado(string $textoBusqueda): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloProducto = new producto();
        $datosProducto = $modeloProducto->buscarProductoTerminado($textoBusqueda);

        if ($datosProducto === null) {
            unset($_SESSION['prod_producto'], $_SESSION['prod_receta'], $_SESSION['prod_cantidad']);
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'Producto no encontrado',
                'indexRegistrarProduccion.php'
            );
            return;
        }

        $_SESSION['prod_producto'] = $datosProducto;
        unset($_SESSION['prod_receta'], $_SESSION['prod_cantidad']);

        $vista = new formRegistrarProduccion();
        $vista->formRegistrarProduccionShow(['datosProducto' => $datosProducto]);
    }

    public function calcularInsumos(int $id_producto, int $cantidad_producir): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloReceta = new receta();
        $listaReceta = $modeloReceta->obtenerRecetaProducto($id_producto);

        if (empty($listaReceta)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El producto seleccionado no tiene una receta asignada',
                'indexRegistrarProduccion.php'
            );
            return;
        }

        $recetaCalculada = $this->calcularInsumosRequeridos($listaReceta, $cantidad_producir);
        $_SESSION['prod_receta'] = $recetaCalculada;
        $_SESSION['prod_cantidad'] = $cantidad_producir;

        $vista = new formRegistrarProduccion();
        $vista->formRegistrarProduccionShow([
            'datosProducto' => $_SESSION['prod_producto'] ?? [],
            'recetaCalculada' => $recetaCalculada,
            'cantidad_producir' => $cantidad_producir,
        ]);
    }

    public function calcularInsumosRequeridos(array $listaReceta, int $cantidad_producir): array
    {
        $calculada = [];
        foreach ($listaReceta as $r) {
            $calculada[] = [
                'id_insumo' => (int)$r['id_insumo'],
                'nombre' => (string)$r['nombre'],
                'stock_fisico' => (float)$r['stock_fisico'],
                'cantidad_unitaria' => (float)$r['cantidad_unitaria'],
                'cantidad_requerida' => round((float)$r['cantidad_unitaria'] * $cantidad_producir, 2),
            ];
        }
        return $calculada;
    }

    public function confirmarProduccion(int $id_producto, int $cantidad_producida, int $id_usuario): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $recetaCalculada = $_SESSION['prod_receta'] ?? [];

        $modeloProducto = new producto();
        if (!$modeloProducto->verificarStockInsumos($recetaCalculada)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Stock insuficiente en uno o más insumos químicos para la producción solicitada',
                'indexRegistrarProduccion.php'
            );
            return;
        }

        $modeloProduccion = new produccion();
        $modeloDetalle = new produccion_detalle();

        $id_produccion = $modeloProduccion->registrarProduccion($id_producto, $cantidad_producida, $id_usuario);

        foreach ($recetaCalculada as $item) {
            $idInsumo = (int)$item['id_insumo'];
            $cantConsumida = (float)$item['cantidad_requerida'];
            $modeloDetalle->registrarProduccionDetalle($id_produccion, $idInsumo, $cantConsumida);
            $modeloProducto->descontarStockFisico($idInsumo, $cantConsumida);
        }

        $modeloProducto->sumarStockFisico($id_producto, $cantidad_producida);

        unset($_SESSION['prod_producto'], $_SESSION['prod_receta'], $_SESSION['prod_cantidad']);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Producción registrada exitosamente. Inventario actualizado',
            'indexRegistrarProduccion.php'
        );
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['prod_producto'], $_SESSION['prod_receta'], $_SESSION['prod_cantidad']);

        $datosUsuario = $_SESSION['usuario'] ?? [];
        $listadoRoles = $_SESSION['roles'] ?? [];

        $panel = new formPanelPrincipal();
        $panel->formPanelPrincipalShow($datosUsuario, $listadoRoles);
    }
}
