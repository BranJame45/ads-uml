<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formDetalleIngreso extends pantalla
{
    private array $detalleIngreso = [];
    private string $btnCerrar = 'Cerrar';

    public function formDetalleIngresoShow(array $detalleIngreso): void
    {
        $this->detalleIngreso = $detalleIngreso;
        $cabecera = $this->detalleIngreso[0] ?? [];

        $this->cabeceraShow('Detalle de Ingreso');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Almacén</span>
                    <h1>Detalle del Ingreso #<?= str_pad((string)($cabecera['num_ingreso'] ?? 0), 5, '0', STR_PAD_LEFT) ?></h1>
                    <p>
                        Proveedor: <strong><?= htmlspecialchars((string)($cabecera['razon_social'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                        &nbsp;|&nbsp; Comprobante: <strong><?= htmlspecialchars((string)($cabecera['num_comprobante_prov'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                        &nbsp;|&nbsp; Costo Total: <strong>S/ <?= number_format((float)($cabecera['costo_total'] ?? 0.0), 2) ?></strong>
                    </p>
                </div>
                <form action="getIngreso.php" method="POST">
                    <button type="submit" name="btnCerrar" value="<?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCerrar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Ítem</th>
                            <th>Cantidad</th>
                            <th>Costo Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->detalleIngreso as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$d['item'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float)$d['cantidad'], 2) ?></td>
                            <td>S/ <?= number_format((float)$d['costo_unitario'], 2) ?></td>
                            <td>S/ <?= number_format((float)$d['subtotal'], 2) ?></td>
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
