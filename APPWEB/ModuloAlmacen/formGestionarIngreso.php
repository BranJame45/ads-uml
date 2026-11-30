<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarIngreso extends pantalla
{
    private array $historialIngresos = [];
    private string $btnNuevoIngreso = '+ Nuevo Ingreso';

    public function formGestionarIngresoShow(array $historialIngresos): void
    {
        $this->historialIngresos = $historialIngresos;

        $this->cabeceraShow('Gestión de Ingresos de Mercancía');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Almacén</span>
                    <h1>Gestión de Ingresos de Mercancía</h1>
                </div>
                <form action="getIngreso.php" method="POST">
                    <button type="submit" name="btnNuevoIngreso" value="<?= htmlspecialchars($this->btnNuevoIngreso, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnNuevoIngreso, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>N° Ingreso</th>
                            <th>Fecha</th>
                            <th>Proveedor</th>
                            <th>Comprobante Proveedor</th>
                            <th>Costo Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->historialIngresos)): ?>
                        <tr>
                            <td colspan="6" class="empty-state">No se han registrado ingresos de mercancía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->historialIngresos as $ing): ?>
                            <tr>
                                <td><strong>#<?= str_pad((string)$ing['num_ingreso'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= htmlspecialchars((string)$ing['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$ing['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$ing['num_comprobante_prov'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>S/ <?= number_format((float)$ing['costo_total'], 2) ?></td>
                                <td>
                                    <form action="getIngreso.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id_ingreso" value="<?= (int)$ing['id_ingreso'] ?>">
                                        <button type="submit" name="btnVerDetalle" value="Ver Detalle" class="btn btn-sm btn-outline">Ver Detalle</button>
                                    </form>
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
