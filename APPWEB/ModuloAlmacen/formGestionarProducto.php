<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarProducto extends pantalla
{
    private array $listadoProductos = [];
    private string $txtBuscador = '';
    private string $btnBuscar = 'Buscar';
    private string $btnNuevoProducto = 'Nuevo Producto';
    private string $btnEditarProducto = 'Editar Producto';
    private string $btnDarBajaProducto = 'Dar de Baja Producto';

    public function formGestionarProductoShow(array $listadoProductos, string $textoBusqueda = ''): void
    {
        $this->listadoProductos = $listadoProductos;
        $this->txtBuscador = $textoBusqueda;

        $this->cabeceraShow('Gestión de Productos');
        $this->menuShow();
        ?>
        <section class="card page-header-card">
            <div>
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Gestión de Productos</h1>
                <p>Administre el catálogo de productos terminados, precios de venta y umbrales de stock mínimo.</p>
            </div>
            <form action="getProducto.php" method="POST">
                <button type="submit" name="btnNuevoProducto" value="<?= htmlspecialchars($this->btnNuevoProducto, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnNuevoProducto, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
        </section>

        <section class="card">
            <form action="getProducto.php" method="POST" class="search-bar">
                <input
                    type="text"
                    name="txtBuscador"
                    value="<?= htmlspecialchars($this->txtBuscador, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar por nombre del producto o categoría..."
                >
                <button type="submit" name="btnBuscar" value="<?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php if ($this->txtBuscador !== ''): ?>
                    <a href="indexGestionarProducto.php" class="btn btn-outline">Ver Todos</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Unidad</th>
                            <th>Precio Venta</th>
                            <th>Stock Físico</th>
                            <th>Stock Mín.</th>
                            <th>Estado Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($this->listadoProductos)): ?>
                        <tr>
                            <td colspan="9" class="empty-cell">No se encontraron productos de limpieza activos.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($this->listadoProductos as $p): ?>
                            <?php $critico = ($p['estado_stock'] ?? '') === 'Crítico'; ?>
                            <tr class="<?= $critico ? 'row-critical' : '' ?>">
                                <td><?= (int)$p['id_prod'] ?></td>
                                <td><strong><?= htmlspecialchars((string)$p['nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string)$p['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$p['unidad'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>S/ <?= number_format((float)$p['precio_venta'], 2) ?></td>
                                <td><?= number_format((float)$p['stock_fisico'], 2) ?></td>
                                <td><?= number_format((float)$p['stock_minimo'], 2) ?></td>
                                <td>
                                    <span class="status-pill <?= $critico ? 'status-critical' : 'status-normal' ?>">
                                        <?= htmlspecialchars((string)$p['estado_stock'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <form action="getProducto.php" method="POST" class="inline-form">
                                        <input type="hidden" name="id_prod" value="<?= (int)$p['id_prod'] ?>">
                                        <button type="submit" name="btnEditarProducto" value="<?= htmlspecialchars($this->btnEditarProducto, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline">
                                            <?= htmlspecialchars($this->btnEditarProducto, ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    </form>
                                    <form action="getProducto.php" method="POST" class="inline-form">
                                        <input type="hidden" name="id_prod" value="<?= (int)$p['id_prod'] ?>">
                                        <button type="submit" name="btnDarBajaProducto" value="<?= htmlspecialchars($this->btnDarBajaProducto, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-danger-outline">
                                            <?= htmlspecialchars($this->btnDarBajaProducto, ENT_QUOTES, 'UTF-8') ?>
                                        </button>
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
