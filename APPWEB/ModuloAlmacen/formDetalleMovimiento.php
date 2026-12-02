<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formDetalleMovimiento extends pantalla
{
    private array $datosMovimiento = [];
    private array $kardexItem = [];
    private string $btnCerrar = 'Cerrar';

    public function formDetalleMovimientoShow(array $datosMovimiento, array $kardexItem): void
    {
        $this->datosMovimiento = $datosMovimiento;
        $this->kardexItem = $kardexItem;

        $this->cabeceraShow('Detalle y Kardex');
        $this->menuShow();
        ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Almacén &mdash; Detalle</span>
                    <h1>Movimiento #<?= (int)$this->datosMovimiento['id_movimiento'] ?> &mdash; <?= htmlspecialchars((string)$this->datosMovimiento['item'], ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
                <form action="getMovimiento.php" method="POST">
                    <button type="submit" name="btnCerrar" value="<?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <p>
                <strong>Tipo:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['tipo_movimiento'], ENT_QUOTES, 'UTF-8') ?>
                &nbsp;|&nbsp; <strong>Referencia:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['referencia_origen'], ENT_QUOTES, 'UTF-8') ?>
                &nbsp;|&nbsp; <strong>Fecha:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['fecha'], ENT_QUOTES, 'UTF-8') ?>
                &nbsp;|&nbsp; <strong>Usuario:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['usuario'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p>
                <strong>Cantidad del Movimiento:</strong> <?= number_format((float)$this->datosMovimiento['cantidad'], 2) ?>
                &nbsp;|&nbsp; <strong>Stock Físico Actual del Ítem:</strong> <?= number_format((float)$this->datosMovimiento['stock_fisico'], 2) ?>
                &nbsp;|&nbsp; <strong>Estado:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['estado'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php if (!empty($this->datosMovimiento['motivo_anulacion'])): ?>
                <p><strong>Motivo de Anulación:</strong> <?= htmlspecialchars((string)$this->datosMovimiento['motivo_anulacion'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Kardex del Ítem</span>
                <h2>Historial de Movimientos de <?= htmlspecialchars((string)$this->datosMovimiento['item'], ENT_QUOTES, 'UTF-8') ?></h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Referencia</th>
                            <th>Cantidad</th>
                            <th>Stock Resultante</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->kardexItem as $k): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$k['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$k['tipo_movimiento'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$k['referencia_origen'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float)$k['cantidad'], 2) ?></td>
                            <td><?= number_format((float)$k['stock_resultante'], 2) ?></td>
                            <td><?= htmlspecialchars((string)$k['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
<?php
        $this->pieShow();
    }
}
