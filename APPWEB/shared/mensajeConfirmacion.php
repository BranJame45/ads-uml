<?php

require_once __DIR__ . '/pantalla.php';

class mensajeConfirmacion extends pantalla
{
    private string $lblPregunta = '';
    private string $btnSi = 'Aceptar';
    private string $btnNo = 'Cancelar';

    public function mensajeConfirmacionShow(
        string $descripcion,
        int $id_prod = 0,
        string $actionUrl = 'getProducto.php'
    ): void {
        $this->lblPregunta = $descripcion;

        $this->cabeceraShow('Confirmación');
        ?>
    <main class="main-centered">
        <section class="card message-card confirm-card">
            <div class="message-icon">?</div>
            <h2>Confirmación</h2>
            <p><?= htmlspecialchars($this->lblPregunta, ENT_QUOTES, 'UTF-8') ?></p>
            <form action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>" method="POST" class="confirm-actions">
                <input type="hidden" name="id_prod" value="<?= $id_prod ?>">
                <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnNo, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                    <?= htmlspecialchars($this->btnNo, ENT_QUOTES, 'UTF-8') ?>
                </button>
                <button type="submit" name="btnAceptar" value="<?= htmlspecialchars($this->btnSi, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                    <?= htmlspecialchars($this->btnSi, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
