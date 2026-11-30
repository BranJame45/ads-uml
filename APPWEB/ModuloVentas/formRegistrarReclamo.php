<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formRegistrarReclamo extends pantalla
{
    private array $datosVenta = [];
    private array $detalleVenta = [];
    private string $btnConfirmarReclamo = 'Confirmar Reclamo';
    private string $btnCancelar = 'Cancelar';

    public function formRegistrarReclamoShow(array $datosVenta, array $detalleVenta): void
    {
        $this->datosVenta = $datosVenta;
        $this->detalleVenta = $detalleVenta;
        $idVenta = (int)($this->datosVenta['id_venta'] ?? 0);

        $this->cabeceraShow('Registrar Reclamo');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas &mdash; Reclamo</span>
                <h1>Formulario de Reclamo y Devolución</h1>
                <p>Comprobante: <strong><?= htmlspecialchars((string)($this->datosVenta['num_comprobante'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong> &mdash; Cliente: <strong><?= htmlspecialchars((string)($this->datosVenta['cliente'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>

            <form action="getReclamo.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_venta" value="<?= $idVenta ?>">

                <div class="form-group">
                    <label for="id_prod">Producto de la Venta</label>
                    <select id="id_prod" name="id_prod">
                        <option value="0">-- Seleccione un producto --</option>
                        <?php foreach ($this->detalleVenta as $it): ?>
                            <option value="<?= (int)$it['id_prod'] ?>">
                                <?= htmlspecialchars((string)$it['nombre'], ENT_QUOTES, 'UTF-8') ?> (Vendido: <?= (int)$it['cantidad'] ?> | S/ <?= number_format((float)$it['precio_unitario'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="cantidad">Cantidad a Reclamar</label>
                        <input type="number" id="cantidad" name="cantidad" min="1" value="1">
                    </div>
                    <div class="form-group">
                        <label for="tipo_resolucion">Tipo de Resolución</label>
                        <select id="tipo_resolucion" name="tipo_resolucion">
                            <option value="">-- Seleccione resolución --</option>
                            <option value="Cambio de producto">Cambio de producto</option>
                            <option value="Devolución de dinero">Devolución de dinero</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="motivo">Motivo del Reclamo</label>
                    <textarea id="motivo" name="motivo" rows="3" placeholder="Describa el motivo del reclamo o devolución"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarReclamo" value="<?= htmlspecialchars($this->btnConfirmarReclamo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnConfirmarReclamo, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
