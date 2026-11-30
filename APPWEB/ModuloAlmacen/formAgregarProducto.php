<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAgregarProducto extends pantalla
{
    private string $txtNombre = '';
    private string $txtDescripcion = '';
    private array $cboCategoria = [];
    private array $cboUnidad = [];
    private string $txtPrecioVenta = '';
    private string $txtStockMinimo = '';
    private string $btnGuardarNuevo = 'Guardar Nuevo';
    private string $btnCancelar = 'Cancelar';

    public function formAgregarProductoShow(array $listadoCategorias, array $listadoUnidades): void
    {
        $this->cboCategoria = $listadoCategorias;
        $this->cboUnidad = $listadoUnidades;

        $this->cabeceraShow('Nuevo Producto');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Registrar Producto de Limpieza</h1>
                <p>El producto se registrará como terminado con stock físico inicial en cero.</p>
            </div>
            <form action="getProducto.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($this->txtNombre, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. Limpiavidrios Industrial x Galón">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción (opcional)</label>
                    <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles o presentación del producto"><?= htmlspecialchars($this->txtDescripcion, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria">
                            <option value="0">-- Seleccione categoría --</option>
                            <?php foreach ($this->cboCategoria as $cat): ?>
                                <option value="<?= (int)$cat['id_categoria'] ?>">
                                    <?= htmlspecialchars((string)$cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_unidad">Unidad de Medida</label>
                        <select id="id_unidad" name="id_unidad">
                            <option value="0">-- Seleccione unidad --</option>
                            <?php foreach ($this->cboUnidad as $uni): ?>
                                <option value="<?= (int)$uni['id_unidad'] ?>">
                                    <?= htmlspecialchars((string)$uni['nombre'] . ' (' . (string)$uni['abreviatura'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="precio_venta">Precio de Venta (S/)</label>
                        <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0.01" value="<?= htmlspecialchars($this->txtPrecioVenta, ENT_QUOTES, 'UTF-8') ?>" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
                        <input type="number" id="stock_minimo" name="stock_minimo" min="0" step="0.01" value="<?= htmlspecialchars($this->txtStockMinimo, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. 10">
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
