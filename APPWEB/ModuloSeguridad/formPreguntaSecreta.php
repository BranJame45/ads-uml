<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formPreguntaSecreta extends pantalla
{
    private string $lblPreguntaSecreta = '';
    private string $txtRespuestaSecreta = '';
    private string $btnVerificarRespuesta = 'Verificar Respuesta';
    private string $btnCancelar = 'Cancelar';

    public function formPreguntaSecretaShow(string $pregunta_secreta): void
    {
        $this->lblPreguntaSecreta = $pregunta_secreta;
        $this->cabeceraShow('Pregunta Secreta');
        ?>
    <main class="main-centered">
        <section class="card login-card">
            <div class="card-header">
                <span class="eyebrow">Módulo Seguridad</span>
                <h1>Verificar Identidad</h1>
                <p>Paso 2 de 3: Responda su pregunta secreta registrada.</p>
            </div>
            <form action="getRecuperarClave.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label>Pregunta Secreta</label>
                    <input type="text" value="<?= htmlspecialchars($this->lblPreguntaSecreta, ENT_QUOTES, 'UTF-8') ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="respuesta_secreta">Respuesta Secreta</label>
                    <input type="text" id="respuesta_secreta" name="respuesta_secreta" value="<?= htmlspecialchars($this->txtRespuestaSecreta, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ingrese su respuesta" autofocus>
                </div>

                <div class="form-actions">
                    <button type="submit" name="btnCancelar" value="<?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline">
                        <?= htmlspecialchars($this->btnCancelar, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                    <button type="submit" name="btnVerificarRespuesta" value="<?= htmlspecialchars($this->btnVerificarRespuesta, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
                        <?= htmlspecialchars($this->btnVerificarRespuesta, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                </div>
            </form>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
