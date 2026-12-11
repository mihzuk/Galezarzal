<?php
// ============================================================
//  GALEZARZAL — Favoritos del usuario
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/imagenes.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';

requiereLogin();

$db = getDB();

// Quitar un local de favoritos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quitar'])) {
    $idLocal = (int)$_POST['idLocal'];
    $db->prepare("DELETE FROM favorito WHERE iduser=? AND idLocal=?")->execute([$_SESSION['iduser'], $idLocal]);
    header('Location: ' . BASE_PATH . '/favoritos/consultarFavoritos.php');
    exit;
}

// Quitar un producto de favoritos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quitarProducto'])) {
    $idProd = (int)$_POST['idProducto'];
    $db->prepare("DELETE FROM favorito WHERE iduser=? AND idProducto=?")->execute([$_SESSION['iduser'], $idProd]);
    header('Location: ' . BASE_PATH . '/favoritos/consultarFavoritos.php');
    exit;
}
// Locales favoritos
$st = $db->prepare(
    "SELECT l.idLocal, l.nomLocal, l.describLocal, l.ubiLocal, l.urlWhatsapp,
            (SELECT cat.nomCategoria FROM producto p
             JOIN categoria cat ON cat.idcategoria=p.idcategoria
             WHERE p.idLocal=l.idLocal LIMIT 1) AS catPrincipal
     FROM favorito f
     JOIN local l ON l.idLocal = f.idLocal
     WHERE f.iduser = ? AND l.estado = 'activo'
     ORDER BY f.idFavorito DESC"
);
$st->execute([$_SESSION['iduser']]);
$favoritos = $st->fetchAll();

// Productos favoritos
$stProd = $db->prepare(
    "SELECT p.idProducto, p.nomProducto, p.precio, p.fotosUrl, p.estado, l.nomLocal
     FROM favorito f
     JOIN producto p ON p.idProducto = f.idProducto
     JOIN local l ON l.idLocal = p.idLocal
     WHERE f.iduser = ? AND p.estado != 'inactivo' AND l.estado = 'activo'
     ORDER BY f.idFavorito DESC"
);
$stProd->execute([$_SESSION['iduser']]);
$favProductos = $stProd->fetchAll();

$paginaActiva   = 'configuracion';
$tituloPagina   = 'Favoritos';
$seccionActiva  = 'favoritos';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="config-layout">
  <?php require_once __DIR__ . '/../configuracion/sidebar.php'; ?>
  <main class="config-main">
    <div class="config-panel">
      <h2>Mis favoritos</h2>

      <?php if (empty($favoritos) && empty($favProductos)): ?>
        <div class="alerta alerta-info estado-vacio">
          <?= icono('heart', 'estado-vacio-icono') ?>
          <p>Toca «Guardar» en lo que te guste y lo encontrarás aquí.</p>
          <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/buscarLocal.php"
             class="btn-primary btn-sm">Explorar locales</a>
        </div>
      <?php else: ?>

      <?php if (!empty($favoritos)): ?>
      <h3 class="subtitulo subtitulo-sm">Locales favoritos</h3>
      <div class="cards-grid">
        <?php foreach ($favoritos as $loc): ?>
        <div class="card card-relativa">
          <span class="card-badge badge-mixto"><?= htmlspecialchars($loc['catPrincipal'] ?? 'Mixto') ?></span>
          <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $loc['idLocal'] ?>" class="card-enlace">
            <h3><?= htmlspecialchars($loc['nomLocal']) ?></h3>
            <p class="texto-pequeno mt-1">
              <?= htmlspecialchars(substr($loc['describLocal'] ?? '', 0, 60)) ?>…
            </p>
            <p class="texto-pequeno con-icono"><?= icono('map-pin') ?><?= htmlspecialchars($loc['ubiLocal'] ?? '') ?></p>
          </a>
          <div class="acciones-fila mt-1">
            <?php if (!empty($loc['urlWhatsapp'])): ?>
              <a href="https://wa.me/<?= htmlspecialchars($loc['urlWhatsapp']) ?>"
                target="_blank" rel="noopener" class="btn-outline btn-sm btn-xs"><?= icono('message-circle') ?>Escríbele por WhatsApp</a>
            <?php else: ?>
              <span class="text-gris">Contacto no disponible</span>
            <?php endif; ?>
            <form method="POST" class="form-inline">
              <input type="hidden" name="idLocal" value="<?= $loc['idLocal'] ?>">
              <button type="submit" name="quitar" value="1"
                      class="btn-gris btn-sm btn-xs con-icono"
                      onclick="return confirm('¿Quitar de favoritos?')"><?= icono('x') ?>Quitar</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if (!empty($favProductos)): ?>
      <h3 class="subtitulo subtitulo-sm">Productos favoritos</h3>
      <div class="cards-grid">
        <?php foreach ($favProductos as $p): ?>
        <?php $pf = obtenerImagenesProducto($p['fotosUrl'] ?? null); ?>
        <div class="card card-producto">
          <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/catalogo/catalogo.php?id=<?= (int)$p['idProducto'] ?>" class="card-enlace">
            <span class="card-foto card-foto-sm"><?= imagenProductoHtml($pf[0] ?? '', '', '', ['width' => 400, 'height' => 300]) ?></span>
            <h3><?= htmlspecialchars($p['nomProducto']) ?></h3>
            <p class="precio">$<?= number_format($p['precio'], 0, ',', '.') ?></p>
            <p class="texto-pequeno"><?= htmlspecialchars($p['nomLocal']) ?></p>
          </a>
          <form method="POST" class="mt-1" onsubmit="return confirm('¿Quitar de favoritos?');">
            <input type="hidden" name="idProducto" value="<?= (int)$p['idProducto'] ?>">
            <button type="submit" name="quitarProducto" value="1" class="btn-gris btn-sm">Quitar</button>
          </form>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php endif; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>