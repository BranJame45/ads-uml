<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../shared/mensajeConfirmacion.php';
require_once __DIR__ . '/../shared/libreriaPDF.php';
require_once __DIR__ . '/../Modelos/cliente.php';
require_once __DIR__ . '/../Modelos/venta.php';
require_once __DIR__ . '/../Modelos/detalle_venta.php';
require_once __DIR__ . '/../Modelos/producto.php';
require_once __DIR__ . '/formSeleccionCliente.php';
require_once __DIR__ . '/formCobroReserva.php';
require_once __DIR__ . '/formCatalogoCarrito.php';
require_once __DIR__ . '/formCobroFinal.php';
require_once __DIR__ . '/formVistaComprobante.php';

class controlRegistrarVenta
{
    public function mostrarSeleccionCliente(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $datosCliente = $_SESSION['venta_cliente'] ?? [];

        $vista = new formSeleccionCliente();
        $vista->formSeleccionClienteShow($datosCliente);
    }

    public function buscarCliente(string $textoBusqueda): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $modeloCliente = new cliente();
        $datosCliente = $textoBusqueda !== '' ? $modeloCliente->buscarClientePorDocONombre($textoBusqueda) : null;

        if ($datosCliente === null) {
            unset($_SESSION['venta_cliente']);
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'Cliente no encontrado',
                'indexRegistrarVenta.php'
            );
            return;
        }

        $_SESSION['venta_cliente'] = $datosCliente;

        $vista = new formSeleccionCliente();
        $vista->formSeleccionClienteShow($datosCliente);
    }

    public function iniciarCobroReserva(int $id_cliente): void
    {
        $modeloVenta = new venta();
        $reservasPendientes = $modeloVenta->obtenerReservasPendientes($id_cliente);

        if (empty($reservasPendientes)) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Aviso',
                'El cliente no tiene reservas pendientes',
                'indexRegistrarVenta.php'
            );
            return;
        }

        $datosReserva = $reservasPendientes[0];
        $modeloDetalle = new detalle_venta();
        $detalleReserva = $modeloDetalle->obtenerDetalleReserva((int)$datosReserva['id_venta']);

        $vista = new formCobroReserva();
        $vista->formCobroReservaShow($datosReserva, $detalleReserva);
    }

    public function confirmarPagoReserva(int $id_venta, string $metodo_pago, float $montoIngresado): void
    {
        $modeloVenta = new venta();
        $modeloDetalle = new detalle_venta();
        $modeloProducto = new producto();

        $detalleReserva = $modeloDetalle->obtenerDetalleReserva($id_venta);
        $datosPrevios = $modeloVenta->obtenerDatosComprobante($id_venta) ?? [];
        $tipoComprobante = ($datosPrevios['tipo_documento'] ?? '') === 'RUC' ? 'Factura' : 'Boleta';
        $numComprobante = $modeloVenta->obtenerCorrelativoComprobante($tipoComprobante);
        $modeloVenta->registrarPago($id_venta, $metodo_pago, $montoIngresado);
        $modeloVenta->actualizarVentaCompletada($id_venta, $numComprobante, $tipoComprobante);

        foreach ($detalleReserva as $item) {
            $modeloProducto->liberarYDescontarStock((int)$item['id_prod'], (int)$item['cantidad']);
        }

        $datosComprobante = $modeloVenta->obtenerDatosComprobante($id_venta) ?? [];
        $datosComprobante['mensaje_exito'] = 'Venta completada. Comprobante generado';

        $vista = new formVistaComprobante();
        $vista->formVistaComprobanteShow($datosComprobante);
    }

    public function solicitarConfirmacionPublicoGeneral(): void
    {
        $confirm = new mensajeConfirmacion();
        $confirm->mensajeConfirmacionShow(
            'No se ha seleccionado cliente. Se emitirá una Boleta a Público General. ¿Está seguro?',
            0,
            'getVenta.php'
        );
    }

    public function iniciarNuevaVenta(int $id_cliente): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if ($id_cliente <= 0) {
            $_SESSION['venta_cliente'] = [
                'id_cliente' => 0,
                'tipo_documento' => 'DNI',
                'documento' => '00000000',
                'nombre' => 'Público General',
            ];
        }
        $_SESSION['venta_carrito'] = $_SESSION['venta_carrito'] ?? [];

        $modeloProducto = new producto();
        $listadoProductos = $modeloProducto->obtenerProductosDisponibles();

        $vista = new formCatalogoCarrito();
        $vista->formCatalogoCarritoShow(
            $listadoProductos,
            $_SESSION['venta_carrito'],
            (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta')
        );
    }

    public function buscarItem(string $textoBusqueda): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $modeloProducto = new producto();
        $listadoFiltrado = $textoBusqueda !== ''
            ? $modeloProducto->obtenerProductosCatalogoFiltrados($textoBusqueda)
            : $modeloProducto->obtenerProductosDisponibles();

        $vista = new formCatalogoCarrito();
        $vista->formCatalogoCarritoShow(
            $listadoFiltrado,
            $_SESSION['venta_carrito'] ?? [],
            (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta'),
            $textoBusqueda
        );
    }

    public function agregarAlCarrito(int $id_prod, int $cantidad): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $modeloProducto = new producto();
        $carrito = $_SESSION['venta_carrito'] ?? [];
        $cantidadNueva = isset($carrito[$id_prod]) ? ((int)$carrito[$id_prod]['cantidad'] + $cantidad) : $cantidad;

        if ($modeloProducto->verificarStockProducto($id_prod, $cantidadNueva) === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Stock inválido o insuficiente para la cantidad solicitada',
                'indexRegistrarVenta.php'
            );
            return;
        }

        $datosProd = $modeloProducto->obtenerDatosProducto($id_prod);
        if ($datosProd !== null) {
            $precio = (float)$datosProd['precio_venta'];
            $carrito[$id_prod] = [
                'id_prod' => $id_prod,
                'nombre' => (string)$datosProd['nombre'],
                'precio_unitario' => $precio,
                'cantidad' => $cantidadNueva,
                'subtotal' => round($precio * $cantidadNueva, 2),
            ];
            $_SESSION['venta_carrito'] = $carrito;
        }

        $listadoProductos = $modeloProducto->obtenerProductosDisponibles();
        $vista = new formCatalogoCarrito();
        $vista->formCatalogoCarritoShow(
            $listadoProductos,
            $_SESSION['venta_carrito'],
            (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta')
        );
    }

    public function modificarCantidadCarrito(int $id_prod, int $cantidad): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $modeloProducto = new producto();
        if ($modeloProducto->verificarStockProducto($id_prod, $cantidad) === 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Stock inválido o insuficiente para la cantidad solicitada',
                'indexRegistrarVenta.php'
            );
            return;
        }

        if (isset($_SESSION['venta_carrito'][$id_prod])) {
            $precio = (float)$_SESSION['venta_carrito'][$id_prod]['precio_unitario'];
            $_SESSION['venta_carrito'][$id_prod]['cantidad'] = $cantidad;
            $_SESSION['venta_carrito'][$id_prod]['subtotal'] = round($precio * $cantidad, 2);
        }

        $listadoProductos = $modeloProducto->obtenerProductosDisponibles();
        $vista = new formCatalogoCarrito();
        $vista->formCatalogoCarritoShow(
            $listadoProductos,
            $_SESSION['venta_carrito'] ?? [],
            (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta')
        );
    }

    public function eliminarItemCarrito(int $id_prod): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['venta_carrito'][$id_prod]);

        $modeloProducto = new producto();
        $listadoProductos = $modeloProducto->obtenerProductosDisponibles();
        $vista = new formCatalogoCarrito();
        $vista->formCatalogoCarritoShow(
            $listadoProductos,
            $_SESSION['venta_carrito'] ?? [],
            (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta')
        );
    }

    public function procesarVenta(string $tipoComprobante): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['venta_tipo_comprobante'] = $tipoComprobante;

        $totalGeneral = 0.0;
        foreach (($_SESSION['venta_carrito'] ?? []) as $it) {
            $totalGeneral += (float)$it['subtotal'];
        }

        $resumenVenta = [
            'totalGeneral' => round($totalGeneral, 2),
            'tipoComprobante' => $tipoComprobante,
            'clienteNombre' => (string)($_SESSION['venta_cliente']['nombre'] ?? 'Público General'),
        ];

        $vista = new formCobroFinal();
        $vista->formCobroFinalShow($resumenVenta);
    }

    public function confirmarTransaccion(string $metodo_pago, float $montoIngresado, float $totalGeneral): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $carrito = $_SESSION['venta_carrito'] ?? [];
        $id_cliente = (int)($_SESSION['venta_cliente']['id_cliente'] ?? 0);
        $id_usuario = (int)($_SESSION['usuario']['id_usu'] ?? 1);
        $tipo_comprobante = (string)($_SESSION['venta_tipo_comprobante'] ?? 'Boleta');

        $modeloVenta = new venta();
        $modeloDetalle = new detalle_venta();
        $modeloProducto = new producto();

        if ($montoIngresado < $totalGeneral) {
            $saldo = round($totalGeneral - $montoIngresado, 2);
            $numTicket = 'RES-' . date('His');
            $id_venta = $modeloVenta->registrarVenta(
                $id_cliente,
                $id_usuario,
                $numTicket,
                'Ticket Interno',
                $totalGeneral,
                $montoIngresado,
                $saldo,
                $metodo_pago,
                'Reservada'
            );

            foreach ($carrito as $it) {
                $modeloDetalle->registrarDetalleVenta(
                    $id_venta,
                    (int)$it['id_prod'],
                    (int)$it['cantidad'],
                    (float)$it['precio_unitario'],
                    (float)$it['subtotal']
                );
                $modeloProducto->separarStockProducto((int)$it['id_prod'], (int)$it['cantidad']);
            }

            unset($_SESSION['venta_carrito'], $_SESSION['venta_cliente'], $_SESSION['venta_tipo_comprobante']);

            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Éxito',
                'Reserva registrada con éxito',
                'indexRegistrarVenta.php'
            );
            return;
        }

        $num_comprobante = $modeloVenta->obtenerCorrelativoComprobante($tipo_comprobante);
        $id_venta = $modeloVenta->registrarVenta(
            $id_cliente,
            $id_usuario,
            $num_comprobante,
            $tipo_comprobante,
            $totalGeneral,
            $totalGeneral,
            0.0,
            $metodo_pago,
            'Completada'
        );

        foreach ($carrito as $it) {
            $modeloDetalle->registrarDetalleVenta(
                $id_venta,
                (int)$it['id_prod'],
                (int)$it['cantidad'],
                (float)$it['precio_unitario'],
                (float)$it['subtotal']
            );
            $modeloProducto->descontarStockFisico((int)$it['id_prod'], (int)$it['cantidad']);
        }

        unset($_SESSION['venta_carrito'], $_SESSION['venta_cliente'], $_SESSION['venta_tipo_comprobante']);

        $datosComprobante = $modeloVenta->obtenerDatosComprobante($id_venta) ?? [];
        $datosComprobante['mensaje_exito'] = 'Venta registrada. Comprobante generado';

        $vista = new formVistaComprobante();
        $vista->formVistaComprobanteShow($datosComprobante);
    }

    public function imprimirComprobante(int $id_venta): void
    {
        $modeloVenta = new venta();
        $datosComprobante = $modeloVenta->obtenerDatosComprobante($id_venta) ?? [];
        $datosComprobante['auto_print'] = true;

        $vista = new formVistaComprobante();
        $vista->formVistaComprobanteShow($datosComprobante);
    }

    public function descargarComprobantePDF(int $id_venta): void
    {
        $modeloVenta = new venta();
        $datosComprobante = $modeloVenta->obtenerDatosComprobante($id_venta) ?? [];
        $filas = [];
        foreach (($datosComprobante['items'] ?? []) as $it) {
            $filas[] = [
                (string)$it['nombre'],
                (int)$it['cantidad'],
                'S/ ' . number_format((float)$it['precio_unitario'], 2),
                'S/ ' . number_format((float)$it['subtotal'], 2),
            ];
        }
        $filas[] = ['TOTAL', '', '', 'S/ ' . number_format((float)($datosComprobante['total'] ?? 0.0), 2)];

        $titulo = (string)($datosComprobante['tipo_comprobante'] ?? 'Comprobante')
            . ' ' . (string)($datosComprobante['num_comprobante'] ?? '')
            . ' - Cliente: ' . (string)($datosComprobante['cliente_nombre'] ?? '');

        $pdf = libreriaPDF::instanciar();
        $html = $pdf->renderizarTablaHTML($filas, ['Producto', 'Cant.', 'P. Unit.', 'Subtotal'], $titulo);
        $pdf->generarYDescargarPDF($html);
    }

    public function cancelarOperacion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['venta_carrito'], $_SESSION['venta_cliente'], $_SESSION['venta_tipo_comprobante']);

        $vista = new formSeleccionCliente();
        $vista->formSeleccionClienteShow();
    }
}
