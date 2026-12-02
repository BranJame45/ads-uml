<?php

class pantalla
{
    public function cabeceraShow(string $titulo): void
    {
        $tituloEsc = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloEsc ?> - CARTOLIMP</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            <span class="brand-badge">CL</span>
            <div>
                <strong>CARTOLIMP</strong>
                <small>Sistema de Gestión Comercial e Inventario</small>
            </div>
        </div>
        <span class="page-pill"><?= $tituloEsc ?></span>
    </div>
</header>
<div class="app-shell">
<?php
    }

    public function menuShow(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $usuarioNombre = $_SESSION['usuario']['nombre_completo'] ?? 'Usuario';
        $roles = array_map(
            static fn(array $r): string => mb_strtolower($r['nombre_rol'] ?? '', 'UTF-8'),
            $_SESSION['roles'] ?? []
        );
        $esAdmin = in_array('administrador', $roles, true);
        $esVendedor = in_array('vendedor', $roles, true) || $esAdmin;
        $esAlmacen = in_array('encargado de almacén', $roles, true)
            || in_array('encargado de almacen', $roles, true)
            || in_array('almacen', $roles, true)
            || $esAdmin;
        $scriptActual = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
        $esActivo = static function (array $scripts) use ($scriptActual): string {
            return in_array($scriptActual, $scripts, true) ? ' active' : '';
        };
        ?>
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="avatar"><?= htmlspecialchars(mb_substr($usuarioNombre, 0, 1, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($usuarioNombre, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-role">Sesión activa</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">General</div>
            <a href="../ModuloSeguridad/indexAutenticarUsuario.php" class="nav-link<?= $esActivo(['indexAutenticarUsuario.php', 'getAutenticar.php']) ?>">Panel Principal</a>
            <a href="../ModuloSeguridad/indexActualizarClave.php" class="nav-link<?= $esActivo(['indexActualizarClave.php', 'getActualizarClave.php']) ?>">Actualizar Clave</a>

            <?php if ($esAdmin): ?>
            <div class="nav-section">Módulo Seguridad</div>
            <a href="../ModuloSeguridad/indexGestionarUsuario.php" class="nav-link<?= $esActivo(['indexGestionarUsuario.php', 'getUsuario.php']) ?>">Gestionar Usuarios</a>
            <?php endif; ?>

            <?php if ($esVendedor): ?>
            <div class="nav-section">Módulo Ventas</div>
            <a href="../ModuloVentas/indexGestionarCliente.php" class="nav-link<?= $esActivo(['indexGestionarCliente.php', 'getCliente.php']) ?>">Gestionar Clientes</a>
            <a href="../ModuloVentas/indexRegistrarVenta.php" class="nav-link<?= $esActivo(['indexRegistrarVenta.php', 'getVenta.php']) ?>">Registrar Venta</a>
            <a href="../ModuloVentas/indexAtenderReclamo.php" class="nav-link<?= $esActivo(['indexAtenderReclamo.php', 'getReclamo.php']) ?>">Atender Reclamo</a>
            <?php endif; ?>

            <?php if ($esAlmacen): ?>
            <div class="nav-section">Módulo Almacén</div>
            <a href="../ModuloAlmacen/indexGestionarProveedor.php" class="nav-link<?= $esActivo(['indexGestionarProveedor.php', 'getProveedor.php']) ?>">Gestionar Proveedores</a>
            <a href="../ModuloAlmacen/indexGestionarInsumo.php" class="nav-link<?= $esActivo(['indexGestionarInsumo.php', 'getInsumo.php']) ?>">Gestionar Insumos</a>
            <a href="../ModuloAlmacen/indexGestionarProducto.php" class="nav-link<?= $esActivo(['indexGestionarProducto.php', 'getProducto.php']) ?>">Gestionar Productos</a>
            <a href="../ModuloAlmacen/indexRegistrarIngreso.php" class="nav-link<?= $esActivo(['indexRegistrarIngreso.php', 'getIngreso.php']) ?>">Ingreso de Mercancía</a>
            <a href="../ModuloAlmacen/indexRegistrarProduccion.php" class="nav-link<?= $esActivo(['indexRegistrarProduccion.php', 'getProduccion.php']) ?>">Registrar Producción</a>
            <a href="../ModuloAlmacen/indexRegistrarMerma.php" class="nav-link<?= $esActivo(['indexRegistrarMerma.php', 'getMerma.php']) ?>">Registrar Merma</a>
            <a href="../ModuloAlmacen/indexGestionarMovimientos.php" class="nav-link<?= $esActivo(['indexGestionarMovimientos.php', 'getMovimiento.php']) ?>">Movimientos de Inventario</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="../ModuloSeguridad/indexAutenticarUsuario.php?logout=1" class="btn btn-outline btn-block">Cerrar Sesión</a>
        </div>
    </aside>
    <main class="main-content">
<?php
    }

    public function pieShow(): void
    {
        ?>
    </main>
</div>
<footer class="footer">
    <span>CARTOLIMP &copy; <?= date('Y') ?> &mdash; Arquitectura MVC (PHP Nativo)</span>
</footer>
</body>
</html>
<?php
    }
}
