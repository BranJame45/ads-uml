<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlGestionarMovimientos.php';

class getMovimiento
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarMotivoAnulacion(string $motivo_anulacion): bool
    {
        return trim($motivo_anulacion) !== '';
    }
}

// Recepción directa de la petición HTTP POST
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (static function (): void {
        $get = new getMovimiento();
        $mostrarAccesoNoPermitido = static function (): void {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Acceso no permitido',
                'indexGestionarMovimientos.php'
            );
        };

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlGestionarMovimientos();

        if (isset($_POST['btnCancelar']) || isset($_POST['btnCerrar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnFiltrar'])) {
            $tipo = trim((string)($_POST['cboTipoMovimiento'] ?? 'Todos'));
            $item = trim((string)($_POST['txtItem'] ?? ''));
            $fechaInicio = trim((string)($_POST['txtFechaInicio'] ?? ''));
            $fechaFin = trim((string)($_POST['txtFechaFin'] ?? ''));
            $control->filtrarMovimientos($tipo, $item, $fechaInicio, $fechaFin);
            return;
        }

        if (isset($_POST['btnVerDetalle'])) {
            if (!$get->validarBoton((string)$_POST['btnVerDetalle'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_movimiento = (int)($_POST['id_movimiento'] ?? 0);
            $control->verDetalleMovimiento($id_movimiento);
            return;
        }

        if (isset($_POST['btnAnularMovimiento'])) {
            if (!$get->validarBoton((string)$_POST['btnAnularMovimiento'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_movimiento = (int)($_POST['id_movimiento'] ?? 0);
            $control->mostrarFormularioAnulacion($id_movimiento);
            return;
        }

        if (isset($_POST['btnConfirmarAnulacion'])) {
            if (!$get->validarBoton((string)$_POST['btnConfirmarAnulacion'])) {
                $mostrarAccesoNoPermitido();
                return;
            }
            $id_movimiento = (int)($_POST['id_movimiento'] ?? 0);
            $motivo_anulacion = trim((string)($_POST['motivo_anulacion'] ?? ''));

            if (!$get->validarMotivoAnulacion($motivo_anulacion)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe ingresar el motivo de la anulación',
                    'indexGestionarMovimientos.php'
                );
                return;
            }

            $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);
            $control->anularMovimiento($id_movimiento, $id_usuario, $motivo_anulacion);
            return;
        }

        $mostrarAccesoNoPermitido();
    
    })();
}
