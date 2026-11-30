<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAgregarProveedor extends pantalla
{
    private string $txtRazonSocial = '';
    private string $txtRUC = '';
    private string $txtTelefono = '';
    private string $txtCorreo = '';
    private string $txtDireccion = '';
    private string $btnGuardarNuevo = 'Guardar Nuevo';
    private string $btnCancelar = 'Cancelar';

    public function formAgregarProveedorShow(): void
    {
        $this->cabeceraShow('Nuevo Proveedor');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Registrar Nuevo Proveedor</h1>
                <p>Todos los campos son obligatorios. El RUC (11 dígitos) es el identificador único del proveedor.</p>
            </div>
            <form action="getProveedor.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="razon_social">Razón Social</label>
                        <input type="text" id="razon_social" name="razon_social" value="<?= htmlspecialchars($this->txtRazonSocial, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. Química Industrial S.A.C.">
                    </div>
                    <div class="form-group">
                        <label for="ruc">RUC</label>
                        <input type="text" id="ruc" name="ruc" maxlength="11" value="<?= htmlspecialchars($this->txtRUC, ENT_QUOTES, 'UTF-8') ?>" placeholder="11 dígitos">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($this->txtTelefono, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. 987654321">
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($this->txtCorreo, ENT_QUOTES, 'UTF-8') ?>" placeholder="ventas@proveedor.pe">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($this->txtDireccion, ENT_QUOTES, 'UTF-8') ?>" placeholder="Dirección fiscal">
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
