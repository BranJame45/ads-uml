<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarMovimientos extends pantalla
{
    private array $listadoMovimientos = [];
    private string $btnFiltrar = 'Filtrar';

    public function formGestionarMovimientosShow(array $listadoMovimientos, array $filtros = []): void
    {
        $this->listadoMovimientos = $listadoMovimientos;
        $tipo = (string)($filtros['tipo'] ?? 'Todos');
        $item = (string)($filtros['item'] ?? '');
        $fechaInicio = (string)($filtros['fechaInicio'] ?? '');
        $fechaFin = (string)($filtros['fechaFin'] ?? '');

        $this->cabeceraShow('Gestión de Movimientos de Inventario');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén &mdash; Kardex</span>
                <h1>Gestión de Movimientos de Inventario</h1>
                <p>Consulte el historial cronológico de movimientos, revise el Kardex por ítem o anule registros con motivo justificado.</p>
            </div>

            <form action="getMovimiento.php" method="POST" class="form-stack" style="margin: 1rem 0 1.5rem 0;">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="cboTipoMovimiento">Tipo de Movimiento</label>
                        <select id="cboTipoMovimiento" name="cboTipoMovimiento">
                            <?php foreach (['Todos', 'Ingreso', 'Venta', 'Producción', 'Merma', 'Reserva'] as $op): ?>
                                <option value="<?= htmlspecialchars($op, ENT_QUOTES, 'UTF-8') ?>" <?= $tipo === $op ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($op, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="txtItem">Ítem</label>
                        <input type="text" id="txtItem" name="txtItem" value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nombre del insumo o producto...">
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="txtFechaInicio">Fecha Inicio</label>
                        <input type="date" id="txtFechaInicio" name="txtFechaInicio" value="<?= htmlspecialchars($fechaInicio, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="txtFechaFin">Fecha Fin</label>
                        <input type="date" id="txtFechaFin" name="txtFechaFin" value="<?= htmlspecialchars($fechaFin, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="form-actions">
                    <a href="indexGestionarMovimientos.php" class="btn btn-outline">Limpiar</a>
                    <button type="submit" name="btnFiltrar" value="<?= htmlspecialchars($this->btnFiltrar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                        <?= htmlspecialchars($this->btnFiltrar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Referencia</th>
                            <th>Ítem</th>
                            <th>Cantidad</th>
                            <th>Stock Resultante</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoMovimientos)): ?>
                        <tr>
                            <td colspan="8" class="empty-state">No se encontraron movimientos de inventario.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoMovimientos as $m): ?>
                            <?php $anulado = ((string)$m['estado'] === 'Anulado'); ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$m['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$m['tipo_movimiento'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$m['referencia_origen'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars((string)$m['item'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= number_format((float)$m['cantidad'], 2) ?></td>
                                <td><?= number_format((float)$m['stock_resultante'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $anulado ? 'badge-danger' : 'badge-success' ?>">
                                        <?= htmlspecialchars((string)$m['estado'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <form action="getMovimiento.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_movimiento" value="<?= (int)$m['id_movimiento'] ?>">
                                            <button type="submit" name="btnVerDetalle" value="Ver Detalle" class="btn btn-sm btn-outline">Kardex</button>
                                        </form>
                                        <?php if (!$anulado): ?>
                                        <form action="getMovimiento.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_movimiento" value="<?= (int)$m['id_movimiento'] ?>">
                                            <button type="submit" name="btnAnularMovimiento" value="Anular" class="btn btn-sm btn-danger">Anular</button>
                                        </form>
                                        <?php endif; ?>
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
