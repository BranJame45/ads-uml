<?php

require_once __DIR__ . '/../shared/pantalla.php';

class formPanelPrincipal extends pantalla
{
    private array $datosUsuario = [];
    private array $listadoRoles = [];

    public function formPanelPrincipalShow(array $datosUsuario, array $listadoRoles): void
    {
        $this->datosUsuario = $datosUsuario;
        $this->listadoRoles = $listadoRoles;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['usuario'] = $this->datosUsuario;
        $_SESSION['roles'] = $this->listadoRoles;

        $nombre = htmlspecialchars($this->datosUsuario['nombre_completo'] ?? '', ENT_QUOTES, 'UTF-8');
        $username = htmlspecialchars($this->datosUsuario['username'] ?? '', ENT_QUOTES, 'UTF-8');

        $this->cabeceraShow('Panel Principal');
        $this->menuShow();
        ?>
        <section class="welcome-banner card">
            <div>
                <span class="eyebrow">Bienvenido al sistema</span>
                <h1>Hola, <?= $nombre ?></h1>
                <p>Usuario autenticado: <strong>@<?= $username ?></strong></p>
            </div>
            <div class="roles-list">
                <?php foreach ($this->listadoRoles as $rol): ?>
                    <span class="role-badge"><?= htmlspecialchars($rol['nombre_rol'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="grid-cards">
            <article class="card module-card">
                <h3>Módulo Seguridad</h3>
                <p>Gestión de usuarios, roles, credenciales y control de acceso por estado.</p>
                <span class="tag">Administrador</span>
            </article>
            <article class="card module-card">
                <h3>Módulo Ventas</h3>
                <p>Gestión de clientes, ventas totales/reservas y atención de reclamos.</p>
                <span class="tag">Vendedor</span>
            </article>
            <article class="card module-card">
                <h3>Módulo Almacén</h3>
                <p>Proveedores, insumos químicos, productos de limpieza, ingresos, producción y kardex.</p>
                <span class="tag">Encargado de Almacén</span>
            </article>
        </section>
<?php
        $this->pieShow();
    }
}
