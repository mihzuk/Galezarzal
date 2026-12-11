<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/imagenes.php';
require_once __DIR__ . '/../includes/horarios.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';

$idLocal = (int)($_GET['id'] ?? 0);
if (!$idLocal) mostrarError('Error', 'Local no especificado.');

$db = getDB();
$st = $db->prepare(
    "SELECT l.*, h.horarioApertura, h.horarioCierre, h.diasDisponibles
     FROM local l
     LEFT JOIN horario h ON h.idHorario = l.idHorario
     WHERE l.idLocal = ? AND l.estado = 'activo'"
);
$st->execute([$idLocal]);
$local = $st->fetch();

if (!$local) {
    mostrarError(
        'Local no encontrado',
        'Este local no existe o no está disponible.'
    );
}

// Productos
$stProd = $db->prepare(
    "SELECT p.*, c.nomCategoria FROM producto p
     JOIN categoria c ON c.idcategoria=p.idcategoria
     WHERE p.idLocal=? AND p.estado='disponible'
     ORDER BY p.nomProducto"
);
$stProd->execute([$idLocal]);
$productos = $stProd->fetchAll();

// ¿Es favorito del usuario actual?
$esFavorito = false;

if (sesionActiva()) {
    $stFav = $db->prepare("SELECT 1 FROM favorito WHERE iduser=? AND idLocal=? LIMIT 1");
    $stFav->execute([$_SESSION['iduser'], $idLocal]);
    $esFavorito = (bool)$stFav->fetchColumn();
}

// Toggle favorito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && sesionActiva()) {
    if ($esFavorito) {
        $db->prepare("DELETE FROM favorito WHERE iduser=? AND idLocal=?")->execute([$_SESSION['iduser'],$idLocal]);
    } else {
        $db->prepare("INSERT INTO favorito (iduser,idLocal) VALUES (?,?)")->execute([$_SESSION['iduser'],$idLocal]);
    }

    // Ruta configurable; «guardado» hace latir el corazón al volver (#66)
    header('Location: ' . BASE_PATH . '/local/verLocal.php?id=' . $idLocal . ($esFavorito ? '' : '&guardado=1'));
    exit;
}
$recienGuardado = $esFavorito && isset($_GET['guardado']);

// Horario legible, estado y mensaje de WhatsApp listo (#61)
$tieneHorario = !empty($local['diasDisponibles']);
$textoHorario = $tieneHorario
    ? horarioLegible($local['diasDisponibles'], $local['horarioApertura'] ?? '08:00', $local['horarioCierre'] ?? '18:00')
    : '';
$abiertoAhora = $tieneHorario
    && estaAbierto($local['diasDisponibles'], $local['horarioApertura'] ?? '08:00', $local['horarioCierre'] ?? '18:00');
$urlWhatsappLocal = '';
if (!empty($local['urlWhatsapp'])) {
    $msgLocal = '¡Hola! Vi tu local *' . $local['nomLocal'] . '* en ' . nombreSitio() . ' y quiero más información 👋';
    $urlWhatsappLocal = 'https://wa.me/' . $local['urlWhatsapp'] . '?text=' . rawurlencode($msgLocal);
}

// Vista previa al compartir: foto de un producto, nombre y descripción (#63)
$fotosPrimerProducto = $productos ? obtenerImagenesProducto($productos[0]['fotosUrl'] ?? null) : [];
$imagenCompartir = $fotosPrimerProducto[0] ?? '';
$totalProductos = count($productos);
$descripcionPagina = (trim((string)($local['describLocal'] ?? '')) !== '' ? $local['describLocal'] : 'Local de la Galería de Zarzal.')
    . ' ' . ($totalProductos > 0 ? $totalProductos . ($totalProductos === 1 ? ' producto' : ' productos') . ' en su catálogo.' : '');
$tituloCompartir = $local['nomLocal'] . ' — Galería de Zarzal';
$textoCompartir = 'Mira el local «' . $local['nomLocal'] . '» en ' . nombreSitio();

