<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formRegistrarIngreso extends pantalla
{
    private array $datos = [];
    private string $btnBuscarProveedor = 'Buscar Proveedor';
    private string $btnAgregarItem = 'Agregar Ítem';
    private string $btnConfirmarIngreso = 'Confirmar Ingreso';
    private string $btnCancelar = 'Cancelar';

    public function formRegistrarIngresoShow(array $datos = []): void
    {
        $this->datos = $datos;
        $listadoItems = $this->datos['listadoItems'] ?? [];
        $datosProveedor = $this->datos['datosProveedor'] ?? [];
        $listadoDetalle = $this->datos['listadoDetalle'] ?? [];
        $numComprobanteProv = (string)($this->datos['num_comprobante_prov'] ?? '');

        $idProv = (int)($datosProveedor['id_prov'] ?? 0);
        $lblProv = $idProv > 0
            ? ((string)$datosProveedor['razon_social'] . ' (RUC: ' . (string)$datosProveedor['ruc'] . ')')
            : 'Ningún proveedor seleccionado';

        $costoTotal = 0.0;
        foreach ($listadoDetalle as $it) {
            $costoTotal += (float)$it['subtotal'];
        }

        $this->cabeceraShow('Nuevo Ingreso de Mercancía');
        $this->menuShow();
        ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Nuevo Ingreso de Mercancía</h1>
                <p>Fecha: <strong><?= date('Y-m-d') ?></strong> &mdash; Proveedor: <strong><?= htmlspecialchars($lblProv, ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>

            <form action="getIngreso.php" method="POST" class="search-bar" autocomplete="off">
                <input type="text" name="txtBuscarProveedor" placeholder="Buscar proveedor por razón social o RUC...">
                <button type="submit" name="btnBuscarProveedor" value="<?= htmlspecialchars($this->btnBuscarProveedor, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscarProveedor, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>

            <form action="getIngreso.php" method="POST" class="form-stack" style="margin-top: 1rem;" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_prod">Ítem (Insumo o Producto)</label>
                        <select id="id_prod" name="id_prod">
                            <option value="0">-- Seleccione ítem --</option>
                            <?php foreach ($listadoItems as $item): ?>
                                <option value="<?= (int)$item['id_prod'] ?>">
                                    [<?= htmlspecialchars((string)$item['tipo'], ENT_QUOTES, 'UTF-8') ?>] <?= htmlspecialchars((string)$item['nombre'], ENT_QUOTES, 'UTF-8') ?> (Ref. S/ <?= number_format((float)$item['costo_unitario'], 2) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cantidad">Cantidad</label>
                        <input type="number" step="0.01" min="0.01" id="cantidad" name="cantidad" placeholder="0">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="costo_unitario">Costo Unitario (S/)</label>
                        <input type="number" step="0.01" min="0.01" id="costo_unitario" name="costo_unitario" placeholder="0.00">
                    </div>
                    <div class="form-group" style="display:flex; align-items:flex-end;">
                        <button type="submit" name="btnAgregarItem" value="<?= htmlspecialchars($this->btnAgregarItem, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                            <?= htmlspecialchars($this->btnAgregarItem, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Detalle Temporal</span>
                <h2>Ítems del Ingreso &mdash; Costo Total: S/ <?= number_format($costoTotal, 2) ?></h2>
            </div>

            <div class="table-wrap" style="margin-bottom: 1.5rem;">
                <table>
                    <thead>
                        <tr>
                            <th>Ítem</th>
                            <th>Cantidad</th>
                            <th>Costo Unitario</th>
                            <th>Subtotal</th>
                            <th>Quitar</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($listadoDetalle)): ?>
                        <tr><td colspan="5" class="empty-state">Aún no se han agregado ítems al ingreso.</td></tr>
                    <?php else: ?>
                        <?php foreach ($listadoDetalle as $det): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$det['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float)$det['cantidad'], 2) ?></td>
                            <td>S/ <?= number_format((float)$det['costo_unitario'], 2) ?></td>
                            <td>S/ <?= number_format((float)$det['subtotal'], 2) ?></td>
                            <td>
                                <form action="getIngreso.php" method="POST">
                                    <input type="hidden" name="id_prod" value="<?= (int)$det['id_prod'] ?>">
                                    <button type="submit" name="btnEliminarItem" value="Eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <form action="getIngreso.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_prov" value="<?= $idProv ?>">
                <div class="form-group">
                    <label for="num_comprobante_prov">N° de Comprobante del Proveedor (Guía / Factura)</label>
                    <input type="text" id="num_comprobante_prov" name="num_comprobante_prov" value="<?= htmlspecialchars($numComprobanteProv, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. F002-004512">
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarIngreso" value="<?= htmlspecialchars($this->btnConfirmarIngreso, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnConfirmarIngreso, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
