<?php
// ============================================================
//  GALEZARZAL — Subir la foto de un producto (#68)
//
//  La foto que sube el vendedor se guarda reducida para que cargue
//  rápido con datos móviles: como máximo 1200 px en su lado más
//  largo y en JPEG con calidad 80. Siempre se vuelve a dibujar con
//  GD, así que el archivo guardado es una imagen limpia (sin código
//  escondido ni datos EXIF como la ubicación del celular).
// ============================================================

const FOTO_LADO_MAXIMO     = 1200;
const FOTO_CALIDAD_JPEG    = 80;
const FOTO_PESO_MAXIMO     = 8 * 1024 * 1024;   // 8 MB
const FOTO_PIXELES_MAXIMOS = 40000000;          // 40 megapíxeles
const CARPETA_FOTOS_PRODUCTO = 'uploads/productos';

/**
 * Medidas que debe tener la foto para que su lado más largo no pase
 * de $maximo, sin deformarla. Si ya es pequeña, no se agranda.
 *
 * @return array{0:int,1:int} [ancho, alto]
 */
function medidasReducidas(int $ancho, int $alto, int $maximo = FOTO_LADO_MAXIMO): array
{
    $mayor = max($ancho, $alto);
    if ($mayor <= $maximo) {
        return [$ancho, $alto];
    }
    $factor = $maximo / $mayor;
    return [max(1, (int)round($ancho * $factor)), max(1, (int)round($alto * $factor))];
}

/**
 * Lee la imagen de $origen, la reduce y la guarda como JPEG en $destino.
 * Devuelve '' si todo salió bien o el mensaje de error para el usuario.
 */
function guardarFotoReducida(string $origen, string $destino): string
{
    if (!function_exists('imagecreatetruecolor')) {
        registrarErrorSubida('La extensión GD de PHP no está instalada.');
        return 'No pudimos procesar la foto en este momento. Usa un enlace por ahora.';
    }

    $info = @getimagesize($origen);
    $tipos = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
    if ($info === false || !in_array($info[2], $tipos, true)) {
        return 'La foto debe ser una imagen JPG, PNG o WebP.';
    }
    [$ancho, $alto] = $info;
    if ($ancho < 1 || $alto < 1 || $ancho * $alto > FOTO_PIXELES_MAXIMOS) {
        return 'La foto es demasiado grande. Usa una de 40 megapíxeles o menos.';
    }

    // Una foto de celular abierta en memoria ocupa varias decenas de MB
    $limite = ini_get('memory_limit');
    if ($limite !== '-1' && $limite !== false) {
        @ini_set('memory_limit', '256M');
    }

    $imagen = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($origen),
        IMAGETYPE_PNG  => @imagecreatefrompng($origen),
        IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($origen) : false,
    };
    if ($imagen === false) {
        return 'No pudimos leer la foto. Prueba con otra imagen.';
    }

    if ($info[2] === IMAGETYPE_JPEG) {
        $imagen = enderezarFoto($imagen, $origen);
        $ancho  = imagesx($imagen);
        $alto   = imagesy($imagen);
    }

    [$nuevoAncho, $nuevoAlto] = medidasReducidas($ancho, $alto);
    $lienzo = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
    // JPEG no tiene transparencia: lo transparente de un PNG queda blanco
    imagefill($lienzo, 0, 0, imagecolorallocate($lienzo, 255, 255, 255));
    imagecopyresampled($lienzo, $imagen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
    imageinterlace($lienzo, true); // JPEG progresivo: se ve algo mientras termina de bajar

    $carpeta = dirname($destino);
    if (!is_dir($carpeta) && !@mkdir($carpeta, 0755, true) && !is_dir($carpeta)) {
        registrarErrorSubida("No se pudo crear la carpeta {$carpeta}.");
        return 'No pudimos guardar la foto en este momento. Usa un enlace por ahora.';
    }
    if (!@imagejpeg($lienzo, $destino, FOTO_CALIDAD_JPEG)) {
        registrarErrorSubida("No se pudo escribir {$destino}.");
        return 'No pudimos guardar la foto en este momento. Usa un enlace por ahora.';
    }
    return '';
}

/**
 * Las fotos de celular suelen venir acostadas con una marca EXIF que
 * dice cómo girarlas. Como al guardar se pierde el EXIF, se gira aquí.
 */
function enderezarFoto(GdImage $imagen, string $ruta): GdImage
{
    if (!function_exists('exif_read_data')) {
        return $imagen;
    }
    $exif = @exif_read_data($ruta);
    $giro = match ((int)($exif['Orientation'] ?? 1)) {
        3 => 180,
        6 => -90,
        8 => 90,
        default => 0,
    };
    if ($giro === 0) {
        return $imagen;
    }
    $girada = imagerotate($imagen, $giro, 0);
    return $girada === false ? $imagen : $girada;
}

/**
 * Procesa el campo de archivo del formulario de producto.
 * Si no se eligió ninguna foto devuelve ruta '' y error ''.
 *
 * @return array{ruta:string,error:string} ruta relativa al sitio, p. ej. uploads/productos/ab12….jpg
 */
function subirFotoProducto(?array $archivo): array
{
    $sinFoto = ['ruta' => '', 'error' => ''];
    if ($archivo === null || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $sinFoto;
    }
    if (is_array($archivo['error'])) {
        return ['ruta' => '', 'error' => 'Sube una sola foto a la vez.'];
    }

    $codigo = (int)$archivo['error'];
    if ($codigo === UPLOAD_ERR_INI_SIZE || $codigo === UPLOAD_ERR_FORM_SIZE
        || (int)($archivo['size'] ?? 0) > FOTO_PESO_MAXIMO) {
        return ['ruta' => '', 'error' => 'La foto pesa más de 8 MB. Elige una más liviana.'];
    }
    if ($codigo !== UPLOAD_ERR_OK || !is_uploaded_file((string)($archivo['tmp_name'] ?? ''))) {
        registrarErrorSubida("Subida fallida, código {$codigo}.");
        return ['ruta' => '', 'error' => 'No se pudo subir la foto. Inténtalo de nuevo.'];
    }

    $ruta  = CARPETA_FOTOS_PRODUCTO . '/' . bin2hex(random_bytes(16)) . '.jpg';
    $error = guardarFotoReducida($archivo['tmp_name'], dirname(__DIR__) . '/' . $ruta);
    return $error === '' ? ['ruta' => $ruta, 'error' => ''] : ['ruta' => '', 'error' => $error];
}

/** Anota el problema en logs/errores.log si está disponible. */
function registrarErrorSubida(string $mensaje): void
{
    if (function_exists('registrarError')) {
        registrarError('Subir foto: ' . $mensaje);
    } else {
        error_log('Galezarzal subir foto: ' . $mensaje);
    }
}
