<?php
// ============================================================
//  GALEZARZAL — Guardar o quitar un producto de favoritos
//  desde su tarjeta (#60). Vuelve a la misma página, a la tarjeta.
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';

/** Solo se vuelve a páginas del propio sitio. */
function destinoSeguro(string $volver, int $idProducto): string
{
    $volver = preg_replace('/[\r\n]/', '', $volver);
    $volver = strtok($volver, '#') ?: '';
    $base = BASE_PATH . '/';
    $esPropia = str_starts_with($volver, $base)
        && !str_starts_with($volver, '//')
        && !str_contains($volver, '\\');
    if (!$esPropia) {
        $volver = BASE_PATH . '/catalogo/catalogo.php?id=' . $idProducto;
    }
    return $volver . '#producto-' . $idProducto;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_PATH . '/');
    exit;
}

$idProducto = (int)($_POST['idProducto'] ?? 0);
$destino = destinoSeguro((string)($_POST['volver'] ?? ''), $idProducto);

if (!sesionActiva()) {
    flash('info', 'Inicia sesión para guardar productos en tus favoritos.');
    header('Location: ' . BASE_PATH . '/usuario/ingresarCuenta.php');
    exit;
}

$db = getDB();
$st = $db->prepare("SELECT 1 FROM producto WHERE idProducto = ? AND estado <> 'inactivo'");
$st->execute([$idProducto]);
if (!$st->fetchColumn()) {
    header('Location: ' . BASE_PATH . '/local/buscarProducto.php');
    exit;
}

$st = $db->prepare('SELECT 1 FROM favorito WHERE iduser = ? AND idProducto = ? LIMIT 1');
$st->execute([$_SESSION['iduser'], $idProducto]);
if ($st->fetchColumn()) {
    $db->prepare('DELETE FROM favorito WHERE iduser = ? AND idProducto = ?')
       ->execute([$_SESSION['iduser'], $idProducto]);
} else {
    $db->prepare('INSERT INTO favorito (iduser, idProducto) VALUES (?, ?)')
       ->execute([$_SESSION['iduser'], $idProducto]);
}

header('Location: ' . $destino);
exit;
