<?php

/**
 * Resuelve las rutas de imágenes locales de demostración.
 * Conserva la compatibilidad con fotografías externas.
 */
function resolverImagenProducto(string $foto): string
{
    $foto = trim($foto);

    if (preg_match(
        '~^assets/img/demo/[a-z0-9-]+\.(jpg|jpeg|png|webp)$~D',
        $foto
    )) {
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
