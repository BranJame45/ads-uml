<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarCliente extends pantalla
{
    private array $listadoClientes = [];
    private string $txtBuscador = '';
    private string $btnBuscar = 'Buscar';
    private string $btnNuevoCliente = '+ Nuevo Cliente';

    public function formGestionarClienteShow(array $listadoClientes, string $textoBusqueda = ''): void
    {
        $this->listadoClientes = $listadoClientes;
        $this->txtBuscador = $textoBusqueda;

        $this->cabeceraShow('Gestión de Clientes');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="toolbar">
                <div>
                    <span class="eyebrow">Módulo Ventas</span>
                    <h1>Gestión de Clientes</h1>
                </div>
                <form action="getCliente.php" method="POST">
                    <button type="submit" name="btnNuevoCliente" value="<?= htmlspecialchars($this->btnNuevoCliente, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnNuevoCliente, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>

            <form action="getCliente.php" method="POST" class="search-bar">
                <input
                    type="text"
                    name="txtBuscador"
                    value="<?= htmlspecialchars($this->txtBuscador, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar por documento o nombre..."
                >
                <button type="submit" name="btnBuscar" value="<?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php if ($this->txtBuscador !== ''): ?>
                    <a href="indexGestionarCliente.php" class="btn btn-outline">Ver todos</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Nombre / Razón Social</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($this->listadoClientes)): ?>
                        <tr>
                            <td colspan="6" class="empty-state">No hay clientes registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($this->listadoClientes as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$c['tipo_documento'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars((string)$c['documento'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars((string)$c['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($c['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($c['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="row-actions">
                                        <form action="getCliente.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_cliente" value="<?= (int)$c['id_cliente'] ?>">
                                            <button type="submit" name="btnEditarCliente" value="Editar" class="btn btn-sm btn-outline">Editar</button>
                                        </form>
                                        <form action="getCliente.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_cliente" value="<?= (int)$c['id_cliente'] ?>">
                                            <button type="submit" name="btnEliminarCliente" value="Eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                        <form action="getCliente.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="id_cliente" value="<?= (int)$c['id_cliente'] ?>">
                                            <button type="submit" name="btnHistorialCliente" value="Historial" class="btn btn-sm btn-secondary">Historial</button>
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
