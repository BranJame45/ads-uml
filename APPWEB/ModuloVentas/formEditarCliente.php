<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formEditarCliente extends pantalla
{
    private array $datosCliente = [];
    private string $btnGuardarCambios = 'Guardar Cambios';
    private string $btnCancelar = 'Cancelar';

    public function formEditarClienteShow(array $datosCliente): void
    {
        $this->datosCliente = $datosCliente;

        $this->cabeceraShow('Editar Cliente');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas</span>
                <h1>Editar Datos del Cliente</h1>
                <p>El documento es único e inmutable; actualice los datos de contacto.</p>
            </div>
            <form action="getCliente.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_cliente" value="<?= (int)$this->datosCliente['id_cliente'] ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="tipo_documento">Tipo de Documento</label>
                        <input type="text" id="tipo_documento" value="<?= htmlspecialchars((string)$this->datosCliente['tipo_documento'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="documento">Número de Documento</label>
                        <input type="text" id="documento" value="<?= htmlspecialchars((string)$this->datosCliente['documento'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre / Razón Social</label>
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars((string)$this->datosCliente['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars((string)($this->datosCliente['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars((string)($this->datosCliente['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars((string)($this->datosCliente['direccion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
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
