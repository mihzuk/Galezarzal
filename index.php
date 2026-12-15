<?php
// ============================================================
//  GALEZARZAL — Index / Inicio
// ============================================================
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/imagenes.php';
require_once __DIR__ . '/includes/mapa.php';
require_once __DIR__ . '/includes/tarjetas.php';
require_once __DIR__ . '/includes/aut_verifica.php';

$paginaActiva = 'inicio';
$tituloPagina = 'Inicio';

// Locales en el plano de la Galería (#71)
try {
    $localesMapa = localesEnMapa(getDB());
} catch (Exception $e) {
    $localesMapa = [];
}

// Locales destacados: los más recientes, con su tarjeta (#59)
$locales = [];
try {
    $st = getDB()->query(
        "SELECT l.idLocal, l.nomLocal, l.ubiLocal
         FROM local l
         WHERE l.estado = 'activo'
         ORDER BY l.fechaRegistro DESC
         LIMIT 6"
    );
    $locales = completarLocales(getDB(), $st->fetchAll());
} catch(Exception $e) { /* sin locales */ }

// Cifras reales del inicio (#57): solo locales activos y productos disponibles.
// Las cifras en cero no se muestran (un sitio vacío no debe verse vacío).
$totLocales = $totProductos = $totCategorias = 0;
try {
    $db = getDB();
    $totLocales    = (int)$db->query("SELECT COUNT(*) FROM local WHERE estado = 'activo'")->fetchColumn();
    $totProductos  = (int)$db->query(
        "SELECT COUNT(*) FROM producto p
         JOIN local l ON l.idLocal = p.idLocal
         WHERE p.estado = 'disponible' AND l.estado = 'activo'"
    )->fetchColumn();
    $totCategorias = (int)$db->query("SELECT COUNT(*) FROM categoria")->fetchColumn();
} catch (Exception $e) { /* sin cifras */ }

// Compra por categoría (#58): nombre corto e ícono de cada categoría de la base.
$categoriasInicio = [];
try {
    $categoriasInicio = getDB()->query("SELECT idcategoria, nomCategoria FROM categoria ORDER BY idcategoria")->fetchAll();
} catch (Exception $e) { /* sin categorías */ }
$iconoCategoria = function (string $nombre): array {
    $n = mb_strtolower($nombre);
    foreach ([
        'mujer' => ['Mujer', 'handbag'], 'hombre' => ['Hombre', 'shirt'], 'niñ' => ['Niños', 'baby'],
        'acceso' => ['Accesorios', 'glasses'], 'calzado' => ['Calzado', 'sport-shoe'], 'deport' => ['Deportiva', 'dumbbell'],
    ] as $clave => $dato) {
        if (str_contains($n, $clave)) return $dato;
    }
    return [$nombre, 'shopping-bag'];
};

$cifras = [];
if ($totLocales > 0) {
    $cifras[] = $totLocales . ($totLocales === 1 ? ' local' : ' locales');
    if ($totProductos > 0)   $cifras[] = $totProductos . ($totProductos === 1 ? ' producto' : ' productos');
    if ($totCategorias > 0)  $cifras[] = $totCategorias . ($totCategorias === 1 ? ' categoría' : ' categorías');
}

require_once __DIR__ . '/includes/header.php';
?>
<?php // Estilos propios del inicio. Va aquí y no en header.php/style.css (archivos de Divis, ver docs/sprint-3-ramas.md). ?>
<link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/inicio.css">
<link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/mapa.css">

