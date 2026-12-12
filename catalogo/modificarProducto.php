<?php
// ============================================================
//  GALEZARZAL — Editar / eliminar producto
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';
require_once __DIR__ . '/../includes/validaciones.php';
require_once __DIR__ . '/../includes/subidas.php';

requiereRol(['Vendedor','Administrador']);

$idProducto = (int)($_GET['id'] ?? 0);
if (!$idProducto) mostrarError('Error', 'Producto no especificado.');

$db = getDB();

// Verificar que el producto pertenece al local del vendedor
$st = $db->prepare(
    "SELECT p.*, c.nomCategoria
     FROM producto p
     JOIN categoria c ON c.idcategoria = p.idcategoria
     JOIN local l ON l.idLocal = p.idLocal
     JOIN vendedor v ON v.idVendedor = l.idVendedor
     WHERE p.idProducto = ? AND (v.iduser = ? OR ? = 'Administrador')"
);
$st->execute([$idProducto, $_SESSION['iduser'], $_SESSION['nomRol'] ?? '']);
$producto = $st->fetch();
if (!$producto) mostrarError('Sin permiso', 'No puedes editar este producto.');

$categorias = $db->query("SELECT * FROM categoria ORDER BY nomCategoria")->fetchAll();
$secciones  = SECCIONES_PRODUCTO;
$estados    = ['disponible' => 'Disponible', 'agotado' => 'Agotado', 'inactivo' => 'Inactivo (oculto)'];
$error = '';
$exito = '';
$fotosTexto = null; // si hay error, aquí queda lo que escribió en el campo de fotos

// Eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    $db->prepare("UPDATE producto SET estado='inactivo' WHERE idProducto=?")->execute([$idProducto]);
    flash('exito', 'Producto eliminado.');
    header('Location: ' . BASE_PATH . '/local/miLocal.php');
    exit;
}

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['eliminar'])) {
    $nomProducto = trim($_POST['nomProducto']      ?? '');
    $describProd = trim($_POST['describProducto']  ?? '');
    $precioTxt   = trim($_POST['precio']           ?? '');
    $talla       = trim($_POST['talla']            ?? '');
    $seccion     = trim($_POST['seccion']          ?? '');
    $idCategoria = (int)($_POST['idcategoria']     ?? 0);
    $estado      = in_array($_POST['estado'] ?? '', array_keys($estados)) ? $_POST['estado'] : 'disponible';
    $fotosRaw    = trim($_POST['fotosUrl']         ?? '');

    // Validación en el servidor (largos, precio, sección, fotos y categoría)
    $error = validarDatosProducto([
        'nomProducto'     => $nomProducto,
        'describProducto' => $describProd,
        'precio'          => $precioTxt,
        'talla'           => $talla,
        'seccion'         => $seccion,
        'fotosUrl'        => $fotosRaw,
    ]) ?: validarCategoria($idCategoria, $categorias);

    // Una foto nueva se guarda reducida a 1200 px (#68) y queda de primera
    $subida = ['ruta' => '', 'error' => ''];
    if ($error === '') {
        $subida = subirFotoProducto($_FILES['fotoArchivo'] ?? null);
        $error  = $subida['error'];
    }

    if ($error === '') {
        $precio    = parsearPrecio($precioTxt);
        $fotos     = listaFotos($fotosRaw);
        if ($subida['ruta'] !== '') {
            array_unshift($fotos, $subida['ruta']);
        }
        $fotosJson = !empty($fotos) ? json_encode($fotos) : null;

        $db->prepare(
            "UPDATE producto SET nomProducto=?, describProducto=?, precio=?, talla=?,
                                 seccion=?, fotosUrl=?, idcategoria=?, estado=?
             WHERE idProducto=?"
        )->execute([$nomProducto, $describProd, $precio, $talla,
                    $seccion, $fotosJson, $idCategoria, $estado, $idProducto]);

        $exito = 'Producto actualizado correctamente.';
        $st->execute([$idProducto, $_SESSION['iduser'], $_SESSION['nomRol'] ?? '']);
        $producto = $st->fetch();
    } else {
        // Se muestra lo que escribió (no lo guardado) para que corrija sin volver a teclear
        $producto = array_merge($producto, [
            'nomProducto' => $nomProducto, 'describProducto' => $describProd,
            'precio' => $precioTxt, 'talla' => $talla, 'seccion' => $seccion,
            'idcategoria' => $idCategoria, 'estado' => $estado,
        ]);
        $fotosTexto = $fotosRaw;
    }
}