$paginaActiva = 'locales';
$tituloPagina = $local['nomLocal'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="local-hero">
  <h1><?= htmlspecialchars($local['nomLocal']) ?></h1>

  <div class="local-meta">
    <span><?= icono('map-pin') ?><?= htmlspecialchars($local['ubiLocal'] ?? '') ?></span>

    <?php if ($tieneHorario): ?>
      <span class="horario"><?= icono('clock') ?><?= htmlspecialchars($textoHorario) ?></span>
      <span class="estado-local <?= $abiertoAhora ? 'abierto' : 'cerrado' ?>">
        <?= $abiertoAhora ? 'Abierto ahora' : 'Cerrado' ?>
      </span>
    <?php endif; ?>
  </div>
</div>

<section class="seccion">

  <div class="flex-between mb-2 local-sobre">

    <div>
      <h2>
        Sobre el local
      </h2>

      <p class="descripcion">
        <?php if (trim((string)($local['describLocal'] ?? '')) !== ''): ?>
          <?= nl2br(htmlspecialchars($local['describLocal'])) ?>
        <?php else: ?>
          Este local todavía no ha escrito su descripción. Mira su catálogo o escríbele para conocer más.
        <?php endif; ?>
      </p>
    </div>

    <div class="acciones-fila">

      <?php if (sesionActiva()): ?>
        <form method="POST" class="form-inline">
          <button
            type="submit"
            class="btn-favorito <?= $esFavorito ? 'btn-primary' : 'btn-outline' ?><?= $recienGuardado ? ' recien-guardado' : '' ?>"
            aria-pressed="<?= $esFavorito ? 'true' : 'false' ?>"
            title="<?= $esFavorito ? 'Quitar de favoritos' : 'Guardar en favoritos' ?>"
          >
            <?= icono('heart') ?><?= $esFavorito ? 'Guardado' : 'Guardar' ?>
          </button>
        </form>
      <?php endif; ?>

      <?php if ($urlWhatsappLocal !== ''): ?>
        <a
          href="<?= htmlspecialchars($urlWhatsappLocal) ?>"
          target="_blank"
          rel="noopener"
          class="btn-primary btn-whatsapp"
        >
          <?= icono('message-circle') ?>Escríbele por WhatsApp
        </a>
      <?php endif; ?>

        <button type="button" class="btn-outline btn-compartir"
                data-url="<?= htmlspecialchars(urlPaginaActual(), ENT_QUOTES, 'UTF-8') ?>"
                data-titulo="<?= htmlspecialchars($tituloCompartir, ENT_QUOTES, 'UTF-8') ?>"
                data-texto="<?= htmlspecialchars($textoCompartir, ENT_QUOTES, 'UTF-8') ?>">
          <?= icono('share') ?>Compartir
        </button>
        <span class="texto-pequeno compartir-estado" role="status" aria-live="polite"></span>

    </div>
  </div>

  <h3 class="subtitulo">
    Catálogo de productos
  </h3>

  <?php if (empty($productos)): ?>

    <div class="estado-vacio">
      <?= icono('package', 'estado-vacio-icono text-gris') ?>
      <p class="text-gris">
        Este local aún no tiene productos disponibles. Vuelve pronto o mira otros locales.
      </p>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php" class="btn-outline btn-sm">Ver otros locales</a>
    </div>

  <?php else: ?>

    <div class="cards-grid">

      <?php foreach ($productos as $p): ?>

        <!-- Enlace con ruta configurable -->
        <a
          href="<?= htmlspecialchars(BASE_PATH) ?>/catalogo/catalogo.php?id=<?= urlencode((string)$p['idProducto']) ?>"
          class="card card-producto"
        >

          <?php $fotos = obtenerImagenesProducto($p['fotosUrl'] ?? null); ?>
          <span class="card-foto"><?= imagenProductoHtml($fotos[0] ?? '', $p['nomProducto'], '', ['width' => 400, 'height' => 300]) ?></span>

          <span class="card-badge badge-mixto badge-sm">
            <?= htmlspecialchars($p['seccion'] ?? '') ?>
          </span>

          <h3>
            <?= htmlspecialchars($p['nomProducto']) ?>
          </h3>

          <p class="precio">
            $<?= number_format($p['precio'], 0, ',', '.') ?>
          </p>

          <?php if ($p['estado'] === 'agotado'): ?>

            <span class="card-badge badge-agotado">
              AGOTADO
            </span>

          <?php else: ?>

            <p class="texto-pequeno">
              Tallas: <?= htmlspecialchars($p['talla'] ?? 'Única') ?>
            </p>

          <?php endif; ?>
        </a>

      <?php endforeach; ?>

    </div>

  <?php endif; ?>

</section>

<?php if ($urlWhatsappLocal !== ''): ?>
<!-- En el celular, WhatsApp siempre a mano (#61) -->
<a href="<?= htmlspecialchars($urlWhatsappLocal) ?>" target="_blank" rel="noopener"
   class="wa-flotante" aria-label="Escríbele por WhatsApp a <?= htmlspecialchars($local['nomLocal']) ?>"><?= icono('message-circle') ?></a>
<?php endif; ?>

<script src="<?= htmlspecialchars(BASE_PATH) ?>/assets/js/compartir.js" defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
