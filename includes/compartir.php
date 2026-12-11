<?php

// ============================================================
//  GALEZARZAL — Vista previa al compartir (#63)
//  WhatsApp, Facebook y otros leen las etiquetas Open Graph
//  (og:title, og:description, og:image, og:url) para armar la
//  vista previa del enlace. Las URL deben ser absolutas.
// ============================================================

/** Imagen general de Galezarzal para la vista previa (1200 × 630). */
const IMAGEN_COMPARTIR = '/assets/img/compartir.png';

/** Origen del sitio (esquema y dominio) tomado de APP_URL, sin la carpeta. */
function origenSitio(): string
{
    $partes = parse_url(APP_URL);
    $origen = ($partes['scheme'] ?? 'https') . '://' . ($partes['host'] ?? 'localhost');
    if (!empty($partes['port'])) {
        $origen .= ':' . $partes['port'];
    }
    return $origen;
}

/**
 * Convierte una ruta en URL absoluta.
 * - «https://…» o «http://…» se deja igual.
 * - «/galezarzal/assets/…» (con la carpeta) se completa con el origen.
 * - «assets/…» (relativa a la instalación) se completa con APP_URL.
 */
function urlAbsoluta(string $ruta): string
{
    if ($ruta === '') {
        return APP_URL . '/';
    }
    if (preg_match('#^https?://#i', $ruta)) {
        return $ruta;
    }
    if ($ruta[0] === '/') {
        return origenSitio() . $ruta;
    }
    return APP_URL . '/' . ltrim($ruta, '/');
}

/** URL absoluta de la página actual, para og:url y el botón «Compartir». */
function urlPaginaActual(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? (BASE_PATH . '/');
    // Se quitan los parámetros que no cambian el contenido (por ejemplo «guardado»)
    $partes = parse_url($uri);
    $ruta = $partes['path'] ?? '/';
    parse_str($partes['query'] ?? '', $params);
    unset($params['guardado']);
    $query = http_build_query($params);
    return origenSitio() . $ruta . ($query !== '' ? '?' . $query : '');
}

/** Recorta un texto para la descripción (unos 160 caracteres, sin cortar palabras). */
function descripcionCorta(string $texto, int $max = 160): string
{
    $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($texto)) ?? '');
    if (mb_strlen($texto) <= $max) {
        return $texto;
    }
    $corte = mb_substr($texto, 0, $max - 1);
    $espacio = mb_strrpos($corte, ' ');
    if ($espacio !== false && $espacio > $max * 0.6) {
        $corte = mb_substr($corte, 0, $espacio);
    }
    return rtrim($corte, " ,.;:") . '…';
}

/**
 * Etiquetas <meta> de la página: descripción, Open Graph y tarjeta grande.
 * $imagen vacía usa la imagen general de Galezarzal.
 */
function etiquetasCompartir(string $titulo, string $descripcion, string $imagen = '', string $tipo = 'website'): string
{
    $e = static fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $esGeneral = $imagen === '';
    $imagenAbs = urlAbsoluta($esGeneral ? BASE_PATH . IMAGEN_COMPARTIR : $imagen);

    $html  = '<meta name="description" content="' . $e($descripcion) . '">' . "\n";
    $html .= '  <meta property="og:site_name" content="' . $e(nombreSitio()) . '">' . "\n";
    $html .= '  <meta property="og:locale" content="es_CO">' . "\n";
    $html .= '  <meta property="og:type" content="' . $e($tipo) . '">' . "\n";
    $html .= '  <meta property="og:title" content="' . $e($titulo) . '">' . "\n";
    $html .= '  <meta property="og:description" content="' . $e($descripcion) . '">' . "\n";
    $html .= '  <meta property="og:url" content="' . $e(urlPaginaActual()) . '">' . "\n";
    $html .= '  <meta property="og:image" content="' . $e($imagenAbs) . '">' . "\n";
    if ($esGeneral) {
        $html .= '  <meta property="og:image:width" content="1200">' . "\n";
        $html .= '  <meta property="og:image:height" content="630">' . "\n";
    }
    $html .= '  <meta property="og:image:alt" content="' . $e($titulo) . '">' . "\n";
    $html .= '  <meta name="twitter:card" content="summary_large_image">' . "\n";
    return $html;
}
