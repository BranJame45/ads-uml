<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarInsumo.php';

class getInsumo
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
        int $id_prov,
        float $costo_unitario,
        float $stock_minimo
    ): int {
        if (
            trim($nombre) === '' ||
            $id_categoria <= 0 ||
            $id_unidad <= 0 ||
            $id_prov <= 0 ||
            $costo_unitario <= 0 ||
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

        $control = new controlGestionarInsumo();

        if (isset($_POST['btnBuscar'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscador'] ?? ''));
            if (!$this->validarCampoBusqueda($textoBusqueda)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un nombre o categoría para buscar',
                    'indexGestionarInsumo.php'
                );
                return;
            }
            $control->buscarInsumos($textoBusqueda);
            return;
        }

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnNuevoInsumo'])) {
            if (!$this->validarBoton((string)$_POST['btnNuevoInsumo'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $control->mostrarFormularioAgregar();
            return;
        }

        if (isset($_POST['btnGuardarNuevo'])) {
            if (!$this->validarBoton((string)$_POST['btnGuardarNuevo'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $descripcion = trim((string)($_POST['descripcion'] ?? ''));
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $id_prov = (int)($_POST['id_prov'] ?? 0);
            $costoRaw = trim((string)($_POST['costo_unitario'] ?? ''));
            $stockRaw = trim((string)($_POST['stock_minimo'] ?? ''));
            $costo_unitario = $costoRaw !== '' ? (float)$costoRaw : 0.0;
            $stock_minimo = $stockRaw !== '' ? (float)$stockRaw : -1.0;

            if ($this->validarCampos($nombre, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre, categoría, unidad, proveedor, stock mínimo y precio de costo son obligatorios',
                    'indexGestionarInsumo.php'
                );
                return;
            }

            $control->agregarInsumo($nombre, $descripcion, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo);
            return;
        }

        if (isset($_POST['btnEditarInsumo'])) {
            if (!$this->validarBoton((string)$_POST['btnEditarInsumo'])) {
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
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $id_categoria = (int)($_POST['id_categoria'] ?? 0);
            $id_unidad = (int)($_POST['id_unidad'] ?? 0);
            $id_prov = (int)($_POST['id_prov'] ?? 0);
            $costoRaw = trim((string)($_POST['costo_unitario'] ?? ''));
            $stockRaw = trim((string)($_POST['stock_minimo'] ?? ''));
            $costo_unitario = $costoRaw !== '' ? (float)$costoRaw : 0.0;
            $stock_minimo = $stockRaw !== '' ? (float)$stockRaw : -1.0;

            if ($this->validarCampos($nombre, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El nombre, categoría, unidad, proveedor, stock mínimo y precio de costo son obligatorios',
                    'indexGestionarInsumo.php'
                );
                return;
            }

            $control->editarInsumo($id_prod, $nombre, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo);
            return;
        }

        if (isset($_POST['btnDarBajaInsumo'])) {
            if (!$this->validarBoton((string)$_POST['btnDarBajaInsumo'])) {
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
            $control->darBajaInsumo($id_prod);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexGestionarInsumo.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getInsumo())->procesarPOST();
}
