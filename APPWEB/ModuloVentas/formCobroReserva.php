<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formCobroReserva extends pantalla
{
    private array $datosReserva = [];
    private array $detalleReserva = [];
    private string $btnConfirmarPago = 'Confirmar Pago';
    private string $btnCancelar = 'Cancelar';

    public function formCobroReservaShow(array $datosReserva, array $detalleReserva): void
    {
        $this->datosReserva = $datosReserva;
        $this->detalleReserva = $detalleReserva;
        $idVenta = (int)($this->datosReserva['id_venta'] ?? 0);
        $saldoPendiente = (float)($this->datosReserva['saldo'] ?? 0.0);

        $this->cabeceraShow('Cobro de Reserva');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas</span>
                <h1>Cobro de Reserva Pendiente</h1>
                <p>Ticket: <strong><?= htmlspecialchars((string)($this->datosReserva['num_comprobante'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong> &mdash; Saldo Pendiente: <strong>S/ <?= number_format($saldoPendiente, 2) ?></strong></p>
            </div>

            <div class="table-wrap" style="margin-bottom: 1.5rem;">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->detalleReserva as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$item['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$item['cantidad'] ?></td>
                            <td>S/ <?= number_format((float)$item['precio_unitario'], 2) ?></td>
                            <td>S/ <?= number_format((float)$item['subtotal'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <form action="getVenta.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_venta" value="<?= $idVenta ?>">
                <input type="hidden" name="saldoPendiente" value="<?= htmlspecialchars((string)$saldoPendiente, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="metodo_pago">Método de Pago</label>
                        <select id="metodo_pago" name="metodo_pago">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Yape">Yape</option>
                            <option value="Plin">Plin</option>
                            <option value="Transferencia">Transferencia</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="montoIngresado">Monto Ingresado (S/)</label>
                        <input type="number" step="0.01" min="0" id="montoIngresado" name="montoIngresado" value="<?= htmlspecialchars(number_format($saldoPendiente, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarPago" value="<?= htmlspecialchars($this->btnConfirmarPago, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnConfirmarPago, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
