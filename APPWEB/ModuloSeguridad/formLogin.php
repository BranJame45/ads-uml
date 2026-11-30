<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formLogin extends pantalla
{
    private string $txtUsername = '';
    private string $txtPassword = '';
    private string $btnIngresar = 'Ingresar';

    public function formLoginShow(): void
    {
        $this->cabeceraShow('Iniciar Sesión');
        ?>
    <main class="main-centered">
        <section class="card login-card">
            <div class="card-header">
                <h1>Iniciar Sesión</h1>
                <p>Ingrese sus credenciales para acceder al sistema CARTOLIMP.</p>
            </div>
            <form action="getAutenticar.php" method="POST" class="form-stack" autocomplete="off">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($this->txtUsername, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Ej. admin"
                        autofocus
                    >
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        value="<?= htmlspecialchars($this->txtPassword, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Ingrese su contraseña"
                    >
                </div>
                <button type="submit" name="btnIngresar" value="<?= htmlspecialchars($this->btnIngresar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-block">
                    <?= htmlspecialchars($this->btnIngresar, ENT_QUOTES, 'UTF-8') ?>
                </button>
            </form>
            <div style="margin-top: 1rem; text-align: center;">
                <a href="indexRecuperarClave.php" class="nav-link">¿Olvidaste tu contraseña?</a>
            </div>
        </section>
    </main>
<?php
        $this->pieShow();
    }
}