$fotosActuales = $fotosTexto ?? implode(', ', json_decode($producto['fotosUrl'] ?? '[]', true) ?: []);

$paginaActiva = 'milocal';
$tituloPagina = 'Editar producto';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero" style="padding:1.5rem 2rem;">
  <h1 class="texto-2xl">Editar producto</h1>
</section>

<section class="seccion" style="max-width:680px;">
  <div class="form-wrap" style="max-width:100%;">
    <?php if ($error): ?><div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($exito): ?><div class="alerta alerta-exito"><?= htmlspecialchars($exito) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="campo-nomProducto">Nombre del producto *</label>
        <input id="campo-nomProducto" type="text" name="nomProducto" required minlength="2" maxlength="80"
               value="<?= htmlspecialchars($producto['nomProducto']) ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="campo-idcategoria">Categoría *</label>
          <select id="campo-idcategoria" name="idcategoria" required>
            <?php foreach ($categorias as $c): ?>
            <option value="<?= $c['idcategoria'] ?>"
              <?= $producto['idcategoria'] == $c['idcategoria'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nomCategoria']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="campo-seccion">Sección</label>
          <select id="campo-seccion" name="seccion">
            <option value="">Selecciona…</option>
            <?php foreach ($secciones as $s): ?>
            <option value="<?= $s ?>" <?= $producto['seccion'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label for="campo-describProducto">Descripción</label>
        <textarea id="campo-describProducto" name="describProducto" rows="3" maxlength="200"><?= htmlspecialchars($producto['describProducto'] ?? '') ?></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="campo-precio">Precio (COP) *</label>
          <input id="campo-precio" type="number" name="precio" min="1" max="99999999" step="any" placeholder="Ej: 45000"
                 required value="<?= htmlspecialchars((string)$producto['precio']) ?>">
        </div>
        <div class="form-group">
          <label for="campo-talla">Tallas</label>
          <input id="campo-talla" type="text" name="talla" placeholder="S, M, L" maxlength="30" value="<?= htmlspecialchars($producto['talla'] ?? '') ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="campo-estado">Estado</label>
          <select id="campo-estado" name="estado">
            <?php foreach ($estados as $k => $v): ?>
            <option value="<?= $k ?>" <?= $producto['estado'] === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="campo-fotosUrl">Fotos <span style="font-weight:400;color:#aaa;">(separadas por coma)</span></label>
          <input id="campo-fotosUrl" type="text" name="fotosUrl" value="<?= htmlspecialchars($fotosActuales) ?>"
                 placeholder="https://i.imgur.com/foto1.jpg">
        </div>
      </div>
      <div class="form-group">
        <label for="campo-fotoArchivo">Subir una foto nueva <span style="font-weight:400;color:#aaa;">(JPG, PNG o WebP, máx. 8 MB)</span></label>
        <input id="campo-fotoArchivo" type="file" name="fotoArchivo" accept="image/jpeg,image/png,image/webp">
        <small class="texto-sm" style="color:var(--gris-texto)">Queda como foto principal y se guarda reducida para que cargue rápido.</small>
      </div>
      <div class="form-acciones">
        <button type="submit" class="btn-primary">Guardar cambios</button>
        <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/miLocal.php" class="btn-outline">Cancelar</a>
      </div>
    </form>

    <div style="margin-top:2rem;padding-top:1rem;border-top:1px solid #eee;">
      <p class="texto-sm" style="color:var(--gris-texto);margin-bottom:.75rem">Zona de peligro</p>
      <form method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
        <input type="hidden" name="eliminar" value="1">
        <button type="submit" class="btn-peligro">Eliminar producto</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
