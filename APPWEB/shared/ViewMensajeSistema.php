<?php

require_once __DIR__ . '/pantalla.php';

class ViewMensajeSistema extends pantalla
{
    private string $lblTitulo = '';
    private string $lblDescripcion = '';
    private string $btnAceptar = 'Aceptar';

    public function viewMensajeSistemaShow(string $tipo, string $descripcion, string $link): void
    {
        $this->lblTitulo = $tipo;
        $this->lblDescripcion = $descripcion;
        $esExito = mb_strtolower($tipo, 'UTF-8') === 'éxito' || mb_strtolower($tipo, 'UTF-8') === 'exito';
        $claseEstado = $esExito ? 'alert-success' : 'alert-error';

        $this->cabeceraShow($this->lblTitulo);
        ?>
    <main class="main-centered">
        <section class="card message-card <?= $claseEstado ?>">
            <div class="message-icon"><?= $esExito ? '&#10003;' : '!' ?></div>
            <h2><?= htmlspecialchars($this->lblTitulo, ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($this->lblDescripcion, ENT_QUOTES, 'UTF-8') ?></p>
            <a href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                <?= htmlspecialchars($this->btnAceptar, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
