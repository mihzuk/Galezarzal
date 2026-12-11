<?php
// ============================================================
//  GALEZARZAL — Favoritos del usuario
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/tarjetas.php';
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

// Locales favoritos
$st = $db->prepare(
    "SELECT l.idLocal, l.nomLocal, l.ubiLocal, l.urlWhatsapp
     FROM favorito f
     JOIN local l ON l.idLocal = f.idLocal
     WHERE f.iduser = ? AND l.estado = 'activo'
     ORDER BY f.idFavorito DESC"
);
$st->execute([$_SESSION['iduser']]);
$favoritos = completarLocales($db, $st->fetchAll());

// Productos favoritos
$stProd = $db->prepare(
    "SELECT p.*, l.nomLocal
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
        <?php ob_start(); ?>
            <?php if (!empty($loc['urlWhatsapp'])): ?>
              <a href="https://wa.me/<?= htmlspecialchars($loc['urlWhatsapp']) ?>"
                target="_blank" rel="noopener" class="btn-outline btn-sm btn-xs"><?= icono('message-circle') ?>Escríbele por WhatsApp</a>
            <?php endif; ?>
            <form method="POST" class="form-inline">
              <input type="hidden" name="idLocal" value="<?= (int)$loc['idLocal'] ?>">
              <button type="submit" name="quitar" value="1"
                      class="btn-gris btn-sm btn-xs con-icono"
                      onclick="return confirm('¿Quitar de favoritos?')"><?= icono('x') ?>Quitar</button>
            </form>
        <?php $acciones = ob_get_clean(); ?>
        <?= tarjetaLocalHtml($loc, ['acciones' => $acciones]) ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if (!empty($favProductos)): ?>
      <h3 class="subtitulo subtitulo-sm">Productos favoritos</h3>
      <div class="cards-grid">
        <?php foreach ($favProductos as $p): ?>
        <?= tarjetaProductoHtml($p, ['guardado' => true]) ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php endif; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>