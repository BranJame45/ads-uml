<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAgregarUsuario extends pantalla
{
    private string $txtDNI = '';
    private string $txtNombreCompleto = '';
    private string $txtUsername = '';
    private string $txtPassword = '';
    private array $chkRoles = [
        1 => 'Administrador',
        2 => 'Vendedor',
        3 => 'Encargado de Almacén',
    ];
    private string $btnGuardarNuevo = 'Guardar Nuevo';
    private string $btnCancelar = 'Cancelar';

    public function formAgregarUsuarioShow(): void
    {
        $this->cabeceraShow('Nuevo Usuario');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Registrar Nuevo Usuario</h1>
                <p>Complete los datos y asigne al menos un rol en el sistema.</p>
            </div>
            <form action="getUsuario.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="documento">DNI</label>
                        <input type="text" id="documento" name="documento" maxlength="8" value="<?= htmlspecialchars($this->txtDNI, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. 74561234">
                    </div>
                    <div class="form-group">
                        <label for="username">Nombre de Usuario</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($this->txtUsername, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. juan.perez">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nombre_completo">Nombre Completo</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" value="<?= htmlspecialchars($this->txtNombreCompleto, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nombres y apellidos">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" value="<?= htmlspecialchars($this->txtPassword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ingrese una contraseña">
                </div>

                <div class="form-group">
                    <label>Roles asignados</label>
                    <div class="checkbox-group">
                        <?php foreach ($this->chkRoles as $idRol => $nombreRol): ?>
                        <label class="checkbox-item">
                            <input type="checkbox" name="roles[]" value="<?= (int)$idRol ?>">
                            <span><?= htmlspecialchars($nombreRol, ENT_QUOTES, 'UTF-8') ?></span>
                        </label>
                        <?php endforeach; ?>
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
