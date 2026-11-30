<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formAnularMovimiento extends pantalla
{
    private array $datosAnulacion = [];
    private string $btnConfirmarAnulacion = 'Confirmar Anulación';
    private string $btnCancelar = 'Cancelar';

    public function formAnularMovimientoShow(array $datosAnulacion): void
    {
        $this->datosAnulacion = $datosAnulacion;

        $this->cabeceraShow('Anular Movimiento');
        $this->menuShow();
        ?>
        <section class="card form-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Almacén &mdash; Anulación</span>
                <h1>Anular Movimiento #<?= (int)$this->datosAnulacion['id_movimiento'] ?></h1>
                <p>
                    Ítem: <strong><?= htmlspecialchars((string)$this->datosAnulacion['item'], ENT_QUOTES, 'UTF-8') ?></strong>
                    &nbsp;|&nbsp; Tipo: <strong><?= htmlspecialchars((string)$this->datosAnulacion['tipo_movimiento'], ENT_QUOTES, 'UTF-8') ?></strong>
                    &nbsp;|&nbsp; Cantidad: <strong><?= number_format((float)$this->datosAnulacion['cantidad'], 2) ?></strong>
                </p>
                <small>Al confirmar, se revertirá automáticamente el efecto sobre el stock físico del ítem.</small>
            </div>

            <form action="getMovimiento.php" method="POST" class="form-stack" autocomplete="off">
                <input type="hidden" name="id_movimiento" value="<?= (int)$this->datosAnulacion['id_movimiento'] ?>">

                <div class="form-group">
                    <label for="motivo_anulacion">Motivo de la Anulación</label>
                    <textarea id="motivo_anulacion" name="motivo_anulacion" rows="3" placeholder="Ingrese el motivo detallado de la anulación..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnConfirmarAnulacion" value="<?= htmlspecialchars($this->btnConfirmarAnulacion, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-danger">
                        <?= htmlspecialchars($this->btnConfirmarAnulacion, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
<?php
        $this->pieShow();
    }
}
