<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formEditarUsuario extends pantalla
{
    private string $lblDNI = '';
    private string $txtNombreCompleto = '';
    private string $txtUsername = '';
    private string $txtPassword = '';
    private array $chkRoles = [
        1 => 'Administrador',
        2 => 'Vendedor',
        3 => 'Encargado de Almacén',
    ];
    private string $btnGuardarCambios = 'Guardar Cambios';
    private string $btnCancelar = 'Cancelar';

    public function formEditarUsuarioShow(array $datosUsuario): void
    {
        $idUsu = (int)($datosUsuario['id_usu'] ?? 0);
        $this->lblDNI = (string)($datosUsuario['documento'] ?? '');
        $this->txtNombreCompleto = (string)($datosUsuario['nombre_completo'] ?? '');
        $this->txtUsername = (string)($datosUsuario['username'] ?? '');
        $rolesActuales = $datosUsuario['roles'] ?? [];

        $this->cabeceraShow('Editar Usuario');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Editar Usuario</h1>
                <p>El DNI es el identificador y se mantiene en solo lectura. Deje la contraseña vacía para conservar la actual.</p>
            </div>
            <form action="getUsuario.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_usu" value="<?= $idUsu ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="documento">DNI (Solo lectura)</label>
                        <input type="text" id="documento" value="<?= htmlspecialchars($this->lblDNI, ENT_QUOTES, 'UTF-8') ?>" readonly class="input-readonly">
                    </div>
                    <div class="form-group">
                        <label for="username">Nombre de Usuario</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($this->txtUsername, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nombre_completo">Nombre Completo</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" value="<?= htmlspecialchars($this->txtNombreCompleto, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-group">
                    <label for="password">Nueva Contraseña (opcional)</label>
                    <input type="password" id="password" name="password" value="<?= htmlspecialchars($this->txtPassword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Dejar en blanco para mantener la actual">
                </div>

                <div class="form-group">
                    <label>Roles asignados</label>
                    <div class="checkbox-group">
                        <?php foreach ($this->chkRoles as $idRol => $nombreRol): ?>
                        <label class="checkbox-item">
                            <input type="checkbox" name="roles[]" value="<?= (int)$idRol ?>" <?= in_array((int)$idRol, $rolesActuales, true) ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($nombreRol, ENT_QUOTES, 'UTF-8') ?></span>
                        </label>
                        <?php endforeach; ?>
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
