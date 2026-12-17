<?php
// ============================================================
//  GALEZARZAL — Admin: Moderar locales
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';

requiereRol(['Administrador']);

$db  = getDB();
$tab = $_GET['tab'] ?? 'pendiente'; // pendiente | activo | inactivo
if ($tab === 'revision') $tab = 'pendiente'; // enlaces viejos

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idLocal'], $_POST['accion'])) {
    $idLocal = (int)$_POST['idLocal'];
    // «rechazado»: lo quitó un administrador, así que el dueño no puede volver a publicarlo (#110).
    // «inactivo»: lo ocultó el propio dueño desde Visibilidad.
    $estado  = match($_POST['accion']) {
        'aprobar'   => 'activo',
        'rechazar'  => 'rechazado',
        'activar'   => 'activo',
        'inactivar' => 'rechazado',
        default     => null,
    };
    if ($estado) $db->prepare("UPDATE local SET estado=? WHERE idLocal=?")->execute([$estado, $idLocal]);
    header('Location: ' . BASE_PATH . '/admin/moderarLocales.php?tab='.$tab);
    exit;
}

$estados = ['pendiente'=>'En revisión','activo'=>'Activos','inactivo'=>'Inactivos'];
if (!isset($estados[$tab])) $tab = 'pendiente';
$st = $db->prepare(
    "SELECT l.*, v.nomVendedor FROM local l
     JOIN vendedor v ON v.idVendedor = l.idVendedor
     WHERE l.estado = ? OR (? = 'inactivo' AND l.estado = 'rechazado')
     ORDER BY l.fechaRegistro DESC"
);
$st->execute([$tab, $tab]); // los que quitó un administrador también se ven en «Inactivos»
$locales = $st->fetchAll();

$paginaActiva  = 'configuracion';
$tituloPagina  = 'Moderar locales';
$seccionActiva = 'admin-locales';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="config-layout">
  <?php require_once __DIR__ . '/../configuracion/sidebar.php'; ?>
  <main class="config-main">
    <div class="config-panel">
      <h2>Moderar locales</h2>

      <div style="display:flex;gap:.5rem;margin-bottom:1.25rem;flex-wrap:wrap;">
        <?php foreach ($estados as $k => $v): ?>
        <a href="?tab=<?= $k ?>" class="filtro-btn <?= $tab === $k ? 'activo' : '' ?>"><?= $v ?></a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($locales)): ?>
        <div class="alerta alerta-info">No hay locales en esta categoría.</div>
      <?php else: ?>
      <div class="tabla-wrap">
        <table>
          <thead><tr><th>Local</th><th>Vendedor</th><th>Ubicación</th><th>Registro</th><th>Acciones</th></tr></thead>
          <tbody>
          <?php foreach ($locales as $l): ?>
          <tr>
            <td><strong><?= htmlspecialchars($l['nomLocal']) ?></strong><?= $l['estado'] === 'rechazado' ? ' <span class="card-badge badge-agotado">QUITADO POR ADMIN</span>' : '' ?><br>
                <small class="texto-sm" style="color:var(--gris-texto)"><?= htmlspecialchars(substr($l['describLocal'] ?? '', 0, 50)) ?>…</small></td>
            <td class="texto-sm"><?= htmlspecialchars($l['nomVendedor']) ?></td>
            <td class="texto-sm" style="color:var(--gris-texto)"><?= htmlspecialchars($l['ubiLocal'] ?? '—') ?></td>
            <td class="texto-sm" style="color:var(--gris-texto)"><?= date('d/m/Y', strtotime($l['fechaRegistro'] ?? 'now')) ?></td>
            <td>
              <form method="POST" style="display:flex;gap:.4rem;flex-wrap:wrap;">
                <input type="hidden" name="idLocal" value="<?= $l['idLocal'] ?>">
                <?php if ($l['estado'] === 'pendiente'): ?>
                  <button name="accion" value="aprobar"  class="btn-primary btn-sm">✓ Aprobar</button>
                  <button name="accion" value="rechazar" class="btn-peligro btn-sm">✗ Rechazar</button>
                <?php elseif ($l['estado'] === 'activo'): ?>
                  <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $l['idLocal'] ?>" class="btn-outline btn-sm">Ver</a>
                  <button name="accion" value="inactivar" class="btn-gris btn-sm">Pausar</button>
                <?php else: ?>
                  <button name="accion" value="activar" class="btn-outline btn-sm">Reactivar</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>