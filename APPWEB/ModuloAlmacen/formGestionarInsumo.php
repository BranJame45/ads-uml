<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarInsumo extends pantalla
{
    private array $listadoInsumos = [];
    private string $txtBuscador = '';
    private string $btnBuscar = 'Buscar';
    private string $btnNuevoInsumo = '+ Nuevo Insumo';

    public function formGestionarInsumoShow(array $listadoInsumos, string $textoBusqueda = ''): void
    {
        $this->listadoInsumos = $listadoInsumos;
        $this->txtBuscador = $textoBusqueda;

        $this->cabeceraShow('Gestión de Insumos');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Almacén</span>
                    <h1>Gestión de Insumos</h1>
                </div>
                <form action="getInsumo.php" method="POST">
                    <button type="submit" name="btnNuevoInsumo" value="<?= htmlspecialchars($this->btnNuevoInsumo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnNuevoInsumo, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <form action="getInsumo.php" method="POST" class="search-bar">
                <input
                    type="text"
                    name="txtBuscador"
                    value="<?= htmlspecialchars($this->txtBuscador, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar por nombre o categoría..."
                >
                <button type="submit" name="btnBuscar" value="<?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php if ($this->txtBuscador !== ''): ?>
                    <a href="indexGestionarInsumo.php" class="btn btn-outline">Ver todos</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Insumo</th>
                            <th>Categoría</th>
                            <th>Unidad</th>
                            <th>Costo Unitario</th>
                            <th>Stock Actual</th>
                            <th>Estado Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoInsumos)): ?>
                        <tr>
                            <td colspan="7" class="empty-state">No hay insumos activos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoInsumos as $ins): ?>
                            <?php $esCritico = ((string)($ins['estado_stock'] ?? '') === 'Crítico'); ?>
                            <tr>
                                <td><strong><?= htmlspecialchars((string)$ins['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string)($ins['categoria'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$ins['unidad'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>S/ <?= number_format((float)$ins['costo_unitario'], 2) ?></td>
                                <td><?= number_format((float)$ins['stock_fisico'], 2) ?> (mín. <?= number_format((float)$ins['stock_minimo'], 2) ?>)</td>
                                <td>
                                    <span class="badge <?= $esCritico ? 'badge-danger' : 'badge-success' ?>">
                                        <?= htmlspecialchars((string)$ins['estado_stock'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <form action="getInsumo.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_prod" value="<?= (int)$ins['id_prod'] ?>">
                                            <button type="submit" name="btnEditarInsumo" value="Editar" class="btn btn-sm btn-outline">Editar</button>
                                        </form>
                                        <form action="getInsumo.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_prod" value="<?= (int)$ins['id_prod'] ?>">
                                            <button type="submit" name="btnDarBajaInsumo" value="Dar de Baja" class="btn btn-sm btn-danger">Dar de Baja</button>
                                        </form>
                                    </div>
                                </td>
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
