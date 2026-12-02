<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formRegistrarProduccion extends pantalla
{
    private array $datos = [];
    private string $btnBuscarProducto = 'Buscar Producto';
    private string $btnCalcularInsumos = 'Calcular Insumos';
    private string $btnConfirmarProduccion = 'Confirmar Producción';
    private string $btnCancelar = 'Cancelar';

    public function formRegistrarProduccionShow(array $datos = []): void
    {
        $this->datos = $datos;
        $datosProducto = $this->datos['datosProducto'] ?? [];
        $recetaCalculada = $this->datos['recetaCalculada'] ?? [];
        $cantidadProducir = (int)($this->datos['cantidad_producir'] ?? 0);
        $idProd = (int)($datosProducto['id_prod'] ?? 0);

        $this->cabeceraShow('Registro de Producción');
        $this->menuShow();
        ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén &mdash; Manufactura</span>
                <h1>Registro de Producción</h1>
                <p>Busque un producto terminado con receta configurada (ej. PRD-001 o PRD-002), indique la cantidad a fabricar y calcule los insumos requeridos.</p>
            </div>

            <form action="getProduccion.php" method="POST" class="search-bar" autocomplete="off">
                <input type="text" name="txtBuscarProducto" placeholder="Ingrese nombre o código del producto...">
                <button type="submit" name="btnBuscarProducto" value="<?= htmlspecialchars($this->btnBuscarProducto, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscarProducto, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>

            <div class="card" style="margin: 1rem 0; background: #fafaf5;">
                <?php if ($idProd > 0): ?>
                    <p>
                        <strong>Producto:</strong> <?= htmlspecialchars((string)$datosProducto['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Código:</strong> <?= htmlspecialchars((string)($datosProducto['codigo'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                        &nbsp;|&nbsp; <strong>Stock Actual Terminado:</strong> <?= number_format((float)$datosProducto['stock_fisico'], 2) ?>
                    </p>
                <?php else: ?>
                    <p>Ningún producto seleccionado.</p>
                <?php endif; ?>
            </div>

            <form action="getProduccion.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_producto" value="<?= $idProd ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="cantidad_producir">Cantidad a Producir</label>
                        <input type="number" min="1" id="cantidad_producir" name="cantidad_producir" value="<?= $cantidadProducir > 0 ? $cantidadProducir : '' ?>" <?= $idProd <= 0 ? 'disabled' : '' ?> placeholder="Ej. 50">
                    </div>
                    <div class="form-group" style="display:flex; align-items:flex-end;">
                        <button type="submit" name="btnCalcularInsumos" value="<?= htmlspecialchars($this->btnCalcularInsumos, ENT_QUOTES, 'UTF-8') ?>" <?= $idProd <= 0 ? 'disabled' : '' ?> class="btn btn-secondary">
                            <?= htmlspecialchars($this->btnCalcularInsumos, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <?php if (!empty($recetaCalculada)): ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Receta Calculada</span>
                <h2>Insumos Requeridos para <?= $cantidadProducir ?> unidades</h2>
            </div>

            <div class="table-wrap" style="margin-bottom: 1.5rem;">
                <table>
                    <thead>
                        <tr>
                            <th>Insumo Químico</th>
                            <th>Cantidad Requerida</th>
                            <th>Stock Físico Actual</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recetaCalculada as $r): ?>
                        <?php $suficiente = (float)$r['stock_fisico'] >= (float)$r['cantidad_requerida']; ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$r['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((float)$r['cantidad_requerida'], 2) ?></td>
                            <td><?= number_format((float)$r['stock_fisico'], 2) ?></td>
                            <td>
                                <span class="badge <?= $suficiente ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $suficiente ? 'Disponible' : 'Insuficiente' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <form action="getProduccion.php" method="POST" class="form-actions">
                <input type="hidden" name="id_producto" value="<?= $idProd ?>">
                <input type="hidden" name="cantidad_producida" value="<?= $cantidadProducir ?>">
                <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                    <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <button type="submit" name="btnConfirmarProduccion" value="<?= htmlspecialchars($this->btnConfirmarProduccion, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnConfirmarProduccion, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
        </section>
        <?php else: ?>
        <form action="getProduccion.php" method="POST" class="form-actions">
            <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
            </button>
        </form>
        <?php endif; ?>
<?php
        $this->pieShow();
    }
}
