<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formGestionarUsuario extends pantalla
{
    private array $listadoUsuarios = [];
    private string $txtBuscador = '';
    private string $btnBuscar = 'Buscar';
    private string $btnNuevoUsuario = 'Nuevo Usuario';
    private string $btnEditarUsuario = 'Editar Usuario';
    private string $btnCambiarEstado = 'Cambiar Estado';

    public function formGestionarUsuarioShow(array $listadoUsuarios, string $textoBusqueda = ''): void
    {
        $this->listadoUsuarios = $listadoUsuarios;
        $this->txtBuscador = $textoBusqueda;

        $this->cabeceraShow('Gestión de Usuarios');
        $this->menuShow();
        ?>
        <section class="card page-header-card">
            <div>
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Gestión de Usuarios</h1>
                <p>Administre las cuentas, roles y estados de acceso del personal.</p>
            </div>
            <form action="getUsuario.php" method="POST">
                <button type="submit" name="btnNuevoUsuario" value="<?= htmlspecialchars($this->btnNuevoUsuario, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnNuevoUsuario, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
        </section>

        <section class="card">
            <form action="getUsuario.php" method="POST" class="search-bar">
                <input
                    type="text"
                    name="txtBuscador"
                    value="<?= htmlspecialchars($this->txtBuscador, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar por DNI, nombre completo o rol..."
                >
                <button type="submit" name="btnBuscar" value="<?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnBuscar, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <?php if ($this->txtBuscador !== ''): ?>
                    <a href="indexGestionarUsuario.php" class="btn btn-outline">Ver Todos</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DNI</th>
                            <th>Nombre Completo</th>
                            <th>Usuario</th>
                            <th>Roles</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($this->listadoUsuarios)): ?>
                        <tr>
                            <td colspan="7" class="empty-cell">No se encontraron usuarios registrados.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($this->listadoUsuarios as $u): ?>
                            <?php $activo = ($u['estado'] ?? '') === 'Activo'; ?>
                            <tr>
                                <td><?= (int)$u['id_usu'] ?></td>
                                <td><?= htmlspecialchars((string)$u['documento'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$u['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>@<?= htmlspecialchars((string)$u['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($u['roles'] ?? 'Sin rol'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="status-pill <?= $activo ? 'status-active' : 'status-inactive' ?>">
                                        <?= htmlspecialchars((string)$u['estado'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <form action="getUsuario.php" method="POST" class="inline-form">
                                        <input type="hidden" name="id_usu" value="<?= (int)$u['id_usu'] ?>">
                                        <button type="submit" name="btnEditarUsuario" value="<?= htmlspecialchars($this->btnEditarUsuario, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline">
                                            <?= htmlspecialchars($this->btnEditarUsuario, ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    </form>
                                    <form action="getUsuario.php" method="POST" class="inline-form">
                                        <input type="hidden" name="id_usu" value="<?= (int)$u['id_usu'] ?>">
                                        <button type="submit" name="btnCambiarEstado" value="<?= htmlspecialchars($this->btnCambiarEstado, ENT_QUOTES, 'UTF-8') ?>" title="<?= $activo ? 'Deshabilitar usuario' : 'Habilitar usuario' ?>" class="btn btn-sm <?= $activo ? 'btn-danger-outline' : 'btn-success-outline' ?>">
                                            <?= htmlspecialchars($this->btnCambiarEstado, ENT_QUOTES, 'UTF-8') ?>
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
