<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAgregarCliente extends pantalla
{
    private string $cboTipoDocumento = 'DNI';
    private string $txtDocumento = '';
    private string $txtNombre = '';
    private string $txtTelefono = '';
    private string $txtCorreo = '';
    private string $txtDireccion = '';
    private string $btnGuardarNuevo = 'Guardar Nuevo';
    private string $btnCancelar = 'Cancelar';

    public function formAgregarClienteShow(): void
    {
        $this->cabeceraShow('Nuevo Cliente');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas</span>
                <h1>Registrar Nuevo Cliente</h1>
                <p>Complete el tipo y número de documento (8 dígitos DNI / 11 dígitos RUC) y los datos de contacto.</p>
            </div>
            <form action="getCliente.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tipo_documento">Tipo de Documento</label>
                        <select id="tipo_documento" name="tipo_documento">
                            <option value="DNI" <?= $this->cboTipoDocumento === 'DNI' ? 'selected' : '' ?>>DNI</option>
                            <option value="RUC" <?= $this->cboTipoDocumento === 'RUC' ? 'selected' : '' ?>>RUC</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="documento">Número de Documento</label>
                        <input type="text" id="documento" name="documento" maxlength="11" value="<?= htmlspecialchars($this->txtDocumento, ENT_QUOTES, 'UTF-8') ?>" placeholder="8 dígitos (DNI) o 11 dígitos (RUC)">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre / Razón Social</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($this->txtNombre, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nombre completo o razón social">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($this->txtTelefono, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ej. 987654321">
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($this->txtCorreo, ENT_QUOTES, 'UTF-8') ?>" placeholder="cliente@correo.com">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($this->txtDireccion, ENT_QUOTES, 'UTF-8') ?>" placeholder="Dirección fiscal o de entrega">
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
