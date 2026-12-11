<?php
// GALEZARZAL - Búsqueda de productos (Issue #9)
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/imagenes.php';
require_once __DIR__ . '/../includes/aut_verifica.php';

$db = getDB();
$q = trim($_GET['q'] ?? '');

$sql = "SELECT p.idProducto, p.nomProducto, p.precio,
               p.fotosUrl, l.nomLocal
        FROM producto p
        JOIN local l ON l.idLocal = p.idLocal
        WHERE p.estado = 'disponible'
          AND l.estado = 'activo'";

$params = [];

if ($q !== '') {
    $sql .= " AND p.nomProducto LIKE ?";
    $params[] = "%$q%";
}

$sql .= " ORDER BY p.nomProducto ASC";

$st = $db->prepare($sql);
$st->execute($params);
$productos = $st->fetchAll();

// El menú marca «Productos» al buscar productos (#53).
$paginaActiva = 'productos';
$tituloPagina = 'Buscar productos';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="seccion">
    <h1>Buscar productos</h1>
    <p>Encuentra productos disponibles en Galezarzal.</p>

    <form method="GET" class="form-buscar">
        <div class="buscador">
            <input type="text" name="q" aria-label="Buscar productos"
                   placeholder="Buscar productos por nombre..."
                   value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" aria-label="Buscar"><?= icono('search') ?></button>
        </div>
    </form>

    <?php if (empty($productos)): ?>
        <div class="alerta alerta-info estado-vacio">
            <?= icono('search', 'estado-vacio-icono') ?>
            <?php if ($q !== ''): ?>
                <p>No encontramos «<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>». Prueba con otra palabra o mira las categorías.</p>
                <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
                   class="btn-primary btn-sm">Ver categorías</a>
            <?php else: ?>
                <p>Todavía no hay productos disponibles. Mientras tanto, mira los locales.</p>
                <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/buscarLocal.php"
                   class="btn-primary btn-sm">Explorar locales</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="cards-grid">
            <?php foreach ($productos as $p): ?>
                <?php
                $fotos = obtenerImagenesProducto($p['fotosUrl'] ?? null);
                $foto = is_array($fotos) ? ($fotos[0] ?? '') : '';
                ?>

                <a href="<?= BASE_PATH ?>/catalogo/catalogo.php?id=<?= (int)$p['idProducto'] ?>"
                   class="card card-producto">

                    <span class="card-foto card-foto-lg"><?= imagenProductoHtml($foto, $p['nomProducto'], '', ['width' => 400, 'height' => 300]) ?></span>

                    <h3><?= htmlspecialchars($p['nomProducto'], ENT_QUOTES, 'UTF-8') ?></h3>

                    <p class="precio">
                        $<?= number_format($p['precio'], 0, ',', '.') ?>
                    </p>

                    <p class="text-gris">
                        <?= htmlspecialchars($p['nomLocal'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
