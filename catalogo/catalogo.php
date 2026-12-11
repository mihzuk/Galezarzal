<?php
// ============================================================
//  GALEZARZAL — Ver detalle de un producto
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/imagenes.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';

$idProducto = (int)($_GET['id'] ?? 0);
if (!$idProducto) mostrarError('Error', 'Producto no especificado.');

$db = getDB();
$st = $db->prepare(
    "SELECT p.*, c.nomCategoria, l.nomLocal, l.idLocal, l.urlWhatsapp, l.ubiLocal
     FROM producto p
     JOIN categoria c ON c.idcategoria = p.idcategoria
     JOIN local l ON l.idLocal = p.idLocal
     WHERE p.idProducto = ? AND p.estado != 'inactivo'"
);
$st->execute([$idProducto]);
$producto = $st->fetch();
if (!$producto) mostrarError('Producto no encontrado', 'Este producto no está disponible.');

// Otros productos del mismo local
$stOtros = $db->prepare(
    "SELECT idProducto, nomProducto, precio, fotosUrl, talla, estado
     FROM producto
     WHERE idLocal = ? AND idProducto != ? AND estado = 'disponible'
     ORDER BY RAND() LIMIT 4"
);
$stOtros->execute([$producto['idLocal'], $idProducto]);
$otros = $stOtros->fetchAll();
// ¿Es favorito del usuario actual?
$esFavorito = false;
if (sesionActiva()) {
    $stFav = $db->prepare("SELECT 1 FROM favorito WHERE iduser=? AND idProducto=? LIMIT 1");
    $stFav->execute([$_SESSION['iduser'], $idProducto]);
    $esFavorito = (bool)$stFav->fetchColumn();
}

// Marcar o quitar favorito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['favorito'])) {
    if (!sesionActiva()) {
        flash('info', 'Inicia sesión para guardar productos en tus favoritos.');
        header('Location: ' . BASE_PATH . '/usuario/ingresarCuenta.php');
        exit;
    }
    if ($esFavorito) {
        $db->prepare("DELETE FROM favorito WHERE iduser=? AND idProducto=?")
           ->execute([$_SESSION['iduser'], $idProducto]);
    } else {
        $db->prepare("INSERT INTO favorito (iduser, idProducto) VALUES (?, ?)")
           ->execute([$_SESSION['iduser'], $idProducto]);
    }
    header('Location: ' . BASE_PATH . '/catalogo/catalogo.php?id=' . $idProducto);
    exit;
}

$fotos = obtenerImagenesProducto($producto['fotosUrl'] ?? null);
$nombreSitio = nombreSitio();
$precioTexto = '$' . number_format((float)$producto['precio'], 0, ',', '.');
// El mensaje incluye el producto y el precio (#62).
$msgWA = rawurlencode("Hola, vi «{$producto['nomProducto']}» ({$precioTexto}) en {$nombreSitio} y me interesa. ¿Está disponible?");
$puedePedir = $producto['estado'] !== 'agotado' && !empty($producto['urlWhatsapp']);
$urlPedido = $puedePedir ? 'https://wa.me/' . $producto['urlWhatsapp'] . '?text=' . $msgWA : '';

