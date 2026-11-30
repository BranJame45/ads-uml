<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formEditarProducto extends pantalla
{
    private string $txtNombre = '';
    private string $txtDescripcion = '';
    private array $cboCategoria = [];
    private array $cboUnidad = [];
    private string $txtPrecioVenta = '';
    private string $txtStockMinimo = '';
    private string $lblStockActual = '0';
    private string $btnGuardarCambios = 'Guardar Cambios';
    private string $btnCancelar = 'Cancelar';

    public function formEditarProductoShow(
        array $datosProducto,
        array $listadoCategorias,
        array $listadoUnidades
    ): void {
        $idProd = (int)($datosProducto['id_prod'] ?? 0);
        $this->txtNombre = (string)($datosProducto['nombre'] ?? '');
        $this->txtDescripcion = (string)($datosProducto['descripcion'] ?? '');
        $idCategoriaActual = (int)($datosProducto['id_categoria'] ?? 0);
        $idUnidadActual = (int)($datosProducto['id_unidad'] ?? 0);
        $this->cboCategoria = $listadoCategorias;
        $this->cboUnidad = $listadoUnidades;
        $this->txtPrecioVenta = (string)($datosProducto['precio_venta'] ?? '');
        $this->txtStockMinimo = (string)($datosProducto['stock_minimo'] ?? '');
        $this->lblStockActual = (string)($datosProducto['stock_fisico'] ?? 0);

        $this->cabeceraShow('Editar Producto');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Editar Producto de Limpieza</h1>
                <p>El stock físico actual se muestra en solo lectura y se actualiza mediante ingresos, producción o ventas.</p>
            </div>
            <form action="getProducto.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_prod" value="<?= $idProd ?>">

                <div class="form-group">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($this->txtNombre, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción (Solo lectura)</label>
                    <textarea id="descripcion" rows="2" readonly class="input-readonly"><?= htmlspecialchars($this->txtDescripcion, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="id_categoria">Categoría</label>
                        <select id="id_categoria" name="id_categoria">
                            <option value="0">-- Seleccione categoría --</option>
                            <?php foreach ($this->cboCategoria as $cat): ?>
                                <option value="<?= (int)$cat['id_categoria'] ?>" <?= ((int)$cat['id_categoria'] === $idCategoriaActual) ? 'selected' : '' ?>>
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
                                <option value="<?= (int)$uni['id_unidad'] ?>" <?= ((int)$uni['id_unidad'] === $idUnidadActual) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string)$uni['nombre'] . ' (' . (string)$uni['abreviatura'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="precio_venta">Precio de Venta (S/)</label>
                        <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0.01" value="<?= htmlspecialchars($this->txtPrecioVenta, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="stock_minimo">Stock Mínimo</label>
                        <input type="number" id="stock_minimo" name="stock_minimo" min="0" step="0.01" value="<?= htmlspecialchars($this->txtStockMinimo, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="stock_actual">Stock Físico Actual (Solo lectura)</label>
                    <input type="text" id="stock_actual" value="<?= htmlspecialchars($this->lblStockActual, ENT_QUOTES, 'UTF-8') ?>" readonly class="input-readonly">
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
