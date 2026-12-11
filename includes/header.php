<?php
// ============================================================
//  GALEZARZAL — Cabecera HTML compartida
// ============================================================

require_once __DIR__ . '/sesion.php';
iniciarSesionSegura();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/configuracion.php';

$_nombreSitio   = nombreSitio();
$_paginaActiva  = $paginaActiva ?? '';
$_tituloPagina  = $tituloPagina ?? $_nombreSitio;
$_logueado      = isset($_SESSION['iduser']);
$_nomUsuario    = $_SESSION['username'] ?? '';
$_notifNoLeidas = 0;

if ($_logueado) {
    try {
        $st = getDB()->prepare("SELECT COUNT(*) FROM notificacion WHERE iduser=? AND estado='no_leida'");
        $st->execute([$_SESSION['iduser']]);
        $_notifNoLeidas = (int)$st->fetchColumn();
    } catch (Exception $e) {
        // No interrumpir la página si fallan las notificaciones
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($_tituloPagina) ?> — <?= htmlspecialchars($_nombreSitio) ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/style.css">
</head>
<body>

<header class="navbar">
  <a href="<?= htmlspecialchars(BASE_PATH) ?>/index.php" class="logo"><?= nombreSitioLogoHtml() ?></a>
  <nav>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/index.php"
       class="<?= $_paginaActiva === 'inicio' ? 'activo' : '' ?>">Inicio</a>

    <?php if ($_logueado && ($_SESSION['nomRol'] ?? '') === 'Vendedor'): ?>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/miLocal.php"
         class="<?= $_paginaActiva === 'milocal' ? 'activo' : '' ?>">Mi Local</a>
    <?php else: ?>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
         class="<?= $_paginaActiva === 'locales' ? 'activo' : '' ?>">Locales</a>
    <?php endif; ?>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarProducto.php"
       class="<?= $_paginaActiva === 'productos' ? 'activo' : '' ?>">Productos</a>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/ayudas/consultarFAQ.php"
       class="<?= $_paginaActiva === 'contactos' ? 'activo' : '' ?>">Ayuda</a>

    <?php if ($_logueado): ?>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/configuracion/configuracion.php"
       class="<?= $_paginaActiva === 'configuracion' ? 'activo' : '' ?>">Configuración</a>
    <?php endif; ?>
  </nav>

  <div class="nav-acciones">
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/ayudas/consultarFAQ.php"
       class="btn-icono" title="Ayuda" aria-label="Ayuda">?</a>

    <?php if ($_logueado): ?>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/configuracion/configuracion.php"
         class="btn-user">
        <?= htmlspecialchars($_nomUsuario) ?>
      </a>

      <a href="<?= htmlspecialchars(BASE_PATH) ?>/notificaciones/notificaciones.php"
         class="btn-icono" title="Notificaciones"
         aria-label="Notificaciones<?= $_notifNoLeidas > 0 ? " ({$_notifNoLeidas} sin leer)" : "" ?>">
        🔔<?= $_notifNoLeidas > 0
            ? "<sup style='font-size:.6rem;background:red;border-radius:50%;padding:1px 4px;'>{$_notifNoLeidas}</sup>"
            : '' ?>
      </a>
    <?php else: ?>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/usuario/ingresarCuenta.php"
         class="btn-user">Iniciar sesión</a>
    <?php endif; ?>
  </div>
</header>

<?php
// Barra de navegación para celular (#51): se muestra solo en pantallas de 768 px o menos.
$_esVendedor = $_logueado && ($_SESSION['nomRol'] ?? '') === 'Vendedor';
$_menuMovil = [
    ['inicio', '/index.php', '🏠', 'Inicio'],
    $_esVendedor
        ? ['milocal', '/local/miLocal.php', '🏬', 'Mi Local']
        : ['locales', '/local/buscarLocal.php', '🏬', 'Locales'],
    ['productos', '/local/buscarProducto.php', '👗', 'Productos'],
    ['contactos', '/ayudas/consultarFAQ.php', '❔', 'Ayuda'],
];
?>
<nav class="nav-movil" aria-label="Menú principal">
  <?php foreach ($_menuMovil as [$_clave, $_ruta, $_icono, $_texto]): ?>
    <a href="<?= htmlspecialchars(BASE_PATH . $_ruta) ?>"
       class="<?= $_paginaActiva === $_clave ? 'activo' : '' ?>"
       <?= $_paginaActiva === $_clave ? 'aria-current="page"' : '' ?>>
      <span class="nav-movil-icono" aria-hidden="true"><?= $_icono ?></span>
      <span><?= htmlspecialchars($_texto) ?></span>
    </a>
  <?php endforeach; ?>
</nav>
