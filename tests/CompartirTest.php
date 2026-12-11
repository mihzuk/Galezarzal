<?php

use PHPUnit\Framework\TestCase;

if (!defined('APP_URL')) {
    define('APP_URL', 'https://galezarzal.onrender.com/galezarzal');
}
if (!defined('BASE_PATH')) {
    define('BASE_PATH', '/galezarzal');
}
if (!function_exists('nombreSitio')) {
    function nombreSitio(): string
    {
        return 'GaleZarzal';
    }
}

require_once __DIR__ . '/../includes/compartir.php';

final class CompartirTest extends TestCase
{
    public function testUrlAbsolutaConCarpeta(): void
    {
        $origen = origenSitio();
        self::assertSame($origen . '/galezarzal/assets/img/demo/blusa.jpg', urlAbsoluta('/galezarzal/assets/img/demo/blusa.jpg'));
    }

    public function testUrlExternaSeDejaIgual(): void
    {
        self::assertSame('https://i.imgur.com/abc.jpg', urlAbsoluta('https://i.imgur.com/abc.jpg'));
    }

    public function testRutaRelativaUsaAppUrl(): void
    {
        self::assertSame(APP_URL . '/assets/img/compartir.png', urlAbsoluta('assets/img/compartir.png'));
    }

    public function testProductoSinFotoUsaLaImagenGeneral(): void
    {
        $html = etiquetasCompartir('Blusa casual', 'Blusa casual por $45.000', '');

        self::assertStringContainsString('property="og:image" content="' . origenSitio() . BASE_PATH . '/assets/img/compartir.png"', $html);
        self::assertStringContainsString('og:image:width" content="1200"', $html);
    }

    public function testProductoConFotoYEscape(): void
    {
        $html = etiquetasCompartir('Blusa "casual"', 'Precio $45.000', '/galezarzal/assets/img/demo/blusa.jpg', 'product');

        self::assertStringContainsString('og:title" content="Blusa &quot;casual&quot;"', $html);
        self::assertStringContainsString('og:type" content="product"', $html);
        self::assertStringContainsString('/galezarzal/assets/img/demo/blusa.jpg"', $html);
        self::assertStringContainsString('name="description" content="Precio $45.000"', $html);
    }

    public function testDescripcionCorta(): void
    {
        $texto = str_repeat('palabra ', 40);
        $corta = descripcionCorta($texto, 60);

        self::assertLessThanOrEqual(60, mb_strlen($corta));
        self::assertStringEndsWith('…', $corta);
        self::assertSame('Corta', descripcionCorta('  Corta  '));
    }
}
