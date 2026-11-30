<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formCobroFinal extends pantalla
{
    private array $resumenVenta = [];
    private string $btnConfirmarTransaccion = 'Confirmar Transacción';
    private string $btnCancelar = 'Cancelar';

    public function formCobroFinalShow(array $resumenVenta): void
    {
        $this->resumenVenta = $resumenVenta;
        $totalGeneral = (float)($this->resumenVenta['totalGeneral'] ?? 0.0);
        $tipoComprobante = (string)($this->resumenVenta['tipoComprobante'] ?? 'Boleta');
        $clienteNombre = (string)($this->resumenVenta['clienteNombre'] ?? 'Público General');

        $this->cabeceraShow('Cobro Final');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas &mdash; Cobro Final</span>
                <h1>Confirmar Pago o Reserva</h1>
                <p>Cliente: <strong><?= htmlspecialchars($clienteNombre, ENT_QUOTES, 'UTF-8') ?></strong> &mdash; Comprobante: <strong><?= htmlspecialchars($tipoComprobante, ENT_QUOTES, 'UTF-8') ?></strong> &mdash; Total: <strong>S/ <?= number_format($totalGeneral, 2) ?></strong></p>
                <small>Si el monto ingresado es menor al Total General, se registrará automáticamente como Reserva.</small>
            </div>

            <form action="getVenta.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="totalGeneral" value="<?= htmlspecialchars((string)$totalGeneral, ENT_QUOTES, 'UTF-8') ?>">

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
                        <input type="number" step="0.01" min="0" id="montoIngresado" name="montoIngresado" value="<?= htmlspecialchars(number_format($totalGeneral, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarTransaccion" value="<?= htmlspecialchars($this->btnConfirmarTransaccion, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnConfirmarTransaccion, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