// El detalle de un producto marca «Productos» en el menú (#53).
$paginaActiva = 'productos';
$tituloPagina = $producto['nomProducto'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="seccion" style="max-width:900px;">
  <p style="font-size:.85rem;color:var(--gris-texto);margin-bottom:1rem;">
    <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/buscarLocal.php">Locales</a> ›
    <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $producto['idLocal'] ?>"><?= htmlspecialchars($producto['nomLocal']) ?></a> ›
    <?= htmlspecialchars($producto['nomProducto']) ?>
  </p>

  <div class="detalle-producto">
    <!-- Fotos -->
    <div>
      <?php if (!empty($fotos[0])): ?>
        <?= imagenProductoHtml(
            $fotos[0],
            $producto['nomProducto'],
            'width:100%;height:auto;border-radius:var(--radio);box-shadow:var(--sombra);object-fit:cover;max-height:400px;',
            ['id' => 'foto-principal', 'loading' => 'eager', 'fetchpriority' => 'high', 'width' => 800, 'height' => 800]
        ) ?>
        <?php if (count($fotos) > 1): ?>
        <!-- Al tocar una miniatura cambia la foto grande (#62) -->
        <div class="galeria-miniaturas">
          <?php foreach (array_slice($fotos, 0, 5) as $i => $f): ?>
          <button type="button" class="galeria-miniatura<?= $i === 0 ? ' activa' : '' ?>"
                  aria-label="Ver foto <?= $i + 1 ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
            <?= imagenProductoHtml($f, '', 'width:70px;height:70px;object-fit:cover;border-radius:6px;display:block;', ['width' => 70, 'height' => 70]) ?>
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      <?php else: ?>
        <div style="width:100%;height:300px;background:var(--crema);border-radius:var(--radio);display:flex;align-items:center;justify-content:center;color:var(--gris-texto);font-size:3rem;">👗</div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div>
      <span class="card-badge badge-mixto"><?= htmlspecialchars($producto['nomCategoria']) ?></span>
      <?php if (!empty($producto['seccion'])): ?>
        <span class="card-badge badge-hombre" style="margin-left:.3rem;"><?= htmlspecialchars($producto['seccion']) ?></span>
      <?php endif; ?>

      <h1 style="font-size:1.5rem;margin:.5rem 0;"><?= htmlspecialchars($producto['nomProducto']) ?></h1>

      <p style="font-size:2rem;font-weight:700;color:var(--rojo-texto);margin:.5rem 0;">
        $<?= number_format($producto['precio'], 0, ',', '.') ?>
      </p>

      <?php if ($producto['estado'] === 'agotado'): ?>
        <span class="card-badge badge-agotado" style="font-size:.85rem;padding:.3rem .8rem;">AGOTADO</span>
      <?php else: ?>
        <span class="card-badge badge-activo" style="font-size:.85rem;padding:.3rem .8rem;">DISPONIBLE</span>
      <?php endif; ?>

      <?php if (!empty($producto['talla'])): ?>
      <p style="margin-top:1rem;"><strong>Tallas disponibles:</strong> <?= htmlspecialchars($producto['talla']) ?></p>
      <?php endif; ?>

      <?php if (!empty($producto['color'])): ?>
      <p style="margin-top:.4rem;"><strong>Color(es):</strong> <?= htmlspecialchars($producto['color']) ?></p>
      <?php endif; ?>

      <?php if (!empty($producto['describProducto'])): ?>
      <p style="margin-top:1rem;color:#555;line-height:1.6;"><?= nl2br(htmlspecialchars($producto['describProducto'])) ?></p>
      <?php endif; ?>

      <div style="margin-top:1.5rem;display:flex;gap:.75rem;flex-wrap:wrap;">
        <?php if ($producto['estado'] !== 'agotado'): ?>
          <?php if ($puedePedir): ?>
            <a href="<?= htmlspecialchars($urlPedido) ?>"
              target="_blank" rel="noopener" class="btn-primary" style="background:#25D366;border-color:#25D366;">
              💬 Pedir por WhatsApp
            </a>
          <?php else: ?>
            <span class="text-gris">Contacto no disponible</span>
          <?php endif; ?>
        <?php endif; ?>
         <form method="POST" style="display:inline;">
          <button type="submit" name="favorito" value="1" class="<?= $esFavorito ? 'btn-primary' : 'btn-outline' ?>"
                  aria-pressed="<?= $esFavorito ? 'true' : 'false' ?>"
                  title="<?= $esFavorito ? 'Quitar de favoritos' : 'Guardar en favoritos' ?>">
            <?= $esFavorito ? '❤ Guardado' : '♡ Guardar' ?>
          </button>
        </form>
        <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $producto['idLocal'] ?>" class="btn-outline">Ver todo el local</a>
      </div>

      <div style="margin-top:1.25rem;padding:.75rem;background:var(--crema);border-radius:var(--radio);font-size:.85rem;">
        📍 <?= htmlspecialchars($producto['nomLocal']) ?> — <?= htmlspecialchars($producto['ubiLocal'] ?? 'Galería de Zarzal') ?>
      </div>
    </div>
  </div>

  <!-- Más productos del local -->
  <?php if (!empty($otros)): ?>
  <div style="margin-top:3rem;">
    <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;">Más de <span style="color:var(--rojo-texto);"><?= htmlspecialchars($producto['nomLocal']) ?></span></h2>
    <div class="cards-grid">
      <?php foreach ($otros as $o): ?>
      <?php $oFotos = obtenerImagenesProducto($o['fotosUrl'] ?? null); ?>
      <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/catalogo/catalogo.php?id=<?= $o['idProducto'] ?>" class="card">
        <?= imagenProductoHtml($oFotos[0] ?? '', $o['nomProducto'], 'width:100%;height:120px;object-fit:cover;border-radius:6px;margin-bottom:.5rem;', ['width' => 400, 'height' => 300]) ?>
        <h3 style="font-size:.9rem;"><?= htmlspecialchars($o['nomProducto']) ?></h3>
        <p style="color:var(--rojo-texto);font-weight:700;">$<?= number_format($o['precio'], 0, ',', '.') ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<?php if ($puedePedir): ?>
<!-- En el celular, precio y pedido siempre a mano (#62) -->
<div class="barra-pedido-espacio" aria-hidden="true"></div>
<div class="barra-pedido">
  <span class="barra-pedido-precio"><?= htmlspecialchars($precioTexto) ?></span>
  <a href="<?= htmlspecialchars($urlPedido) ?>" target="_blank" rel="noopener" class="btn-primary barra-pedido-boton">
    💬 Pedir por WhatsApp
  </a>
</div>
<?php endif; ?>

<script>
// Galería: la miniatura tocada pasa a la foto grande (#62).
(function () {
  var principal = document.getElementById('foto-principal');
  if (!principal) return;
  var botones = document.querySelectorAll('.galeria-miniatura');
  botones.forEach(function (boton) {
    boton.addEventListener('click', function () {
      var miniatura = boton.querySelector('img');
      if (!miniatura) return;
      principal.src = miniatura.src;
      botones.forEach(function (b) {
        b.classList.toggle('activa', b === boton);
        b.setAttribute('aria-pressed', b === boton ? 'true' : 'false');
      });
    });
  });
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
