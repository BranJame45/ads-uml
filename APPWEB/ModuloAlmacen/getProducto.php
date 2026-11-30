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
        int $stock_minimo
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

    public function procesarPOST(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarProducto();

        if (isset($_POST['btnBuscar'])) {
            if (!$this->validarBoton((string)$_POST['btnBuscar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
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
            if (!$this->validarBoton((string)$_POST['btnNuevoProducto'])) {
                $this->mostrarAccesoNoPermitido();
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
            if (!$this->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $nombre = htmlspecialchars(trim((string)($_POST['nombre'] ?? '')), ENT_QUOTES, 'UTF-8');
            $descripcion = htmlspecialchars(trim((string)($_POST['descripcion'] ?? '')), ENT_QUOTES, 'UTF-8');
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $precioCrudo = trim((string)($_POST['precio_venta'] ?? ''));
            $stockCrudo = trim((string)($_POST['stock_minimo'] ?? ''));
            $precio_venta = $precioCrudo !== '' ? (float)$precioCrudo : 0.0;
            $stock_minimo = $stockCrudo !== '' ? (int)$stockCrudo : -1;

            if ($this->validarCampos($nombre, $id_categoria, $id_unidad, $precio_venta, $stock_minimo) === 0) {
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
            if (!$this->validarBoton((string)$_POST['btnEditarProducto'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->mostrarFormularioEditar($id_prod);
            return;
        }

        if (isset($_POST['btnGuardarCambios'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarCambios'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $nombre = htmlspecialchars(trim((string)($_POST['nombre'] ?? '')), ENT_QUOTES, 'UTF-8');
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $precioCrudo = trim((string)($_POST['precio_venta'] ?? ''));
            $stockCrudo = trim((string)($_POST['stock_minimo'] ?? ''));
            $precio_venta = $precioCrudo !== '' ? (float)$precioCrudo : 0.0;
            $stock_minimo = $stockCrudo !== '' ? (int)$stockCrudo : -1;

            if ($this->validarCampos($nombre, $id_categoria, $id_unidad, $precio_venta, $stock_minimo) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre, categoría, unidad, precio de venta y stock mínimo son obligatorios',
                    'indexGestionarProducto.php'
                );
                return;
            }

            $control->editarProducto($id_prod, $nombre, $id_categoria, $id_unidad, $precio_venta, $stock_minimo);
            return;
        }

        if (isset($_POST['btnDarBajaProducto'])) {
            if (!$this->validarBoton((string)$_POST['btnDarBajaProducto'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->confirmarBaja($id_prod);
            return;
        }

        if (isset($_POST['btnAceptar'])) {
            if (!$this->validarBoton((string)$_POST['btnAceptar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->darBajaProducto($id_prod);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexGestionarProducto.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getProducto())->procesarPOST();
}
