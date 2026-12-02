<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formEditarInsumo extends pantalla
{
    private array $datosInsumo = [];
    private array $listadoCategorias = [];
    private array $listadoUnidades = [];
    private array $listadoProveedores = [];
    private string $btnGuardarCambios = 'Guardar Cambios';
    private string $btnCancelar = 'Cancelar';

    public function formEditarInsumoShow(
        array $datosInsumo,
        array $listadoCategorias,
        array $listadoUnidades,
        array $listadoProveedores
    ): void {
        $this->datosInsumo = $datosInsumo;
        $this->listadoCategorias = $listadoCategorias;
        $this->listadoUnidades = $listadoUnidades;
        $this->listadoProveedores = $listadoProveedores;

        $this->cabeceraShow('Editar Insumo');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Editar Insumo</h1>
                <p>Stock físico actual (sólo lectura): <strong><?= number_format((float)$this->datosInsumo['stock_fisico'], 2) ?></strong></p>
            </div>
            <form action="getInsumo.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_prod" value="<?= (int)$this->datosInsumo['id_prod'] ?>">

                <div class="form-group">
                    <label for="nombre">Nombre del Insumo</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars((string)$this->datosInsumo['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2"><?= htmlspecialchars((string)($this->datosInsumo['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria">
                            <?php foreach ($this->listadoCategorias as $cat): ?>
                                <option value="<?= (int)$cat['id_categoria'] ?>" <?= ((int)$cat['id_categoria'] === (int)$this->datosInsumo['id_categoria']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string)$cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_unidad">Unidad de Medida</label>
                        <select id="id_unidad" name="id_unidad">
                            <?php foreach ($this->listadoUnidades as $uni): ?>
                                <option value="<?= (int)$uni['id_unidad'] ?>" <?= ((int)$uni['id_unidad'] === (int)$this->datosInsumo['id_unidad']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string)$uni['nombre'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string)$uni['abreviatura'], ENT_QUOTES, 'UTF-8') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="id_prov">Proveedor</label>
                    <select id="id_prov" name="id_prov">
                        <option value="0">-- Seleccione proveedor --</option>
                        <?php foreach ($this->listadoProveedores as $prov): ?>
                            <option value="<?= (int)$prov['id_prov'] ?>" <?= ((int)$prov['id_prov'] === (int)($this->datosInsumo['id_prov'] ?? 0)) ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string)$prov['razon_social'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="costo_unitario">Precio de Costo (S/)</label>
                        <input type="number" step="0.01" min="0" id="costo_unitario" name="costo_unitario" value="<?= htmlspecialchars((string)$this->datosInsumo['costo_unitario'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
                        <input type="number" step="0.01" min="0" id="stock_minimo" name="stock_minimo" value="<?= htmlspecialchars((string)$this->datosInsumo['stock_minimo'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnGuardarCambios" value="<?= htmlspecialchars($this->btnGuardarCambios, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnGuardarCambios, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
