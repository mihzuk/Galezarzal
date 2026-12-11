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
    // «guardado» hace latir el corazón al volver (#66)
    header('Location: ' . BASE_PATH . '/catalogo/catalogo.php?id=' . $idProducto . ($esFavorito ? '' : '&guardado=1'));
    exit;
}

$fotos = obtenerImagenesProducto($producto['fotosUrl'] ?? null);
$nombreSitio = nombreSitio();
$precioTexto = '$' . number_format((float)$producto['precio'], 0, ',', '.');
// El mensaje incluye el producto y el precio (#62).
$msgWA = rawurlencode("Hola, vi «{$producto['nomProducto']}» ({$precioTexto}) en {$nombreSitio} y me interesa. ¿Está disponible?");
$puedePedir = $producto['estado'] !== 'agotado' && !empty($producto['urlWhatsapp']);
$urlPedido = $puedePedir ? 'https://wa.me/' . $producto['urlWhatsapp'] . '?text=' . $msgWA : '';

// Vista previa al compartir: foto, nombre y precio (#63)
$descripcionPagina = $precioTexto . ' · ' . $producto['nomCategoria'] . ' · ' . $producto['nomLocal'] . ', Galería de Zarzal.'
    . (trim((string)($producto['describProducto'] ?? '')) !== '' ? ' ' . $producto['describProducto'] : '');
$imagenCompartir = $fotos[0] ?? '';
$tipoCompartir = 'product';
$tituloCompartir = $producto['nomProducto'] . ' — ' . $precioTexto;
$textoCompartir = 'Mira «' . $producto['nomProducto'] . '» (' . $precioTexto . ') en ' . $nombreSitio;

