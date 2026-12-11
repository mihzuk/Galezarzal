<?php
// ============================================================
//  GALEZARZAL — Mapa de la Galería de Zarzal (#71)
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mapa.php';
require_once __DIR__ . '/../includes/aut_verifica.php';

$locales = localesEnMapa(getDB());

// Categorías presentes en el plano, para el filtro
$categorias = [];
foreach ($locales as $l) {
    $categorias[$l['clase']] = $l['categoria'];
}
asort($categorias);
$abiertos = count(array_filter($locales, static fn(array $l): bool => $l['abierto']));

$paginaActiva = 'locales';
$tituloPagina = 'Mapa de la Galería';
$descripcionPagina = 'Recorre el plano de la Galería de Zarzal: toca un puesto para ver el catálogo del local y mira cuáles están abiertos ahora.';
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/mapa.css">

<section class="hero hero-compacto">
  <h1>Recorre la <span>Galería</span></h1>
  <p>Encuentra los locales como los encuentras en persona. Toca un puesto para ver su catálogo.</p>
</section>

<section class="seccion mapa-pagina">
  <div class="mapa-controles">
    <label class="mapa-interruptor">
      <input type="checkbox" id="solo-abiertos">
      <span>Solo abiertos ahora <span class="texto-pequeno">(<?= $abiertos ?> de <?= count($locales) ?>)</span></span>
    </label>

    <label class="mapa-filtro">
      <span>Categoría</span>
      <select id="filtro-categoria">
        <option value="">Todas</option>
        <?php foreach ($categorias as $clase => $nombre): ?>
          <option value="<?= htmlspecialchars($clase) ?>"><?= htmlspecialchars($nombre) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

  <div class="mapa-contenedor">
    <div class="mapa-plano">
      <div class="mapa-lienzo" id="mapa-lienzo">
        <?= svgMapa($locales) ?>
      </div>
      <div class="mapa-zoom" role="group" aria-label="Acercar o alejar el plano">
        <button type="button" data-zoom="acercar" aria-label="Acercar">+</button>
        <button type="button" data-zoom="alejar" aria-label="Alejar">−</button>
        <button type="button" data-zoom="reiniciar" aria-label="Ver el plano completo">⤢</button>
      </div>
    </div>

    <aside class="mapa-tarjeta" id="mapa-tarjeta" aria-live="polite" hidden>
      <button type="button" class="mapa-tarjeta-cerrar" aria-label="Cerrar">×</button>
      <span class="mapa-tarjeta-puesto texto-pequeno"></span>
      <h2 class="mapa-tarjeta-nombre"></h2>
      <div class="mapa-tarjeta-datos">
        <span class="card-badge mapa-tarjeta-categoria"></span>
        <span class="estado-local mapa-tarjeta-estado"></span>
      </div>
      <p class="mapa-tarjeta-horario texto-pequeno"></p>
      <a class="btn-primary mapa-tarjeta-boton" href="#">Ver catálogo</a>
    </aside>
  </div>

  <ul class="mapa-leyenda" aria-label="Colores del plano">
    <?php foreach ($categorias as $clase => $nombre): ?>
      <li><span class="mapa-muestra cat-<?= htmlspecialchars($clase) ?>" aria-hidden="true"></span><?= htmlspecialchars($nombre) ?></li>
    <?php endforeach; ?>
    <li><span class="mapa-muestra mapa-muestra-vacio" aria-hidden="true"></span>Puesto sin local en <?= htmlspecialchars(nombreSitio()) ?></li>
  </ul>

  <p class="texto-pequeno mapa-nota">
    En el celular amplía el plano con dos dedos y muévelo arrastrando; en el computador usa la rueda del ratón o los botones + y −.
    Con el teclado, pasa por los puestos con Tab y abre uno con Enter.
  </p>
  <p class="texto-pequeno mapa-nota">
    El contorno de la Galería y las calles vienen de
    <a href="https://www.openstreetmap.org/way/236656577" target="_blank" rel="noopener">OpenStreetMap</a>
    (© colaboradores de OpenStreetMap). La distribución de los puestos por dentro es aproximada.
    Un local aparece en el plano cuando su ubicación tiene el número del puesto, por ejemplo «Local 5».
  </p>
</section>

<script src="<?= htmlspecialchars(BASE_PATH) ?>/assets/js/mapa.js" defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
