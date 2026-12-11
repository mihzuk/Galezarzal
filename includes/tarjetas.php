<?php

// ============================================================
//  GALEZARZAL — Tarjetas de producto (#60) y de local (#59)
//  Una sola tarjeta de cada tipo para todo el sitio.
//  Estilos: «Tarjetas» en assets/css/style.css.
// ============================================================

require_once __DIR__ . '/imagenes.php';
require_once __DIR__ . '/horarios.php';
require_once __DIR__ . '/iconos.php';
require_once __DIR__ . '/mapa.php';

/** Días que un producto lleva la insignia «Nuevo». */
const DIAS_PRODUCTO_NUEVO = 7;

/** Escapa texto para HTML. */
function eTarjeta(?string $texto): string
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

/** «$85.000» */
function precioTarjeta($precio): string
{
    return '$' . number_format((float)$precio, 0, ',', '.');
}

/**
 * ¿Se publicó hace menos de 7 días?
 * Sin fecha (productos anteriores a la columna o de demostración) no es nuevo.
 */
function esProductoNuevo(?string $fechaPublicacion, ?DateTimeInterface $ahora = null): bool
{
    if ($fechaPublicacion === null || trim($fechaPublicacion) === '') {
        return false;
    }
    $zona = new DateTimeZone(ZONA_HORARIA_LOCALES);
    try {
        $publicado = new DateTimeImmutable($fechaPublicacion, $zona);
    } catch (Exception $e) {
        return false;
    }
    $ahora = $ahora ?? new DateTimeImmutable('now', $zona);

    return $ahora->getTimestamp() - $publicado->getTimestamp() < DIAS_PRODUCTO_NUEVO * 86400;
}

/** Insignia de la tarjeta de producto: «Agotado» manda sobre «Nuevo». */
function insigniaProducto(array $producto, ?DateTimeInterface $ahora = null): ?array
{
    if (($producto['estado'] ?? '') === 'agotado') {
        return ['Agotado', 'insignia-agotado'];
    }
    if (esProductoNuevo($producto['fechaPublicacion'] ?? null, $ahora)) {
        return ['Nuevo', 'insignia-nuevo'];
    }
    return null;
}

/** Productos que el usuario tiene en favoritos: [idProducto => true]. */
function productosGuardados(PDO $db, ?int $idUsuario): array
{
    if (!$idUsuario) {
        return [];
    }
    $st = $db->prepare('SELECT idProducto FROM favorito WHERE iduser = ? AND idProducto IS NOT NULL');
    $st->execute([$idUsuario]);
    return array_fill_keys(array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN)), true);
}

/** Dirección de la página actual para volver después de guardar. */
function urlVolverTarjeta(): string
{
    return (string)($_SERVER['REQUEST_URI'] ?? (BASE_PATH . '/'));
}

/**
 * Tarjeta de producto (#60).
 *
 * $producto: idProducto, nomProducto, precio, fotosUrl, talla, estado,
 *            nomLocal y fechaPublicacion (si la columna existe).
 * $opciones: 'guardado' => null (sin sesión: sin botón) | true | false,
 *            'volver'   => página a la que se regresa al guardar,
 *            'ahora'    => fecha para las pruebas.
 */
function tarjetaProductoHtml(array $producto, array $opciones = []): string
{
    $id = (int)($producto['idProducto'] ?? 0);
    $nombre = (string)($producto['nomProducto'] ?? '');
    $agotado = ($producto['estado'] ?? '') === 'agotado';
    $fotos = obtenerImagenesProducto($producto['fotosUrl'] ?? null);
    $insignia = insigniaProducto($producto, $opciones['ahora'] ?? null);
    $guardado = $opciones['guardado'] ?? null;
    $talla = trim((string)($producto['talla'] ?? ''));

    $html = '<article class="tarjeta-producto' . ($agotado ? ' agotado' : '') . '" id="producto-' . $id . '">';
    $html .= '<a class="tarjeta-enlace" href="' . eTarjeta(BASE_PATH) . '/catalogo/catalogo.php?id=' . $id . '">';
    $html .= '<span class="tarjeta-producto-foto">'
        . imagenProductoHtml($fotos[0] ?? '', $nombre, '', ['width' => 400, 'height' => 500])
        . '</span>';
    $html .= '<span class="tarjeta-cuerpo">';
    $html .= '<span class="tarjeta-titulo">' . eTarjeta($nombre) . '</span>';
    $html .= '<span class="tarjeta-precio">' . precioTarjeta($producto['precio'] ?? 0) . '</span>';
    $html .= '<span class="tarjeta-dato">Tallas: ' . eTarjeta($talla !== '' ? $talla : 'Única') . '</span>';
    if (!empty($producto['nomLocal'])) {
        $html .= '<span class="tarjeta-dato con-icono">' . icono('store') . eTarjeta($producto['nomLocal']) . '</span>';
    }
    $html .= '</span></a>';

    if ($insignia) {
        $html .= '<span class="tarjeta-insignia ' . $insignia[1] . '">' . $insignia[0] . '</span>';
    }

    if ($guardado !== null) {
        $html .= '<form method="POST" action="' . eTarjeta(BASE_PATH) . '/favoritos/alternarProducto.php" class="tarjeta-guardar-form">'
            . '<input type="hidden" name="idProducto" value="' . $id . '">'
            . '<input type="hidden" name="volver" value="' . eTarjeta($opciones['volver'] ?? urlVolverTarjeta()) . '">'
            . '<button type="submit" class="tarjeta-guardar" aria-pressed="' . ($guardado ? 'true' : 'false') . '"'
            . ' aria-label="' . ($guardado ? 'Quitar ' : 'Guardar ') . eTarjeta($nombre) . ($guardado ? ' de favoritos' : ' en favoritos') . '">'
            . icono('heart') . '<span>' . ($guardado ? 'Guardado' : 'Guardar') . '</span>'
            . '</button></form>';
    }

    return $html . '</article>';
}

