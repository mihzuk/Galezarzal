<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';
requiereRol(['Vendedor','Administrador']);

$db = getDB();
$exito = '';

$st = $db->prepare("SELECT l.* FROM local l JOIN vendedor v ON v.idVendedor=l.idVendedor WHERE v.iduser=? LIMIT 1");
$st->execute([$_SESSION['iduser']]);
$local = $st->fetch();

// El dueño puede ocultar su local, pero no publicar uno que está en revisión
// o que quitó un administrador (#110).
$bloqueado = $local && in_array($local['estado'], ['pendiente', 'rechazado'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $local && !$bloqueado) {
    $estado = isset($_POST['visible']) ? 'activo' : 'inactivo';
    $db->prepare("UPDATE local SET estado=? WHERE idLocal=?")->execute([$estado, $local['idLocal']]);
    $exito = 'Visibilidad actualizada.';
    $local['estado'] = $estado;
}

$paginaActiva = 'configuracion'; $tituloPagina = 'Visibilidad'; $seccionActiva = 'visibilidad';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="config-layout">
  <?php require_once __DIR__ . '/sidebar.php'; ?>
  <main class="config-main">
    <div class="config-panel">
      <h2>Visibilidad del local</h2>
      <?php if ($exito): ?><div class="alerta alerta-exito"><?= htmlspecialchars($exito) ?></div><?php endif; ?>
      <?php if (!$local): ?><div class="alerta alerta-info">No tienes un local registrado.</div>
      <?php elseif ($bloqueado): ?>
      <div class="alerta alerta-info"><?= $local['estado'] === 'pendiente'
          ? 'Tu local está en revisión. Podrás cambiar su visibilidad cuando un administrador lo apruebe.'
          : 'Un administrador desactivó tu local. Solo un administrador puede volver a activarlo; escríbenos desde Ayuda si tienes dudas.' ?></div>
      <?php else: ?>
      <form method="POST">
        <?php foreach ([
          ['visible',  'Estado del local',          'Visible públicamente para los compradores'],
          ['contacto', 'Aceptar contacto',           'Los compradores pueden enviarte mensajes'],
          ['recom',    'Aparecer en recomendados',   'Mostrar tu local en el Index principal'],
          ['prodvis',  'Productos activos visibles',  'Los productos activos son públicos'],
        ] as [$key,$tit,$desc]): ?>
        <div class="toggle-row">
          <div class="toggle-info"><h4><?= $tit ?></h4><p><?= $desc ?></p></div>
          <label class="toggle">
            <input type="checkbox" name="<?= $key ?>" <?= ($local['estado']==='activo' && $key==='visible') ? 'checked' : ($key!=='visible'?'checked':'') ?>>
            <span class="slider"></span>
          </label>
        </div>
        <?php endforeach; ?>
        <div class="form-acciones" style="margin-top:1.25rem;">
          <button type="submit" class="btn-primary">Guardar</button>
          <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/verLocal.php?id=<?= $local['idLocal'] ?>" class="btn-outline">Cancelar</a>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </main>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>