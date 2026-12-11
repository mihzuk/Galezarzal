<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';

$db      = getDB();
$q       = trim($_GET['q']    ?? '');
$cat     = trim($_GET['cat']  ?? '');
$verFav  = ($_GET['fav'] ?? '') === '1';
$pagina  = max(1, (int)($_GET['p'] ?? 1));
$porPag  = 9;
$offset  = ($pagina - 1) * $porPag;

$where  = ["l.estado = 'activo'"];
$params = [];

if ($q !== '') {
    $where[]  = "(l.nomLocal LIKE ? OR l.describLocal LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

$categorias = $db->query("SELECT * FROM categoria ORDER BY nomCategoria")->fetchAll();

// Filtro por categoría
$catNom = '';
foreach ($categorias as $c) {
    if ((string)$c['idcategoria'] === $cat) {
        $catNom = $c['nomCategoria'];
        break;
    }
}

if ($catNom) {
    $where[]  = "EXISTS (SELECT 1 FROM producto p JOIN categoria cat ON cat.idcategoria=p.idcategoria WHERE p.idLocal=l.idLocal AND cat.nomCategoria LIKE ?)";
    $params[] = "%$catNom%";
}

// Filtro favoritos (solo usuarios logueados)
if ($verFav && sesionActiva()) {
    $where[]  = "EXISTS (SELECT 1 FROM favorito f WHERE f.idLocal=l.idLocal AND f.iduser=?)";
    $params[] = $_SESSION['iduser'];
}

$whereStr = 'WHERE ' . implode(' AND ', $where);

$stCount = $db->prepare("SELECT COUNT(*) FROM local l $whereStr");
$stCount->execute($params);
$total    = (int)$stCount->fetchColumn();
$totalPag = (int)ceil($total / $porPag);

$stLocales = $db->prepare(
    "SELECT l.*, v.nomVendedor,
            (SELECT cat.nomCategoria FROM producto p JOIN categoria cat ON cat.idcategoria=p.idcategoria WHERE p.idLocal=l.idLocal LIMIT 1) AS catPrincipal
     FROM local l
     JOIN vendedor v ON v.idVendedor = l.idVendedor
     $whereStr
     ORDER BY l.fechaRegistro DESC
     LIMIT $porPag OFFSET $offset"
);

$stLocales->execute($params);
$locales = $stLocales->fetchAll();

// Mapa de etiquetas cortas para categorías
$labelCorto = function(string $c): string {
    $c = strtolower($c);
    if (str_contains($c, 'mujer'))   return 'Mujer';
    if (str_contains($c, 'hombre'))  return 'Hombre';
    if (
        str_contains($c, 'niño') ||
        str_contains($c, 'nino') ||
        str_contains($c, 'bebe') ||
        str_contains($c, 'bebé')
    ) return 'Niños';
    if (str_contains($c, 'acceso'))  return 'Accesorios';
    if (str_contains($c, 'deport'))  return 'Deportivo';
    if (str_contains($c, 'calzado')) return 'Calzado';
    return ucfirst($c);
};

$badgeCat = function(string $c): string {
    $mapa = [
        'mujer'   => 'mujer',
        'hombre'  => 'hombre',
        'niño'    => 'ninos',
        'nino'    => 'ninos',
        'acceso'  => 'acces',
        'mixto'   => 'mixto',
        'deport'  => 'mixto',
        'calzado' => 'mixto'
    ];

    $cl = strtolower($c);

    foreach ($mapa as $k => $v) {
        if (str_contains($cl, $k)) return $v;
    }

    return 'mixto';
};

$paginaActiva = 'locales';
$tituloPagina = 'Locales';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero hero-compacto">
  <h1>Encuentra un local</h1>
  <p>
    Ropa de mujer, hombre, niños y accesorios en Zarzal
  </p>

  <form method="GET" class="form-buscar form-buscar-hero">
    <div class="buscador">
      <input
        type="text"
        name="q"
        aria-label="Buscar locales"
        placeholder="Buscar locales, productos o categorías..."
        value="<?= htmlspecialchars($q) ?>"
      >

      <?php if ($cat): ?>
        <input type="hidden" name="cat" value="<?= htmlspecialchars($cat) ?>">
      <?php endif; ?>

      <button type="submit" aria-label="Buscar"><?= icono('search') ?></button>
    </div>
  </form>
</section>

<section class="seccion">

  <!-- Filtros por categoría -->
  <div class="filtros">

    <a
      href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php<?= $q ? '?q='.urlencode($q) : '' ?>"
      class="filtro-btn <?= (!$cat && !$verFav) ? 'activo' : '' ?>"
    >Todos</a>

    <?php foreach ($categorias as $c): ?>
      <a
        href="?cat=<?= $c['idcategoria'] ?><?= $q ? '&q='.urlencode($q) : '' ?>"
        class="filtro-btn <?= $cat==(string)$c['idcategoria'] ? 'activo' : '' ?>"
      >
        <?= htmlspecialchars($labelCorto($c['nomCategoria'])) ?>
      </a>
    <?php endforeach; ?>

    <?php if (sesionActiva()): ?>
      <a
        href="?fav=1<?= $q ? '&q='.urlencode($q) : '' ?>"
        class="filtro-btn <?= $verFav ? 'activo' : '' ?>"
      ><?= icono('heart') ?> Favoritos</a>
    <?php endif; ?>

  </div>

  <?php if (empty($locales)): ?>

    <div class="alerta alerta-info estado-vacio">
      <?= icono('store', 'estado-vacio-icono') ?>
      <?php if ($verFav): ?>
        <p>Toca «Guardar» en lo que te guste y lo encontrarás aquí.</p>
        <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
           class="btn-primary btn-sm">Explorar locales</a>
      <?php elseif ($catNom && $q === ''): ?>
        <p>Todavía ningún local tiene productos de <?= htmlspecialchars($labelCorto($catNom)) ?>. Mira los demás locales de la Galería.</p>
        <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
           class="btn-primary btn-sm">Ver todos los locales</a>
      <?php else: ?>
        <p>No encontramos locales con esos criterios. Prueba con otra palabra o quita el filtro.</p>
        <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
           class="btn-primary btn-sm">Ver todos los locales</a>
      <?php endif; ?>
    </div>

  <?php else: ?>

    <div class="cards-grid">

      <?php foreach ($locales as $l): ?>

        <a
          href="<?= htmlspecialchars(BASE_PATH) ?>/local/verLocal.php?id=<?= urlencode((string)$l['idLocal']) ?>"
          class="card"
        >

          <span class="card-badge badge-<?= $badgeCat($l['catPrincipal'] ?? 'mixto') ?>">
            <?= htmlspecialchars($labelCorto($l['catPrincipal'] ?? 'Mixto')) ?>
          </span>

          <h3><?= htmlspecialchars($l['nomLocal']) ?></h3>

          <p>
            <?= htmlspecialchars(substr($l['describLocal'] ?? '', 0, 70)) ?>
            <?= strlen($l['describLocal'] ?? '') > 70 ? '…' : '' ?>
          </p>

          <?php if ($l['ubiLocal']): ?>
            <p class="texto-pequeno con-icono mt-1">
              <?= icono('map-pin') ?><?= htmlspecialchars($l['ubiLocal']) ?>
            </p>
          <?php endif; ?>

        </a>

      <?php endforeach; ?>

    </div>

    <!-- Paginación -->
    <?php if ($totalPag > 1): ?>

      <div class="paginacion">

        <?php for ($i = 1; $i <= $totalPag; $i++): ?>

          <a
            href="?p=<?= $i ?><?= $q ? '&q='.urlencode($q) : '' ?><?= $cat ? '&cat='.urlencode($cat) : '' ?><?= $verFav ? '&fav=1' : '' ?>"
            class="filtro-btn <?= $i === $pagina ? 'activo' : '' ?>"
          ><?= $i ?></a>

        <?php endfor; ?>

      </div>

    <?php endif; ?>

  <?php endif; ?>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
