<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlAtenderReclamo.php';

class getReclamo
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCampoBusqueda(string $num_comprobante): bool
    {
        return trim($num_comprobante) !== '';
    }

    public function validarVentaSeleccionada(int $id_venta): bool
    {
        return $id_venta > 0;
    }

    public function validarCamposReclamo(
        int $id_prod,
        int $cantidad,
        string $motivo,
        string $tipo_resolucion
    ): int {
        if ($id_prod <= 0 || $cantidad <= 0 || trim($motivo) === '' || trim($tipo_resolucion) === '') {
            return 0;
        }
        return 1;
    }

    public function validarCantidadReclamo(int $cantidad, int $cantidadVendida): bool
    {
        return $cantidad > 0 && $cantidad <= $cantidadVendida;
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getReclamo();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexAtenderReclamo.php'
            );
        };

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlAtenderReclamo();

        if (isset($_POST['btnCancelar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnBuscarVenta'])) {
            $num_comprobante = trim((string)($_POST['txtComprobante'] ?? ''));
            if (!$get->validarCampoBusqueda($num_comprobante)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar un número de comprobante para buscar',
                    'indexAtenderReclamo.php'
                );
                return;
            }
            $control->buscarVenta($num_comprobante);
            return;
        }

        if (isset($_POST['btnRegistrarReclamo'])) {
            if (!$get->validarBoton((string)$_POST['btnRegistrarReclamo'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_venta = (int)($_POST['id_venta'] ?? ($_SESSION['reclamo_venta']['id_venta'] ?? 0));
            if (!$get->validarVentaSeleccionada($id_venta)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe buscar y seleccionar una venta primero',
                    'indexAtenderReclamo.php'
                );
                return;
            }
            $control->mostrarFormularioReclamo($id_venta);
            return;
        }

        if (isset($_POST['btnConfirmarReclamo'])) {
            if (!$get->validarBoton((string)$_POST['btnConfirmarReclamo'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_venta = (int)($_POST['id_venta'] ?? ($_SESSION['reclamo_venta']['id_venta'] ?? 0));
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $cantidad = (int)($_POST['cantidad'] ?? 0);
            $motivo = trim((string)($_POST['motivo'] ?? ''));
            $tipo_resolucion = trim((string)($_POST['tipo_resolucion'] ?? ''));

            if ($get->validarCamposReclamo($id_prod, $cantidad, $motivo, $tipo_resolucion) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe seleccionar producto, ingresar cantidad, motivo y tipo de resolución',
                    'indexAtenderReclamo.php'
                );
                return;
            }

            $cantidadVendida = 0;
            $precio_unitario = 0.0;
            foreach (($_SESSION['reclamo_detalle'] ?? []) as $it) {
                if ((int)$it['id_prod'] === $id_prod) {
                    $cantidadVendida = (int)$it['cantidad'];
                    $precio_unitario = (float)$it['precio_unitario'];
                    break;
                }
            }

            if (!$get->validarCantidadReclamo($cantidad, $cantidadVendida)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La cantidad debe ser mayor a cero y no superar lo vendido',
                    'indexAtenderReclamo.php'
                );
                return;
            }

            $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);
            $control->registrarReclamo(
                $id_venta,
                $id_prod,
                $id_usuario,
                $cantidad,
                $precio_unitario,
                $motivo,
                $tipo_resolucion
            );
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
