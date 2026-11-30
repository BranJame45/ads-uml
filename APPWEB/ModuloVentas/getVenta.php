<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/controlRegistrarVenta.php';

class getVenta
{
    public function validarBoton(string $btn): bool
    {
        return trim($btn) !== '';
    }

    public function validarSeleccionCliente(int $id_cliente): bool
    {
        return $id_cliente > 0;
    }

    public function validarMontoReserva(float $montoIngresado, float $saldoPendiente): bool
    {
        return $montoIngresado >= $saldoPendiente && $saldoPendiente > 0;
    }

    public function validarCantidad(int $cantidad): int
    {
        return $cantidad > 0 ? 1 : 0;
    }

    public function validarCarritoNoVacio(): bool
    {
        return !empty($_SESSION['venta_carrito']);
    }

    public function validarComprobanteCliente(string $tipoComprobante, int $id_cliente, string $tipo_documento): bool
    {
        if ($tipoComprobante === 'Factura') {
            return $id_cliente > 0 && $tipo_documento === 'RUC';
        }
        if ($tipoComprobante === 'Boleta') {
            return $id_cliente === 0 || $tipo_documento === 'DNI';
        }
        return false;
    }

    public function procesarPOST(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->mostrarAccesoNoPermitido();
            return;
        }

        $control = new controlRegistrarVenta();

        if (isset($_POST['btnCancelar']) || isset($_POST['btnFinalizar'])) {
            $control->cancelarOperacion();
            return;
        }

        if (isset($_POST['btnBuscarCliente'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscarCliente'] ?? ''));
            $control->buscarCliente($textoBusqueda);
            return;
        }

        if (isset($_POST['btnCompletarReserva'])) {
            if (!$this->validarBoton((string)$_POST['btnCompletarReserva'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? ($_SESSION['venta_cliente']['id_cliente'] ?? 0));
            if (!$this->validarSeleccionCliente($id_cliente)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe seleccionar un cliente para completar una reserva',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $control->iniciarCobroReserva($id_cliente);
            return;
        }

        if (isset($_POST['btnConfirmarPago'])) {
            if (!$this->validarBoton((string)$_POST['btnConfirmarPago'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_venta = (int)($_POST['id_venta'] ?? 0);
            $metodo_pago = trim((string)($_POST['metodo_pago'] ?? 'Efectivo'));
            $montoIngresado = (float)($_POST['montoIngresado'] ?? 0.0);
            $saldoPendiente = (float)($_POST['saldoPendiente'] ?? 0.0);

            if (!$this->validarMontoReserva($montoIngresado, $saldoPendiente)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'El monto debe cubrir el saldo completo de la reserva',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $control->confirmarPagoReserva($id_venta, $metodo_pago, $montoIngresado);
            return;
        }

        if (isset($_POST['btnIniciarNuevaVenta'])) {
            if (!$this->validarBoton((string)$_POST['btnIniciarNuevaVenta'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_cliente = (int)($_POST['id_cliente'] ?? ($_SESSION['venta_cliente']['id_cliente'] ?? 0));
            if (!$this->validarSeleccionCliente($id_cliente)) {
                $control->solicitarConfirmacionPublicoGeneral();
                return;
            }
            $control->iniciarNuevaVenta($id_cliente);
            return;
        }

        if (isset($_POST['btnAceptar'])) {
            if (!$this->validarBoton((string)$_POST['btnAceptar'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $control->iniciarNuevaVenta(0);
            return;
        }

        if (isset($_POST['btnBuscarItem'])) {
            $textoBusqueda = trim((string)($_POST['txtBuscarItem'] ?? ''));
            $control->buscarItem($textoBusqueda);
            return;
        }

        if (isset($_POST['btnAgregarCarrito'])) {
            if (!$this->validarBoton((string)$_POST['btnAgregarCarrito'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $cantidad = (int)($_POST['cantidad'] ?? 0);
            if ($this->validarCantidad($cantidad) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La cantidad ingresada debe ser mayor a cero',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $control->agregarAlCarrito($id_prod, $cantidad);
            return;
        }

        if (isset($_POST['btnModificarCantidad'])) {
            if (!$this->validarBoton((string)$_POST['btnModificarCantidad'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $cantidad = (int)($_POST['cantidad'] ?? 0);
            if ($this->validarCantidad($cantidad) === 0) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'La cantidad ingresada debe ser mayor a cero',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $control->modificarCantidadCarrito($id_prod, $cantidad);
            return;
        }

        if (isset($_POST['btnEliminarItem'])) {
            if (!$this->validarBoton((string)$_POST['btnEliminarItem'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $id_prod = (int)($_POST['id_prod'] ?? 0);
            $control->eliminarItemCarrito($id_prod);
            return;
        }

        if (isset($_POST['btnProcesarVenta'])) {
            if (!$this->validarBoton((string)$_POST['btnProcesarVenta'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            if (!$this->validarCarritoNoVacio()) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Debe agregar productos al carrito',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $tipoComprobante = trim((string)($_POST['tipoComprobante'] ?? 'Boleta'));
            $id_cliente = (int)($_SESSION['venta_cliente']['id_cliente'] ?? 0);
            $tipo_documento = (string)($_SESSION['venta_cliente']['tipo_documento'] ?? '');

            if (!$this->validarComprobanteCliente($tipoComprobante, $id_cliente, $tipo_documento)) {
                (new ViewMensajeSistema())->viewMensajeSistemaShow(
                    'Error',
                    'Para Factura requiere cliente con RUC y para Boleta cliente con DNI o Público General',
                    'indexRegistrarVenta.php'
                );
                return;
            }
            $control->procesarVenta($tipoComprobante);
            return;
        }

        if (isset($_POST['btnConfirmarTransaccion'])) {
            if (!$this->validarBoton((string)$_POST['btnConfirmarTransaccion'])) {
                $this->mostrarAccesoNoPermitido();
                return;
            }
            $metodo_pago = trim((string)($_POST['metodo_pago'] ?? 'Efectivo'));
            $montoIngresado = (float)($_POST['montoIngresado'] ?? 0.0);
            $totalGeneral = (float)($_POST['totalGeneral'] ?? 0.0);
            $control->confirmarTransaccion($metodo_pago, $montoIngresado, $totalGeneral);
            return;
        }

        if (isset($_POST['btnImprimir'])) {
            $id_venta = (int)($_POST['id_venta'] ?? 0);
            $control->imprimirComprobante($id_venta);
            return;
        }

        if (isset($_POST['btnDescargarPDF'])) {
            $id_venta = (int)($_POST['id_venta'] ?? 0);
            $control->descargarComprobantePDF($id_venta);
            return;
        }

        $this->mostrarAccesoNoPermitido();
    }

    private function mostrarAccesoNoPermitido(): void
    {
        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Error',
            'Acceso no permitido',
            'indexRegistrarVenta.php'
        );
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    (new getVenta())->procesarPOST();
}
