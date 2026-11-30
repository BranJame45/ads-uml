<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAtenderReclamo extends pantalla
{
    private array $datosVenta = [];
    private array $listadoDetalleVenta = [];
    private string $txtComprobante = '';
    private string $btnBuscarVenta = 'Buscar Venta';
    private string $btnRegistrarReclamo = 'Registrar Reclamo / Devolución';

    public function formAtenderReclamoShow(
        array $datosVenta = [],
        array $detalleVenta = [],
        string $txtComprobante = ''
    ): void {
        $this->datosVenta = $datosVenta;
        $this->listadoDetalleVenta = $detalleVenta;
        $this->txtComprobante = $txtComprobante;
        $idVenta = (int)($this->datosVenta['id_venta'] ?? 0);

        $this->cabeceraShow('Atender Reclamo y Devolución');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas &mdash; Postventa</span>
                <h1>Atender Reclamo y Devolución</h1>
                <p>Busque una venta completada por su número de comprobante (ej. B001-000001 o F001-000001).</p>
            </div>

            <form action="getReclamo.php" method="POST" class="search-bar" autocomplete="off">
                <input
                    type="text"
                    name="txtComprobante"
                    value="<?= htmlspecialchars($this->txtComprobante, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Ingrese N° de comprobante..."
                >
                <button type="submit" name="btnBuscarVenta" value="<?= htmlspecialchars($this->btnBuscarVenta, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscarVenta, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>

            <?php if ($idVenta > 0): ?>
                <div class="card" style="margin: 1rem 0; background: #fafaf5;">
                    <p>
                        <strong>Comprobante:</strong> <?= htmlspecialchars((string)$this->datosVenta['num_comprobante'], ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Fecha:</strong> <?= htmlspecialchars((string)$this->datosVenta['fecha'], ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Cliente:</strong> <?= htmlspecialchars((string)$this->datosVenta['cliente'], ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Total:</strong> S/ <?= number_format((float)$this->datosVenta['total'], 2) ?>
                    </p>
                </div>

                <div class="table-wrap" style="margin-bottom: 1.5rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad Vendida</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($this->listadoDetalleVenta as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$it['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$it['cantidad'] ?></td>
                                <td>S/ <?= number_format((float)$it['precio_unitario'], 2) ?></td>
                                <td>S/ <?= number_format((float)$it['subtotal'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <form action="getReclamo.php" method="POST" class="form-actions">
                    <input type="hidden" name="id_venta" value="<?= $idVenta ?>">
                    <button type="submit" name="btnRegistrarReclamo" value="<?= htmlspecialchars($this->btnRegistrarReclamo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnRegistrarReclamo, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            <?php endif; ?>
        </section>
<?php
        $this->pieShow();
    }
}
