<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formCatalogoCarrito extends pantalla
{
    private array $listadoProductos = [];
    private array $listadoCarrito = [];
    private string $btnBuscarItem = 'Buscar Ítem';
    private string $btnProcesarVenta = 'Procesar Venta';

    public function formCatalogoCarritoShow(
        array $listadoProductos,
        array $carrito = [],
        string $tipoComprobante = 'Boleta',
        string $textoBusqueda = ''
    ): void {
        $this->listadoProductos = $listadoProductos;
        $this->listadoCarrito = $carrito;

        $totalGeneral = 0.0;
        foreach ($this->listadoCarrito as $item) {
            $totalGeneral += (float)$item['subtotal'];
        }
        $subtotalBase = round($totalGeneral / 1.18, 2);
        $igv = round($totalGeneral - $subtotalBase, 2);

        $this->cabeceraShow('Catálogo y Carrito');
        $this->menuShow();
        ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas &mdash; Catálogo</span>
                <h1>Catálogo y Carrito</h1>
            </div>

            <form action="getVenta.php" method="POST" class="search-bar">
                <input type="text" name="txtBuscarItem" value="<?= htmlspecialchars($textoBusqueda, ENT_QUOTES, 'UTF-8') ?>" placeholder="Buscar por nombre, código o categoría...">
                <button type="submit" name="btnBuscarItem" value="<?= htmlspecialchars($this->btnBuscarItem, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscarItem, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Agregar</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoProductos)): ?>
                        <tr><td colspan="5" class="empty-state">No se encontraron productos disponibles.</td></tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoProductos as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)($p['codigo'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$p['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>S/ <?= number_format((float)$p['precio_venta'], 2) ?></td>
                            <td><?= number_format((float)$p['stock_fisico'], 2) ?></td>
                            <td>
                                <form action="getVenta.php" method="POST" class="row-actions">
                                    <input type="hidden" name="id_prod" value="<?= (int)$p['id_prod'] ?>">
                                    <input type="number" name="cantidad" min="1" value="1" style="width: 72px;">
                                    <button type="submit" name="btnAgregarCarrito" value="Agregar" class="btn btn-sm btn-primary">+ Carrito</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Carrito Temporal</span>
                <h2>Detalle de la Venta</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unit.</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Quitar</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoCarrito)): ?>
                        <tr><td colspan="5" class="empty-state">El carrito está vacío.</td></tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoCarrito as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$item['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>S/ <?= number_format((float)$item['precio_unitario'], 2) ?></td>
                            <td>
                                <form action="getVenta.php" method="POST" class="row-actions">
                                    <input type="hidden" name="id_prod" value="<?= (int)$item['id_prod'] ?>">
                                    <input type="number" name="cantidad" min="1" value="<?= (int)$item['cantidad'] ?>" style="width: 72px;">
                                    <button type="submit" name="btnModificarCantidad" value="Actualizar" class="btn btn-sm btn-outline">Modificar</button>
                                </form>
                            </td>
                            <td>S/ <?= number_format((float)$item['subtotal'], 2) ?></td>
                            <td>
                                <form action="getVenta.php" method="POST">
                                    <input type="hidden" name="id_prod" value="<?= (int)$item['id_prod'] ?>">
                                    <button type="submit" name="btnEliminarItem" value="Eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem; text-align: right;">
                <p>Subtotal: <strong>S/ <?= number_format($subtotalBase, 2) ?></strong> &nbsp;|&nbsp; IGV (18%): <strong>S/ <?= number_format($igv, 2) ?></strong> &nbsp;|&nbsp; Total General: <strong>S/ <?= number_format($totalGeneral, 2) ?></strong></p>
            </div>

            <form action="getVenta.php" method="POST" class="form-stack" style="margin-top: 1rem;">
                <div class="form-group">
                    <label for="tipoComprobante">Tipo de Comprobante</label>
                    <select id="tipoComprobante" name="tipoComprobante">
                        <option value="Boleta" <?= $tipoComprobante === 'Boleta' ? 'selected' : '' ?>>Boleta</option>
                        <option value="Factura" <?= $tipoComprobante === 'Factura' ? 'selected' : '' ?>>Factura</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="Cancelar" class="btn btn-outline">Cancelar</button>
                    <button type="submit" name="btnProcesarVenta" value="<?= htmlspecialchars($this->btnProcesarVenta, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnProcesarVenta, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
