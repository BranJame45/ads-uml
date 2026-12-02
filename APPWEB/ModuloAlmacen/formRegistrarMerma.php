<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formRegistrarMerma extends pantalla
{
    private array $datosItem = [];
    private string $cboTipoItem = '';
    private string $btnBuscarItem = 'Buscar Ítem';
    private string $btnConfirmarMerma = 'Confirmar Merma';
    private string $btnCancelar = 'Cancelar';

    public function formRegistrarMermaShow(array $datosItem = [], string $tipoSeleccionado = ''): void
    {
        $this->datosItem = $datosItem;
        $this->cboTipoItem = $tipoSeleccionado !== '' ? $tipoSeleccionado : (string)($this->datosItem['tipo'] ?? '');
        $idProd = (int)($this->datosItem['id_prod'] ?? 0);

        $this->cabeceraShow('Registro de Merma');
        $this->menuShow();
        ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Registro de Merma</h1>
                <p>Seleccione el tipo de ítem (Insumo o Producto Terminado), búsquelo y registre la pérdida y su motivo.</p>
            </div>

            <form action="getMerma.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="cboTipoItem">Tipo de Ítem</label>
                        <select id="cboTipoItem" name="cboTipoItem">
                            <option value="">-- Seleccione tipo --</option>
                            <option value="Insumo" <?= $this->cboTipoItem === 'Insumo' ? 'selected' : '' ?>>Insumo</option>
                            <option value="Terminado" <?= $this->cboTipoItem === 'Terminado' ? 'selected' : '' ?>>Producto Terminado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="txtBuscarItem">Nombre o Código del Ítem</label>
                        <div class="search-bar" style="margin:0;">
                            <input type="text" id="txtBuscarItem" name="txtBuscarItem" placeholder="Ej. INS-001 o PRD-001">
                            <button type="submit" name="btnBuscarItem" value="<?= htmlspecialchars($this->btnBuscarItem, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                                <?= htmlspecialchars($this->btnBuscarItem, ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card" style="margin: 1rem 0; background: #fafaf5;">
                <?php if ($idProd > 0): ?>
                    <p>
                        <strong>Ítem:</strong> <?= htmlspecialchars((string)$this->datosItem['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Código:</strong> <?= htmlspecialchars((string)($this->datosItem['codigo'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Stock Actual:</strong> <?= number_format((float)$this->datosItem['stock_fisico'], 2) ?>
                        &nbsp;|&nbsp; <strong>Costo Unitario:</strong> S/ <?= number_format((float)$this->datosItem['costo_unitario'], 2) ?>
                    </p>
                <?php else: ?>
                    <p>Ningún ítem seleccionado.</p>
                <?php endif; ?>
            </div>

            <form action="getMerma.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_prod" value="<?= $idProd ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="cantidad">Cantidad Perdida</label>
                        <input type="number" step="0.01" min="0.01" id="cantidad" name="cantidad" <?= $idProd <= 0 ? 'disabled' : '' ?> placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="motivo">Motivo de la Merma</label>
                        <select id="motivo" name="motivo" <?= $idProd <= 0 ? 'disabled' : '' ?>>
                            <option value="">-- Seleccione motivo --</option>
                            <option value="Derrame">Derrame</option>
                            <option value="Rotura">Rotura</option>
                            <option value="Vencimiento">Vencimiento</option>
                            <option value="Evaporación">Evaporación</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarMerma" value="<?= htmlspecialchars($this->btnConfirmarMerma, ENT_QUOTES, 'UTF-8') ?>" <?= $idProd <= 0 ? 'disabled' : '' ?> class="btn btn-primary">
                        <?= htmlspecialchars($this->btnConfirmarMerma, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
