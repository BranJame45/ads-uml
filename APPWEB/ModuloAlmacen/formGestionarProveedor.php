<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarProveedor extends pantalla
{
    private array $listadoProveedores = [];
    private string $txtBuscador = '';
    private string $btnBuscar = 'Buscar';
    private string $btnNuevoProveedor = '+ Nuevo Proveedor';

    public function formGestionarProveedorShow(array $listadoProveedores, string $textoBusqueda = ''): void
    {
        $this->listadoProveedores = $listadoProveedores;
        $this->txtBuscador = $textoBusqueda;

        $this->cabeceraShow('Gestión de Proveedores');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Almacén</span>
                    <h1>Gestión de Proveedores</h1>
                </div>
                <form action="getProveedor.php" method="POST">
                    <button type="submit" name="btnNuevoProveedor" value="<?= htmlspecialchars($this->btnNuevoProveedor, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnNuevoProveedor, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <form action="getProveedor.php" method="POST" class="search-bar">
                <input
                    type="text"
                    name="txtBuscador"
                    value="<?= htmlspecialchars($this->txtBuscador, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar por razón social o RUC..."
                >
                <button type="submit" name="btnBuscar" value="<?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php if ($this->txtBuscador !== ''): ?>
                    <a href="indexGestionarProveedor.php" class="btn btn-outline">Ver todos</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Razón Social</th>
                            <th>RUC</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoProveedores)): ?>
                        <tr>
                            <td colspan="5" class="empty-state">No hay proveedores activos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoProveedores as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$p['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars((string)$p['ruc'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string)($p['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($p['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="row-actions">
                                        <form action="getProveedor.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_prov" value="<?= (int)$p['id_prov'] ?>">
                                            <button type="submit" name="btnEditarProveedor" value="Editar" class="btn btn-sm btn-outline">Editar</button>
                                        </form>
                                        <form action="getProveedor.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_prov" value="<?= (int)$p['id_prov'] ?>">
                                            <button type="submit" name="btnEliminarProveedor" value="Eliminar" class="btn btn-sm btn-danger">Eliminar</button>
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
