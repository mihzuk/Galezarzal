<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';
requiereRol(['Vendedor','Administrador']);

$db = getDB();
$st = $db->prepare(
    "SELECT l.*, h.horarioApertura, h.horarioCierre, h.diasDisponibles
     FROM local l
     JOIN vendedor v ON v.idVendedor=l.idVendedor
     LEFT JOIN horario h ON h.idHorario=l.idHorario
     WHERE v.iduser=? LIMIT 1"
);
$st->execute([$_SESSION['iduser']]);
$local = $st->fetch();

if (!$local) {
    header('Location: ' . BASE_PATH . '/local/crearLocal.php');
    exit;
}

$stProds = $db->prepare("SELECT p.*,c.nomCategoria FROM producto p JOIN categoria c ON c.idcategoria=p.idcategoria WHERE p.idLocal=? ORDER BY p.nomProducto");
$stProds->execute([$local['idLocal']]);
$productos = $stProds->fetchAll();

$activos   = count(array_filter($productos, fn($p) => $p['estado']==='disponible'));
$consultas = 3; // Placeholder

$badgeMap = ['disponible'=>'activo','agotado'=>'agotado','inactivo'=>'pausado'];
$labelMap  = ['disponible'=>'ACTIVO','agotado'=>'AGOTADO','inactivo'=>'PAUSADO'];

$exito = $_GET['exito'] ?? '';
$paginaActiva = 'milocal';
$tituloPagina = 'Mi Local';

require_once __DIR__ . '/../includes/header.php';
?>

<div style="background:var(--oscuro);color:var(--blanco);padding:1.5rem 2rem;">
  <h1 style="font-size:1.5rem;text-transform:uppercase;"><?= htmlspecialchars($local['nomLocal']) ?></h1>
  <p style="color:#aaa;font-size:.88rem;margin-top:.2rem;">Visualiza tu catálogo y consultas desde un solo lugar</p>
</div>

<section class="seccion">
  <?php if ($exito): ?>
    <div class="alerta alerta-exito">
      <?= $local['estado'] === 'pendiente'
          ? '¡Local registrado! Está en revisión por el administrador.'
          : '¡Local registrado! Ya está publicado.' ?>
    </div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="num"><?= $activos ?></div>
      <div class="lbl">Productos activos</div>
    </div>
    <div class="stat-card">
      <div class="num">—</div>
      <div class="lbl">Visitas hoy</div>
    </div>
    <div class="stat-card">
      <div class="num"><?= $consultas ?></div>
      <div class="lbl">Consultas sin resp.</div>
    </div>
  </div>

  <!-- Acciones rápidas -->
  <div style="margin-bottom:1.5rem;">
    <strong style="font-size:.95rem;">Acciones rápidas</strong>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:.6rem;">
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/catalogo/agregarProducto.php" class="btn-primary">+ Agregar producto</a>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/configuracion/infoLocal.php" class="btn-outline">Editar información</a>
      <a href="<?= htmlspecialchars(BASE_PATH) ?>/local/verLocal.php?id=<?= urlencode((string)$local['idLocal']) ?>" class="btn-outline">Ver mi local público</a>
    </div>
  </div>

  <!-- Catálogo -->
  <h2 style="font-size:1rem;font-weight:700;margin-bottom:.75rem;">Tu catálogo</h2>

  <?php if (empty($productos)): ?>
    <span aria-hidden="true"
      style="display:block;font-size:2.5rem;margin-bottom:.75rem;">📦</span>
    <p class="text-gris">
      Aún no tienes productos en tu catálogo. Agrega el primero para que los compradores te encuentren.
    </p>
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/catalogo/agregarProducto.php" class="btn-primary btn-sm">Agrega tu primer producto</a>
  <?php else: ?>
    <div class="tabla-wrap">
      <table>
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Tallas</th>
            <th>Sección</th>
            <th>Acciones</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['nomProducto']) ?></td>
              <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
              <td style="font-size:.82rem;color:var(--gris-texto);"><?= htmlspecialchars($p['talla'] ?? '—') ?></td>
              <td>
                <span class="card-badge badge-mixto" style="font-size:.7rem;">
                  <?= htmlspecialchars($p['seccion'] ?? '—') ?>
                </span>
              </td>
              <td>
                <a href="<?= htmlspecialchars(BASE_PATH) ?>/catalogo/modificarProducto.php?id=<?= urlencode((string)$p['idProducto']) ?>"
                   class="btn-outline btn-sm"
                   style="color:var(--rojo-texto);border-color:var(--rojo);">Editar</a>
              </td>
              <td>
                <span class="card-badge badge-<?= $badgeMap[$p['estado']] ?? 'mixto' ?>">
                  <?= $labelMap[$p['estado']] ?? strtoupper($p['estado']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
