<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formHistorialCliente extends pantalla
{
    private array $historialCompras = [];
    private string $btnCerrar = 'Cerrar';

    public function formHistorialClienteShow(array $historialCompras): void
    {
        $this->historialCompras = $historialCompras;

        $this->cabeceraShow('Historial de Compras');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Ventas</span>
                    <h1>Historial de Compras del Cliente</h1>
                </div>
                <form action="getCliente.php" method="POST">
                    <button type="submit" name="btnCerrar" value="<?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Comprobante</th>
                            <th>Tipo</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->historialCompras)): ?>
                        <tr>
                            <td colspan="5" class="empty-state">Este cliente no registra ventas todavía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->historialCompras as $v): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$v['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars((string)$v['num_comprobante'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string)$v['tipo_comprobante'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>S/ <?= number_format((float)$v['total'], 2) ?></td>
                                <td><?= htmlspecialchars((string)$v['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
<?php
        $this->pieShow();
    }
}
