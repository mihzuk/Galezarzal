<?php
// ============================================================
//  GALEZARZAL — Agregar producto al catálogo
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';
require_once __DIR__ . '/../includes/validaciones.php';
require_once __DIR__ . '/../includes/horarios.php';
require_once __DIR__ . '/../includes/subidas.php';

requiereRol(['Vendedor','Administrador']);

$db = getDB();

// Verificar que el vendedor tiene local
$stLocal = $db->prepare(
    "SELECT l.idLocal FROM local l
     JOIN vendedor v ON v.idVendedor = l.idVendedor
     WHERE v.iduser = ? LIMIT 1"
);
$stLocal->execute([$_SESSION['iduser']]);
$idLocal = (int)$stLocal->fetchColumn();
if (!$idLocal) {
    header('Location: ' . BASE_PATH . '/local/crearLocal.php');
    exit;
}

$error      = '';
$categorias = $db->query("SELECT * FROM categoria ORDER BY nomCategoria")->fetchAll();
$secciones  = SECCIONES_PRODUCTO;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomProducto  = trim($_POST['nomProducto']  ?? '');
    $describProd  = trim($_POST['describProducto'] ?? '');
    $precioTxt    = trim($_POST['precio']       ?? '');
    $talla        = trim($_POST['talla']        ?? '');
    $seccion      = trim($_POST['seccion']      ?? '');
    $idCategoria  = (int)($_POST['idcategoria'] ?? 0);
    $fotosRaw     = trim($_POST['fotosUrl']     ?? '');

    // Validación en el servidor (largos, precio, sección, fotos y categoría)
    $error = validarDatosProducto([
        'nomProducto'     => $nomProducto,
        'describProducto' => $describProd,
        'precio'          => $precioTxt,
        'talla'           => $talla,
        'seccion'         => $seccion,
        'fotosUrl'        => $fotosRaw,
    ]) ?: validarCategoria($idCategoria, $categorias);

    // La foto subida se guarda reducida a 1200 px (#68) y va de primera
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

        $ins = $db->prepare(
            "INSERT INTO producto (nomProducto, describProducto, precio, talla, seccion,
                                   fotosUrl, idcategoria, idLocal, estado, fechaPublicacion)
             VALUES (?,?,?,?,?,?,?,?,'disponible',?)"
        );
                $ins->execute([$nomProducto, $describProd, $precio, $talla, $seccion,
                       $fotosJson, $idCategoria, $idLocal, fechaHoraColombia()]);
        $idProducto = (int)$db->lastInsertId();

        // Avisar a quienes tienen este local en favoritos (Issue #33)
        try {
            $stFav = $db->prepare(
                "SELECT DISTINCT iduser FROM favorito
                 WHERE idLocal = ? AND iduser <> ?"
            );
            $stFav->execute([$idLocal, $_SESSION['iduser']]);
            $insNotif = $db->prepare(
                "INSERT INTO notificacion (iduser, tipoNotific, mensaje, urlDestino)
                 VALUES (?, 'producto_nuevo', ?, ?)"
            );
            $mensajeNotif = mb_substr("Nuevo producto «{$nomProducto}» en un local que tienes en favoritos.", 0, 200);
            $urlNotif     = '/galezarzal/catalogo/catalogo.php?id=' . $idProducto;
            foreach ($stFav->fetchAll(PDO::FETCH_COLUMN) as $idComprador) {
                $insNotif->execute([(int)$idComprador, $mensajeNotif, $urlNotif]);
            }
        } catch (PDOException $e) {
            // El producto ya quedó guardado: si falla el aviso, solo se registra
            registrarError('Notificar producto nuevo: ' . $e->getMessage());
        }

        flash('exito', "Producto «{$nomProducto}» agregado correctamente.");
        header('Location: ' . BASE_PATH . '/local/miLocal.php');
        exit;
    }
}

$paginaActiva = 'milocal';
$tituloPagina = 'Agregar producto';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="hero" style="padding:1.5rem 2rem;">
  <h1 class="texto-2xl">Agregar nuevo producto</h1>
  <p class="texto-sm" style="color:#aaa;margin-top:.2rem">Completa la información del producto.</p>
</section>

<section class="seccion" style="max-width:680px;">
  <div class="form-wrap" style="max-width:100%;">
    <h2 class="form-titulo">Datos del producto</h2>
    <?php if ($error): ?>
      <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="campo-nomProducto">Nombre del producto *</label>
        <input id="campo-nomProducto" type="text" name="nomProducto" placeholder="Ej: Vestido floral primavera"
               required minlength="2" maxlength="80" value="<?= htmlspecialchars($_POST['nomProducto'] ?? '') ?>">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="campo-idcategoria">Categoría *</label>
          <select id="campo-idcategoria" name="idcategoria" required>
            <option value="">Selecciona…</option>
            <?php foreach ($categorias as $c): ?>
            <option value="<?= $c['idcategoria'] ?>"
              <?= (isset($_POST['idcategoria']) && $_POST['idcategoria'] == $c['idcategoria']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nomCategoria']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="campo-precio">Precio (COP) *</label>
          <input id="campo-precio" type="number" name="precio" min="1" max="99999999" step="any" placeholder="Ej: 45000"
                 required value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="campo-talla">Tallas disponibles</label>
          <input id="campo-talla" type="text" name="talla" placeholder="S, M, L, XL..." maxlength="30"
                 value="<?= htmlspecialchars($_POST['talla'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="campo-seccion">Sección</label>
          <select id="campo-seccion" name="seccion">
            <option value="">Selecciona...</option>
            <?php foreach ($secciones as $s): ?>
            <option value="<?= $s ?>" <?= (($_POST['seccion'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="campo-describProducto">Descripción</label>
        <textarea id="campo-describProducto" name="describProducto" rows="3" maxlength="200"
                  placeholder="Describe el producto, material, ocasión de uso..."><?= htmlspecialchars($_POST['describProducto'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="campo-fotoArchivo">Foto del producto <span style="font-weight:400;color:#aaa;">(JPG, PNG o WebP, máx. 8 MB)</span></label>
        <input id="campo-fotoArchivo" type="file" name="fotoArchivo" accept="image/jpeg,image/png,image/webp">
        <small class="texto-sm" style="color:var(--gris-texto)">Puedes tomarla con el celular: se guarda reducida para que cargue rápido.</small>
      </div>

      <div class="form-group">
        <label for="campo-fotosUrl">Otras fotos <span style="font-weight:400;color:#aaa;">(opcional, URL — ej. Imgur, Google Photos)</span></label>
        <textarea id="campo-fotosUrl" name="fotosUrl" rows="2"
                  placeholder="https://i.imgur.com/foto1.jpg, https://i.imgur.com/foto2.jpg"><?= htmlspecialchars($_POST['fotosUrl'] ?? '') ?></textarea>
        <small class="texto-sm" style="color:var(--gris-texto)">Separa múltiples URLs con comas. Deben empezar por http:// o https://</small>
      </div>

      <div class="form-acciones">
        <button type="submit" class="btn-primary">Guardar producto</button>
        <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/local/miLocal.php" class="btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
