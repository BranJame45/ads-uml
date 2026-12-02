<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlRegistrarIngreso.php';

class getIngreso
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarCantidadYCosto(float $cantidad, float $costo_unitario): bool
    {
        return $cantidad > 0 && $costo_unitario > 0;
    }

    public function validarDatosIngreso(int $id_prov, string $num_comprobante_prov, array $detalle): bool
    {
        return $id_prov > 0 && trim($num_comprobante_prov) !== '' && !empty($detalle);
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getIngreso();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexRegistrarIngreso.php'
            );
        };

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlRegistrarIngreso();

        if (isset($_POST['btnCancelar']) || isset($_POST['btnCerrar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnVerDetalle'])) {
            if (!$get->validarBoton((string)$_POST['btnVerDetalle'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_ingreso = (int)($_POST['id_ingreso'] ?? 0);
            $control->verDetalleIngreso($id_ingreso);
            return;
        }

        if (isset($_POST['btnNuevoIngreso'])) {
            if (!$get->validarBoton((string)$_POST['btnNuevoIngreso'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $control->mostrarFormularioIngreso();
            return;
        }

        if (isset($_POST['btnBuscarProveedor'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscarProveedor'] ?? ''));
            $control->buscarProveedor($textoBusqueda);
            return;
        }

        if (isset($_POST['btnAgregarItem'])) {
            if (!$get->validarBoton((string)$_POST['btnAgregarItem'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $cantidad = (float)($_POST['cantidad'] ?? 0.0);
            $costo_unitario = (float)($_POST['costo_unitario'] ?? 0.0);

            if ($id_prod <= 0 || !$get->validarCantidadYCosto($cantidad, $costo_unitario)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La cantidad y el costo unitario deben ser mayores a cero',
                    'indexRegistrarIngreso.php'
                );
                return;
            }
            $control->agregarItemDetalle($id_prod, $cantidad, $costo_unitario);
            return;
        }

        if (isset($_POST['btnEliminarItem'])) {
            if (!$get->validarBoton((string)$_POST['btnEliminarItem'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->eliminarItemDetalle($id_prod);
            return;
        }

        if (isset($_POST['btnConfirmarIngreso'])) {
            if (!$get->validarBoton((string)$_POST['btnConfirmarIngreso'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_prov = (int)($_POST['id_prov'] ?? ($_SESSION['ingreso_prov']['id_prov'] ?? 0));
            $num_comprobante_prov = trim((string)($_POST['num_comprobante_prov'] ?? ''));
            $detalle = $_SESSION['ingreso_detalle'] ?? [];

            if (!$get->validarDatosIngreso($id_prov, $num_comprobante_prov, $detalle)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe seleccionar un proveedor, ingresar comprobante y agregar al menos un ítem',
                    'indexRegistrarIngreso.php'
                );
                return;
            }

            $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);
            $control->confirmarIngreso($id_prov, $id_usuario, $num_comprobante_prov);
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
