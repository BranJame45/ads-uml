<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formSeleccionCliente extends pantalla
{
    private array $datosCliente = [];
    private string $txtBuscarCliente = '';
    private string $btnBuscarCliente = 'Buscar Cliente';
    private string $btnCompletarReserva = 'Completar Reserva Existente';
    private string $btnIniciarNuevaVenta = 'Iniciar Nueva Venta';

    public function formSeleccionClienteShow(array $datosCliente = []): void
    {
        $this->datosCliente = $datosCliente;
        $idCliente = (int)($this->datosCliente['id_cliente'] ?? 0);
        $lblNombre = $idCliente > 0 ? (string)$this->datosCliente['nombre'] : 'Sin cliente seleccionado (Público General)';
        $lblDocumento = $idCliente > 0 ? ((string)$this->datosCliente['tipo_documento'] . ': ' . (string)$this->datosCliente['documento']) : '—';

        $this->cabeceraShow('Selección de Cliente');
        $this->menuShow();
        ?>
        <section class="card">
            <div class="card-header">
                <span class="eyebrow">Módulo Ventas &mdash; POS</span>
                <h1>Selección de Cliente</h1>
                <p>Busque un cliente por DNI/RUC o nombre, o inicie una venta directa a Público General.</p>
            </div>

            <form action="getVenta.php" method="POST" class="search-bar" autocomplete="off">
                <input
                    type="text"
                    name="txtBuscarCliente"
                    value="<?= htmlspecialchars($this->txtBuscarCliente, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Buscar cliente por DNI, RUC o nombre..."
                >
                <button type="submit" name="btnBuscarCliente" value="<?= htmlspecialchars($this->btnBuscarCliente, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                    <?= htmlspecialchars($this->btnBuscarCliente, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>

            <div class="card" style="margin: 1rem 0; background: #fafaf5;">
                <strong>Cliente Seleccionado:</strong> <?= htmlspecialchars($lblNombre, ENT_QUOTES, 'UTF-8') ?><br>
                <small>Documento: <?= htmlspecialchars($lblDocumento, ENT_QUOTES, 'UTF-8') ?></small>
            </div>

            <div class="form-actions">
                <form action="getVenta.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_cliente" value="<?= $idCliente ?>">
                    <button type="submit" name="btnCompletarReserva" value="<?= htmlspecialchars($this->btnCompletarReserva, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCompletarReserva, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>

                <form action="getVenta.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id_cliente" value="<?= $idCliente ?>">
                    <button type="submit" name="btnIniciarNuevaVenta" value="<?= htmlspecialchars($this->btnIniciarNuevaVenta, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnIniciarNuevaVenta, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </form>
            </div>
        </section>
<?php
        $this->pieShow();
    }
}
