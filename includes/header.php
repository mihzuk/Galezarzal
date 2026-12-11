<?php
// ============================================================
//  GALEZARZAL — Cabecera HTML compartida
// ============================================================

require_once __DIR__ . '/sesion.php';
iniciarSesionSegura();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/configuracion.php';
require_once __DIR__ . '/compartir.php';
require_once __DIR__ . '/iconos.php';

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
  <?php
  // Descripción y vista previa al compartir (#63). Cada página puede definir
  // $descripcionPagina, $imagenCompartir (vacía = imagen general) y $tipoCompartir.
  $_descripcion = descripcionCorta($descripcionPagina
      ?? 'Los locales de la Galería de Zarzal en tu celular: mira catálogos, compara precios y escríbele al vendedor por WhatsApp.');
  $_tituloCompartir = $tituloCompartir ?? (isset($tituloPagina) ? $_tituloPagina . ' — ' . $_nombreSitio : $_nombreSitio);
  ?>
  <?= etiquetasCompartir($_tituloCompartir, $_descripcion, $imagenCompartir ?? '', $tipoCompartir ?? 'website') ?>
  <link rel="icon" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="icon" href="<?= htmlspecialchars(BASE_PATH) ?>/favicon.ico" sizes="48x48">
  <!-- Poppins para los títulos (#66); swap muestra el texto con la letra del sistema mientras carga -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&display=swap">
  <link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/style.css">
  <script src="<?= htmlspecialchars(BASE_PATH) ?>/assets/js/ui.js" defer></script>
</head>
<body>

<header class="navbar">
  <a href="<?= htmlspecialchars(BASE_PATH) ?>/index.php" class="logo"><img src="<?= htmlspecialchars(BASE_PATH) ?>/assets/img/logo-simbolo.svg" alt="" class="logo-simbolo" width="32" height="32"><span class="logo-texto"><?= nombreSitioLogoHtml() ?></span></a>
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
       class="btn-icono btn-ayuda" title="Ayuda" aria-label="Ayuda"><?= icono('circle-help') ?></a>

    <?php if ($_logueado): ?>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/configuracion/configuracion.php"
         class="btn-user" title="<?= htmlspecialchars($_nomUsuario) ?>">
        <span class="btn-user-nombre"><?= htmlspecialchars($_nomUsuario) ?></span>
      </a>

      <a href="<?= htmlspecialchars(BASE_PATH) ?>/notificaciones/notificaciones.php"
         class="btn-icono" title="Notificaciones"
         aria-label="Notificaciones<?= $_notifNoLeidas > 0 ? " ({$_notifNoLeidas} sin leer)" : "" ?>">
        <?= icono('bell') ?><?php if ($_notifNoLeidas > 0): ?><span class="contador" aria-hidden="true"><?= $_notifNoLeidas ?></span><?php endif; ?>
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
    ['inicio', '/index.php', 'house', 'Inicio'],
    $_esVendedor
        ? ['milocal', '/local/miLocal.php', 'store', 'Mi Local']
        : ['locales', '/local/buscarLocal.php', 'store', 'Locales'],
    ['productos', '/local/buscarProducto.php', 'shirt', 'Productos'],
    ['contactos', '/ayudas/consultarFAQ.php', 'circle-help', 'Ayuda'],
];
?>
<nav class="nav-movil" aria-label="Menú principal">
  <?php foreach ($_menuMovil as [$_clave, $_ruta, $_icono, $_texto]): ?>
    <a href="<?= htmlspecialchars(BASE_PATH . $_ruta) ?>"
       class="<?= $_paginaActiva === $_clave ? 'activo' : '' ?>"
       <?= $_paginaActiva === $_clave ? 'aria-current="page"' : '' ?>>
      <?= icono($_icono, 'nav-movil-icono') ?>
      <span><?= htmlspecialchars($_texto) ?></span>
    </a>
  <?php endforeach; ?>
</nav>
