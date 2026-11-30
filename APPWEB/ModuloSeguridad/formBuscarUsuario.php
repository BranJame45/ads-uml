<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formBuscarUsuario extends pantalla
{
    private string $txtUsername = '';
    private string $btnBuscarUsuario = 'Continuar';
    private string $btnCancelar = 'Cancelar';

    public function formBuscarUsuarioShow(): void
    {
        $this->cabeceraShow('Recuperar Clave');
        ?>
    <main class="main-centered">
        <section class="card login-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Recuperar Contraseña</h1>
                <p>Paso 1 de 3: Ingrese su nombre de usuario para validar su cuenta.</p>
            </div>
            <form action="getRecuperarClave.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($this->txtUsername, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. admin" autofocus>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnBuscarUsuario" value="<?= htmlspecialchars($this->btnBuscarUsuario, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnBuscarUsuario, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
