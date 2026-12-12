<?php

/**
 * Fotos guardadas en el propio sitio: las de demostración y las que
 * suben los vendedores, ya reducidas (#68). Solo se aceptan nombres
 * con esta forma exacta, así nadie puede apuntar a otro archivo.
 */
function esRutaFotoPropia(string $foto): bool
{
    return (bool)preg_match('~^assets/img/demo/[a-z0-9-]+\.(jpg|jpeg|png|webp)$~D', $foto)
        || (bool)preg_match('~^uploads/productos/[a-f0-9]{32}\.jpg$~D', $foto);
}

/**
 * Resuelve las rutas de imágenes locales de demostración.
 * Conserva la compatibilidad con fotografías externas.
 */
function resolverImagenProducto(string $foto): string
{
    $foto = trim($foto);

    if (esRutaFotoPropia($foto)) {
        return BASE_PATH . '/' . $foto;
    }

    if (
        filter_var($foto, FILTER_VALIDATE_URL)
        && in_array(
            strtolower(parse_url($foto, PHP_URL_SCHEME) ?? ''),
            ['http', 'https'],
            true
        )
    ) {
        return $foto;
    }

    return '';
}

/**
 * Ruta de la imagen de respaldo para productos sin foto (#52).
 */
function urlImagenRespaldoProducto(): string
{
    return BASE_PATH . '/assets/img/producto-sin-foto.svg';
}

/**
 * Etiqueta <img> de un producto con imagen de respaldo (#52).
 * Si no hay foto se muestra el respaldo; si la foto no carga,
 * el navegador la cambia por el respaldo en vez del ícono roto.
 */
function imagenProductoHtml(string $url, string $alt, string $estilo = '', array $atributos = []): string
{
    $respaldo = urlImagenRespaldoProducto();
    $src = $url !== '' ? $url : $respaldo;

    $html = '<img src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"'
        . ' alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '"';
    // Sin estilo no se escribe style="": la presentación va en clases de style.css (#66).
    if ($estilo !== '') {
        $html .= ' style="' . htmlspecialchars($estilo, ENT_QUOTES, 'UTF-8') . '"';
    }

    // Por defecto la imagen se descarga solo cuando va a verse (#68).
    // Se puede cambiar, por ejemplo ['loading' => 'eager'] para la foto principal.
    $atributos += ['loading' => 'lazy', 'decoding' => 'async'];

    // Atributos extra, por ejemplo id, class, width o height (#62, #68).
    foreach ($atributos as $nombre => $valor) {
        if (preg_match('/^[a-z][a-z0-9-]*$/', (string)$nombre) && $nombre !== 'onerror') {
            $html .= ' ' . $nombre . '="' . htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') . '"';
        }
    }

    if ($url !== '') {
        $js = 'this.onerror=null;this.src=' . json_encode($respaldo, JSON_UNESCAPED_SLASHES) . ';';
        $html .= ' onerror="' . htmlspecialchars($js, ENT_QUOTES, 'UTF-8') . '"';
    }

    return $html . '>';
}

/**
 * Obtiene las imágenes válidas de un producto.
 */
function obtenerImagenesProducto(?string $json): array
{
    $fotos = json_decode($json ?? '[]', true);

    if (!is_array($fotos)) {
        return [];
    }

    $resultado = [];

    foreach ($fotos as $foto) {
        if (!is_string($foto)) {
            continue;
        }

        $url = resolverImagenProducto($foto);

        if ($url !== '') {
            $resultado[] = $url;
        }
    }

    return $resultado;
}
