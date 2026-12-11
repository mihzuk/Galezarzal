<?php

use PHPUnit\Framework\TestCase;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', '/galezarzal');
}

require_once __DIR__ . '/../includes/imagenes.php';

final class ImagenesTest extends TestCase
{
    public function testSinFotoMuestraElRespaldo(): void
    {
        $html = imagenProductoHtml('', 'Camisa', 'height:140px;');

        self::assertStringContainsString('src="/galezarzal/assets/img/producto-sin-foto.svg"', $html);
        self::assertStringNotContainsString('onerror', $html);
    }

    public function testFotoQueNoCargaCambiaAlRespaldo(): void
    {
        $html = imagenProductoHtml('https://example.com/no-existe.jpg', 'Camisa', 'height:140px;');

        self::assertStringContainsString('src="https://example.com/no-existe.jpg"', $html);
        self::assertStringContainsString('onerror="this.onerror=null;this.src=&quot;/galezarzal/assets/img/producto-sin-foto.svg&quot;;"', $html);
    }

    public function testAgregaAtributosExtraSinPermitirOnerror(): void
    {
        $html = imagenProductoHtml('', 'Camisa', 'height:140px;', ['id' => 'foto-principal', 'onerror' => 'alert(1)']);

        self::assertStringContainsString('id="foto-principal"', $html);
        self::assertStringNotContainsString('alert(1)', $html);
    }

    public function testCargaDiferidaPorDefecto(): void
    {
        $html = imagenProductoHtml('', 'Camisa', 'height:140px;', ['width' => 400, 'height' => 300]);

        self::assertStringContainsString('loading="lazy"', $html);
        self::assertStringContainsString('decoding="async"', $html);
        self::assertStringContainsString('width="400"', $html);
        self::assertStringContainsString('height="300"', $html);
    }

    public function testLaFotoPrincipalPuedeCargarDeUna(): void
    {
        $html = imagenProductoHtml('', 'Camisa', '', ['loading' => 'eager']);

        self::assertStringContainsString('loading="eager"', $html);
        self::assertStringNotContainsString('loading="lazy"', $html);
    }

    public function testEscapaElTextoAlternativo(): void
    {
        $html = imagenProductoHtml('', '"><script>', 'height:140px;');

        self::assertStringNotContainsString('<script>', $html);
    }

    public function testSinEstiloNoEscribeAtributoStyle(): void
    {
        $html = imagenProductoHtml('', 'Camisa');

        self::assertStringNotContainsString('style=', $html);
    }
}
