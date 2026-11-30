<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formEditarProveedor extends pantalla
{
    private array $datosProveedor = [];
    private string $btnGuardarCambios = 'Guardar Cambios';
    private string $btnCancelar = 'Cancelar';

    public function formEditarProveedorShow(array $datosProveedor): void
    {
        $this->datosProveedor = $datosProveedor;

        $this->cabeceraShow('Editar Proveedor');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén</span>
                <h1>Editar Datos del Proveedor</h1>
                <p>El RUC es sólo lectura; actualice la razón social y los datos de contacto.</p>
            </div>
            <form action="getProveedor.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_prov" value="<?= (int)$this->datosProveedor['id_prov'] ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="razon_social">Razón Social</label>
                        <input type="text" id="razon_social" name="razon_social" value="<?= htmlspecialchars((string)$this->datosProveedor['razon_social'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="ruc">RUC</label>
                        <input type="text" id="ruc" value="<?= htmlspecialchars((string)$this->datosProveedor['ruc'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars((string)($this->datosProveedor['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars((string)($this->datosProveedor['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars((string)($this->datosProveedor['direccion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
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