/**
 * Completa los locales con lo que necesita su tarjeta (#59):
 * categoría más frecuente, productos disponibles y horario.
 */
function completarLocales(PDO $db, array $locales): array
{
    $ids = array_values(array_unique(array_map(static fn($l) => (int)$l['idLocal'], $locales)));
    if (!$ids) {
        return $locales;
    }
    $marcas = implode(',', array_fill(0, count($ids), '?'));
    $st = $db->prepare(
        "SELECT l.idLocal,
                h.horarioApertura, h.horarioCierre, h.diasDisponibles,
                (SELECT COUNT(*) FROM producto p
                  WHERE p.idLocal = l.idLocal AND p.estado = 'disponible') AS totalProductos,
                (SELECT cat.nomCategoria
                   FROM producto p JOIN categoria cat ON cat.idcategoria = p.idcategoria
                  WHERE p.idLocal = l.idLocal AND p.estado <> 'inactivo'
                  GROUP BY cat.idcategoria, cat.nomCategoria
                  ORDER BY COUNT(*) DESC, cat.nomCategoria
                  LIMIT 1) AS categoria
           FROM local l
           LEFT JOIN horario h ON h.idHorario = l.idHorario
          WHERE l.idLocal IN ($marcas)"
    );
    $st->execute($ids);
    $extra = [];
    foreach ($st->fetchAll() as $fila) {
        $extra[(int)$fila['idLocal']] = $fila;
    }
    foreach ($locales as &$local) {
        $local = array_merge($local, $extra[(int)$local['idLocal']] ?? []);
    }
    unset($local);

    return $locales;
}

/** Primera letra del nombre, en mayúscula: «el niche store» → «E». */
function inicialLocal(string $nombre): string
{
    $nombre = trim($nombre);
    return $nombre === '' ? '?' : mb_strtoupper(mb_substr($nombre, 0, 1));
}

/** «24 productos», «1 producto» o «Pronto con productos». */
function textoProductosLocal(int $total): string
{
    if ($total <= 0) {
        return 'Pronto con productos';
    }
    return $total . ($total === 1 ? ' producto' : ' productos');
}

/**
 * Tarjeta de local (#59).
 *
 * $local: idLocal, nomLocal, ubiLocal y lo que agrega completarLocales().
 * $opciones: 'acciones' => HTML que va al pie (por ejemplo en Favoritos),
 *            'ahora'    => fecha para las pruebas.
 */
function tarjetaLocalHtml(array $local, array $opciones = []): string
{
    $id = (int)($local['idLocal'] ?? 0);
    $nombre = (string)($local['nomLocal'] ?? '');
    [$categoria, $claseCategoria] = categoriaMapa($local['categoria'] ?? null);
    $dias = (string)($local['diasDisponibles'] ?? '');
    $tieneHorario = $dias !== '';
    $abierto = $tieneHorario && estaAbierto(
        $dias,
        $local['horarioApertura'] ?? '08:00',
        $local['horarioCierre'] ?? '18:00',
        $opciones['ahora'] ?? null
    );
    $ubicacion = trim((string)($local['ubiLocal'] ?? ''));

    $html = '<article class="tarjeta-local" id="local-' . $id . '">';
    $html .= '<a class="tarjeta-enlace" href="' . eTarjeta(BASE_PATH) . '/local/verLocal.php?id=' . $id . '">';
    $html .= '<span class="tarjeta-local-imagen cat-' . $claseCategoria . '" aria-hidden="true">'
        . '<span class="tarjeta-local-inicial">' . eTarjeta(inicialLocal($nombre)) . '</span></span>';
    $html .= '<span class="tarjeta-cuerpo">';
    $html .= '<span class="tarjeta-categoria">' . eTarjeta($categoria) . '</span>';
    $html .= '<span class="tarjeta-titulo">' . eTarjeta($nombre) . '</span>';
    if ($ubicacion !== '') {
        $html .= '<span class="tarjeta-dato con-icono">' . icono('map-pin') . eTarjeta($ubicacion) . '</span>';
    }
    $html .= '<span class="tarjeta-dato con-icono">' . icono('package')
        . textoProductosLocal((int)($local['totalProductos'] ?? 0)) . '</span>';
    $html .= '</span></a>';

    if ($tieneHorario) {
        $html .= '<span class="tarjeta-insignia ' . ($abierto ? 'insignia-abierto' : 'insignia-cerrado') . '">'
            . ($abierto ? 'Abierto ahora' : 'Cerrado') . '</span>';
    }

    if (!empty($opciones['acciones'])) {
        $html .= '<div class="tarjeta-acciones">' . $opciones['acciones'] . '</div>';
    }

    return $html . '</article>';
}
