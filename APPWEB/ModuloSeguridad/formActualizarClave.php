<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formActualizarClave extends pantalla
{
    private string $txtClaveActual = '';
    private string $txtClaveNueva = '';
    private string $btnGuardar = 'Guardar';
    private string $btnCancelar = 'Cancelar';

    public function formActualizarClaveShow(): void
    {
        $this->cabeceraShow('Actualizar Clave');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Actualizar Contraseña</h1>
                <p>Ingrese su contraseña actual y defina una nueva contraseña de al menos 8 caracteres.</p>
            </div>
            <form action="getActualizarClave.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="claveActual">Contraseña Actual</label>
                    <input type="password" id="claveActual" name="claveActual" value="<?= htmlspecialchars($this->txtClaveActual, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ingrese su contraseña actual">
                </div>

                <div class="form-group">
                    <label for="claveNueva">Nueva Contraseña</label>
                    <input type="password" id="claveNueva" name="claveNueva" value="<?= htmlspecialchars($this->txtClaveNueva, ENT_QUOTES, 'UTF-8') ?>" placeholder="Mínimo 8 caracteres">
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnGuardar" value="<?= htmlspecialchars($this->btnGuardar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnGuardar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
