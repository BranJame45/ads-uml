<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formVistaComprobante extends pantalla
{
    private array $datosComprobante = [];
    private string $btnImprimir = 'Imprimir';
    private string $btnDescargarPDF = 'Descargar PDF';
    private string $btnFinalizar = 'Finalizar';

    public function formVistaComprobanteShow(array $datosComprobante): void
    {
        $this->datosComprobante = $datosComprobante;
        $idVenta = (int)($this->datosComprobante['id_venta'] ?? 0);
        $items = $this->datosComprobante['items'] ?? [];
        $mensajeExito = (string)($this->datosComprobante['mensaje_exito'] ?? 'Venta registrada. Comprobante generado');

        $this->cabeceraShow('Comprobante de Venta');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Éxito &mdash; <?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></span>
                <h1><?= htmlspecialchars((string)($this->datosComprobante['tipo_comprobante'] ?? 'Comprobante'), ENT_QUOTES, 'UTF-8') ?> N° <?= htmlspecialchars((string)($this->datosComprobante['num_comprobante'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
                <p>
                    Cliente: <strong><?= htmlspecialchars((string)($this->datosComprobante['cliente_nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= htmlspecialchars((string)($this->datosComprobante['tipo_documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars((string)($this->datosComprobante['documento'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)
                    &mdash; Fecha: <?= htmlspecialchars((string)($this->datosComprobante['fecha'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </p>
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
                    <?php foreach ($items as $it): ?>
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

            <p style="text-align: right; font-size: 1.15rem;">
                Método de Pago: <strong><?= htmlspecialchars((string)($this->datosComprobante['metodo_pago'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                &nbsp;|&nbsp; Total Pagado: <strong>S/ <?= number_format((float)($this->datosComprobante['total'] ?? 0.0), 2) ?></strong>
            </p>

            <div class="form-actions" style="margin-top: 1.5rem;">
                <form action="getVenta.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_venta" value="<?= $idVenta ?>">
                    <button type="submit" name="btnImprimir" value="<?= htmlspecialchars($this->btnImprimir, ENT_QUOTES, 'UTF-8') ?>" onclick="window.print();" class="btn btn-secondary">
                        <?= htmlspecialchars($this->btnImprimir, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>

                <form action="getVenta.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_venta" value="<?= $idVenta ?>">
                    <button type="submit" name="btnDescargarPDF" value="<?= htmlspecialchars($this->btnDescargarPDF, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnDescargarPDF, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>

                <form action="getVenta.php" method="POST" style="display:inline;">
                    <button type="submit" name="btnFinalizar" value="<?= htmlspecialchars($this->btnFinalizar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnFinalizar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>
        </section>
        <?php if (!empty($this->datosComprobante['auto_print'])): ?>
        <script>window.print();</script>
        <?php endif; ?>
<?php
        $this->pieShow();
    }
}
