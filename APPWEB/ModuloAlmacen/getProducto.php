<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarProducto.php';

class getProducto
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoBusqueda(string $textoBusqueda): bool
    {
        return trim($textoBusqueda) !== '';
    }

    public function validarCampos(
        string $nombre,
        int $id_categoria,
        int $id_unidad,
        float $precio_venta,
        float $stock_minimo
    ): int {
        if (
            trim($nombre) === '' ||
            $id_categoria <= 0 ||
            $id_unidad <= 0 ||
            $precio_venta <= 0 ||
            $stock_minimo < 0
        ) {
            return 0;
        }
        return 1;
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getProducto();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexGestionarProducto.php'
            );
        };

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarProducto();

        if (isset($_POST['btnBuscar'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$get->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un nombre o categoría para buscar',
                    'indexGestionarProducto.php'
                );
                return;
            }
            $control->buscarProductos($textoBusqueda);
            return;
        }

        if (isset($_POST['btnNuevoProducto'])) {
            if (!$get->validarBoton((string)$_POST['btnNuevoProducto'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $control->mostrarFormularioAgregar();
            return;
        }

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnGuardarNuevo'])) {
            if (!$get->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $descripcion = trim((string)($_POST['descripcion'] ?? ''));
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $precioCrudo = trim((string)($_POST['precio_venta'] ?? ''));
            $stockCrudo = trim((string)($_POST['stock_minimo'] ?? ''));
            $precio_venta = $precioCrudo !== '' ? (float)$precioCrudo : 0.0;
            $stock_minimo = $stockCrudo !== '' ? (float)$stockCrudo : -1.0;

            if ($get->validarCampos($nombre, $id_categoria, $id_unidad, $precio_venta, $stock_minimo) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre, categoría, unidad, precio de venta y stock mínimo son obligatorios',
                    'indexGestionarProducto.php'
                );
                return;
            }

            $control->agregarProducto($nombre, $descripcion, $id_categoria, $id_unidad, $precio_venta, $stock_minimo);
            return;
        }

        if (isset($_POST['btnEditarProducto'])) {
            if (!$get->validarBoton((string)$_POST['btnEditarProducto'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->mostrarFormularioEditar($id_prod);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$get->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $descripcion = trim((string)($_POST['descripcion'] ?? ''));
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $precioCrudo = trim((string)($_POST['precio_venta'] ?? ''));
            $stockCrudo = trim((string)($_POST['stock_minimo'] ?? ''));
            $precio_venta = $precioCrudo !== '' ? (float)$precioCrudo : 0.0;
            $stock_minimo = $stockCrudo !== '' ? (float)$stockCrudo : -1.0;

            if ($get->validarCampos($nombre, $id_categoria, $id_unidad, $precio_venta, $stock_minimo) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre, categoría, unidad, precio de venta y stock mínimo son obligatorios',
                    'indexGestionarProducto.php'
                );
                return;
            }

            $control->editarProducto($id_prod, $nombre, $descripcion, $id_categoria, $id_unidad, $precio_venta, $stock_minimo);
            return;
        }

        if (isset($_POST['btnDarBajaProducto'])) {
            if (!$get->validarBoton((string)$_POST['btnDarBajaProducto'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->confirmarBaja($id_prod);
            return;
        }

        if (isset($_POST['btnAceptar'])) {
            if (!$get->validarBoton((string)$_POST['btnAceptar'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->darBajaProducto($id_prod);
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
