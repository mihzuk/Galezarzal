<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/busqueda.php';

final class BusquedaTest extends TestCase
{
    public function testQuitaElPlural(): void
    {
        self::assertSame('Jean', raizPalabra('Jeans'));
        self::assertSame('vestido', raizPalabra('vestidos'));
        self::assertSame('pantalon', raizPalabra('pantalones'));
    }

    public function testDejaIgualElSingularYLasPalabrasCortas(): void
    {
        self::assertSame('camisa', raizPalabra('camisa'));
        self::assertSame('pantalón', raizPalabra('pantalón'));
        self::assertSame('mes', raizPalabra('mes'));
    }

    public function testLaRaizSigueDentroDelNombre(): void
    {
        self::assertStringContainsString(raizPalabra('tenis'), 'tenis urbanos');
        self::assertStringContainsString(raizPalabra('trajes'), 'traje de baño');
    }

    public function testUnPatronPorPalabra(): void
    {
        self::assertSame(['%camisa%', '%blanca%'], patronesBusqueda('  camisas   blancas '));
        self::assertSame([], patronesBusqueda('   '));
        self::assertCount(MAX_PALABRAS_BUSQUEDA, patronesBusqueda(str_repeat('ropa ', 50)));
    }

    public function testEscapaLosComodines(): void
    {
        self::assertSame(['%100\\%%'], patronesBusqueda('100%'));
        self::assertSame(['%a\\_b%'], patronesBusqueda('a_b'));
    }
}
