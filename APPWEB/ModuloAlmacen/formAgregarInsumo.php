<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAgregarInsumo extends pantalla
{
    private array $listadoCategorias = [];
    private array $listadoUnidades = [];
    private array $listadoProveedores = [];
    private string $btnGuardarNuevo = 'Guardar Nuevo';
    private string $btnCancelar = 'Cancelar';

    public function formAgregarInsumoShow(
        array $listadoCategorias,
        array $listadoUnidades,
        array $listadoProveedores
    ): void {
        $this->listadoCategorias = $listadoCategorias;
        $this->listadoUnidades = $listadoUnidades;
        $this->listadoProveedores = $listadoProveedores;

        $this->cabeceraShow('Nuevo Insumo');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Registrar Nuevo Insumo Químico</h1>
                <p>El stock físico inicial del insumo se registra en 0 unidades.</p>
            </div>
            <form action="getInsumo.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="nombre">Nombre del Insumo</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej. Hipoclorito de Sodio al 10%">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2" placeholder="Descripción opcional del insumo"></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria">
                            <option value="0">-- Seleccione --</option>
                            <?php foreach ($this->listadoCategorias as $cat): ?>
                                <option value="<?= (int)$cat['id_categoria'] ?>"><?= htmlspecialchars((string)$cat['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_unidad">Unidad de Medida</label>
                        <select id="id_unidad" name="id_unidad">
                            <option value="0">-- Seleccione --</option>
                            <?php foreach ($this->listadoUnidades as $uni): ?>
                                <option value="<?= (int)$uni['id_unidad'] ?>"><?= htmlspecialchars((string)$uni['nombre'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string)$uni['abreviatura'], ENT_QUOTES, 'UTF-8') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="id_prov">Proveedor</label>
                    <select id="id_prov" name="id_prov">
                        <option value="0">-- Seleccione proveedor --</option>
                        <?php foreach ($this->listadoProveedores as $prov): ?>
                            <option value="<?= (int)$prov['id_prov'] ?>"><?= htmlspecialchars((string)$prov['razon_social'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="costo_unitario">Precio de Costo (S/)</label>
                        <input type="number" step="0.01" min="0" id="costo_unitario" name="costo_unitario" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
                        <input type="number" step="0.01" min="0" id="stock_minimo" name="stock_minimo" placeholder="0.00">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnGuardarNuevo" value="<?= htmlspecialchars($this->btnGuardarNuevo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnGuardarNuevo, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
