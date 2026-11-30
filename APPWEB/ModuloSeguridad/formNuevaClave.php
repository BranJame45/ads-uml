<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formNuevaClave extends pantalla
{
    private string $txtClaveNueva = '';
    private string $btnGuardarClave = 'Guardar Clave';
    private string $btnCancelar = 'Cancelar';

    public function formNuevaClaveShow(): void
    {
        $this->cabeceraShow('Nueva Clave');
        ?>
    <main class="main-centered">
        <section class="card login-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Establecer Nueva Contraseña</h1>
                <p>Paso 3 de 3: Ingrese su nueva contraseña (mínimo 8 caracteres).</p>
            </div>
            <form action="getRecuperarClave.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="claveNueva">Nueva Contraseña</label>
                    <input type="password" id="claveNueva" name="claveNueva" value="<?= htmlspecialchars($this->txtClaveNueva, ENT_QUOTES, 'UTF-8') ?>" placeholder="Mínimo 8 caracteres" autofocus>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnGuardarClave" value="<?= htmlspecialchars($this->btnGuardarClave, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnGuardarClave, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