<!-- HERO -->
<section class="hero hero-inicio">
  <div class="hero-inner">
    <h1>La Galería de Zarzal, <span>ahora en tu celular en navidad</span></h1>
    <p class="hero-texto">Mira catálogos, compara precios y habla directo con el vendedor por WhatsApp.
       Sin filas y sin intermediarios.</p>

    <form class="buscador-inicio" action="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarProducto.php"
          method="get" role="search">
      <label for="q-inicio" class="solo-lectores">¿Qué estás buscando hoy?</label>
      <input type="search" id="q-inicio" name="q" maxlength="100"
             placeholder="¿Qué estás buscando hoy? Jeans, tenis, vestidos…">
      <button type="submit">Buscar</button>
    </form>

    <div class="hero-btns">
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php" class="btn-primary">Explorar locales</a>
      <?php if (sesionActiva()): ?>
        <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/crearLocal.php" class="enlace-local">¿Tienes un local? Publícalo aquí gratis en Galezarzal</a>
      <?php else: ?>
        <a href="<?= htmlspecialchars(BASE_PATH) ?>/usuario/ingresarCuenta.php" class="enlace-local">¿Tienes un local? Publícalo aquí gratis en Galezarzal</a>
      <?php endif; ?>
    </div>

    <?php if (!empty($cifras)): ?>
    <p class="cifras"><?= htmlspecialchars(implode(' · ', $cifras)) ?></p>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($categoriasInicio)): ?>
<!-- COMPRA POR CATEGORÍA (#58) -->
<section class="seccion">
  <h2 class="seccion-titulo">Compra por <span>categoría</span></h2>
  <ul class="categorias-inicio">
    <?php foreach ($categoriasInicio as $c): [$nombreCorto, $icono] = $iconoCategoria($c['nomCategoria']); ?>
    <li>
      <a class="categoria-tarjeta" href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php?cat=<?= (int)$c['idcategoria'] ?>">
        <?= icono($icono, 'categoria-icono') ?>
        <?= htmlspecialchars($nombreCorto) ?>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<!-- RECORRE LA GALERÍA (#71) -->
<section class="seccion">
  <div class="mapa-inicio">
    <div>
      <h2 class="seccion-titulo">Recorre la <span>Galería</span></h2>
      <p>Mira el plano de la Galería de Zarzal con los puestos numerados, encuentra los locales como los encuentras en persona y descubre cuáles están abiertos ahora.</p>
      <a class="btn-primary" href="<?= htmlspecialchars(BASE_PATH) ?>/local/mapa.php">Abrir el mapa</a>
    </div>
    <a class="mapa-inicio-plano" href="<?= htmlspecialchars(BASE_PATH) ?>/local/mapa.php"
       aria-label="Abrir el mapa de la Galería (<?= count($localesMapa) ?> locales en el plano)">
      <?= svgMapa($localesMapa, false) ?>
    </a>
  </div>
</section>

<!-- CÓMO FUNCIONA -->
<section class="seccion como-funciona">
  <h2 class="seccion-titulo">Cómo <span>funciona</span></h2>
  <ol class="pasos">
    <li class="paso">
      <span class="paso-num" aria-hidden="true">1</span>
      <strong>Busca</strong>
      <p>Escribe lo que quieres o explora los locales de la Galería.</p>
    </li>
    <li class="paso">
      <span class="paso-num" aria-hidden="true">2</span>
      <strong>Elige</strong>
      <p>Compara productos y precios sin salir de casa.</p>
    </li>
    <li class="paso">
      <span class="paso-num" aria-hidden="true">3</span>
      <strong>Escríbele al vendedor</strong>
      <p>Habla directo por WhatsApp y cierra el trato con él.</p>
    </li>
  </ol>
</section>

<!-- LOCALES DESTACADOS -->
<section class="seccion">
  <div class="flex-between mb-2">
    <h2 class="seccion-titulo">Locales <span>destacados</span></h2>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php" class="btn-outline btn-sm">Ver más locales</a>
  </div>

  <?php if (empty($locales)): ?>
  <div class="alerta alerta-info estado-vacio">
      <?= icono('store', 'estado-vacio-icono') ?>
    <p>Todavía no hay locales publicados. ¡Sé el primero!</p>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/<?= sesionActiva() ? 'local/crearLocal.php' : 'usuario/ingresarCuenta.php' ?>"
       class="btn-primary btn-sm">Publica tu local gratis</a>
  </div>
  <?php else: ?>
  <div class="cards-grid">
    <?php foreach ($locales as $loc): ?>
    <?= tarjetaLocalHtml($loc) ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