// El detalle de un producto marca «Productos» en el menú (#53).
$paginaActiva = 'productos';
$tituloPagina = $producto['nomProducto'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="seccion seccion-angosta">
  <p class="miga">
    <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/buscarLocal.php">Locales</a> ›
    <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $producto['idLocal'] ?>"><?= htmlspecialchars($producto['nomLocal']) ?></a> ›
    <?= htmlspecialchars($producto['nomProducto']) ?>
  </p>

  <div class="detalle-producto">
    <!-- Fotos -->
    <div>
      <?php if (!empty($fotos[0])): ?>
        <?= imagenProductoHtml($fotos[0], $producto['nomProducto'], '', ['id' => 'foto-principal', 'class' => 'foto-principal', 'loading' => 'eager', 'fetchpriority' => 'high']) ?>
        <?php if (count($fotos) > 1): ?>
        <!-- Al tocar una miniatura cambia la foto grande (#62) -->
        <div class="galeria-miniaturas">
          <?php foreach (array_slice($fotos, 0, 5) as $i => $f): ?>
          <button type="button" class="galeria-miniatura<?= $i === 0 ? ' activa' : '' ?>"
                  aria-label="Ver foto <?= $i + 1 ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
            <?= imagenProductoHtml($f, '', '', ['class' => 'miniatura-img', 'width' => 70, 'height' => 70]) ?>
          </button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="foto-vacia"><?= icono('shirt') ?></div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div>
      <span class="card-badge badge-mixto"><?= htmlspecialchars($producto['nomCategoria']) ?></span>
      <?php if (!empty($producto['seccion'])): ?>
        <span class="card-badge badge-hombre"><?= htmlspecialchars($producto['seccion']) ?></span>
      <?php endif; ?>

      <h1 class="detalle-titulo"><?= htmlspecialchars($producto['nomProducto']) ?></h1>

      <p class="precio precio-grande">
        $<?= number_format($producto['precio'], 0, ',', '.') ?>
      </p>

      <?php if ($producto['estado'] === 'agotado'): ?>
        <span class="card-badge badge-agotado badge-grande">AGOTADO</span>
      <?php else: ?>
        <span class="card-badge badge-activo badge-grande">DISPONIBLE</span>
      <?php endif; ?>

      <?php if (!empty($producto['talla'])): ?>
      <p class="mt-2"><strong>Tallas disponibles:</strong> <?= htmlspecialchars($producto['talla']) ?></p>
      <?php endif; ?>

      <?php if (!empty($producto['color'])): ?>
      <p class="detalle-dato"><strong>Color(es):</strong> <?= htmlspecialchars($producto['color']) ?></p>
      <?php endif; ?>

      <?php if (!empty($producto['describProducto'])): ?>
      <p class="descripcion mt-2"><?= nl2br(htmlspecialchars($producto['describProducto'])) ?></p>
      <?php endif; ?>

      <div class="acciones-fila detalle-acciones">
        <?php if ($producto['estado'] !== 'agotado'): ?>
          <?php if ($puedePedir): ?>
            <a href="<?= htmlspecialchars($urlPedido) ?>"
              target="_blank" rel="noopener" class="btn-primary btn-whatsapp">
              <?= icono('message-circle') ?>Pedir por WhatsApp
            </a>
          <?php else: ?>
            <span class="text-gris">Contacto no disponible</span>
          <?php endif; ?>
        <?php endif; ?>
         <form method="POST" class="form-inline">
          <button type="submit" name="favorito" value="1" class="btn-favorito <?= $esFavorito ? 'btn-primary' : 'btn-outline' ?><?= $esFavorito && isset($_GET['guardado']) ? ' recien-guardado' : '' ?>"
                  aria-pressed="<?= $esFavorito ? 'true' : 'false' ?>"
                  title="<?= $esFavorito ? 'Quitar de favoritos' : 'Guardar en favoritos' ?>">
            <?= icono('heart') ?><?= $esFavorito ? 'Guardado' : 'Guardar' ?>
          </button>
        </form>
        <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $producto['idLocal'] ?>" class="btn-outline">Ver todo el local</a>
        <button type="button" class="btn-outline btn-compartir"
                data-url="<?= htmlspecialchars(urlPaginaActual(), ENT_QUOTES, 'UTF-8') ?>"
                data-titulo="<?= htmlspecialchars($tituloCompartir, ENT_QUOTES, 'UTF-8') ?>"
                data-texto="<?= htmlspecialchars($textoCompartir, ENT_QUOTES, 'UTF-8') ?>">
          <?= icono('share') ?>Compartir
        </button>
        <span class="texto-pequeno compartir-estado" role="status" aria-live="polite"></span>
      </div>

      <div class="aviso-crema con-icono">
        <?= icono('map-pin') ?><?= htmlspecialchars($producto['nomLocal']) ?> — <?= htmlspecialchars($producto['ubiLocal'] ?? 'Galería de Zarzal') ?>
      </div>
    </div>
  </div>

  <!-- Más productos del local -->
  <?php if (!empty($otros)): ?>
  <div class="mas-del-local">
    <h2>Más de <span><?= htmlspecialchars($producto['nomLocal']) ?></span></h2>
    <div class="cards-grid">
      <?php foreach ($otros as $o): ?>
      <?php $oFotos = obtenerImagenesProducto($o['fotosUrl'] ?? null); ?>
      <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/catalogo/catalogo.php?id=<?= $o['idProducto'] ?>" class="card card-producto">
        <span class="card-foto card-foto-sm"><?= imagenProductoHtml($oFotos[0] ?? '', $o['nomProducto'], '', ['width' => 400, 'height' => 300]) ?></span>
        <h3><?= htmlspecialchars($o['nomProducto']) ?></h3>
        <p class="precio">$<?= number_format($o['precio'], 0, ',', '.') ?></p>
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
  <a href="<?= htmlspecialchars($urlPedido) ?>" target="_blank" rel="noopener" class="btn-primary btn-whatsapp barra-pedido-boton">
    <?= icono('message-circle') ?>Pedir por WhatsApp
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

<script src="<?= htmlspecialchars(BASE_PATH) ?>/assets/js/compartir.js" defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
