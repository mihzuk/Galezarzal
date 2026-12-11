<?php

use PHPUnit\Framework\TestCase;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', '/galezarzal');
}

require_once __DIR__ . '/../includes/tarjetas.php';

/** Tarjeta de producto (#60) y tarjeta de local (#59). */
final class TarjetasTest extends TestCase
{
    private function fecha(string $texto): DateTimeImmutable
    {
        return new DateTimeImmutable($texto, new DateTimeZone('America/Bogota'));
    }

    private function producto(array $cambios = []): array
    {
        return $cambios + [
            'idProducto'       => 7,
            'nomProducto'      => 'Blusa casual',
            'precio'           => '45000.00',
            'fotosUrl'         => '["assets/img/demo/blusa.jpg"]',
            'talla'            => 'S, M, L',
            'estado'           => 'disponible',
            'nomLocal'         => 'Esencia Boutique',
            'fechaPublicacion' => null,
        ];
    }

    private function local(array $cambios = []): array
    {
        return $cambios + [
            'idLocal'         => 6,
            'nomLocal'        => 'el niche store',
            'ubiLocal'        => 'Local 5',
            'categoria'       => 'Ropa Deportiva',
            'totalProductos'  => 24,
            'diasDisponibles' => 'LUN,MAR,MIE,JUE,VIE,SAB',
            'horarioApertura' => '08:00:00',
            'horarioCierre'   => '18:00:00',
        ];
    }

    public function testProductoNuevoSiTieneMenosDeSieteDias(): void
    {
        $hoy = $this->fecha('2026-12-11 10:00');

        self::assertTrue(esProductoNuevo('2026-12-09 10:00:00', $hoy));      // hace 2 días
        self::assertTrue(esProductoNuevo('2026-12-04 10:00:01', $hoy));      // casi 7 días
        self::assertFalse(esProductoNuevo('2026-12-04 10:00:00', $hoy));     // 7 días justos
        self::assertFalse(esProductoNuevo('2026-11-21 10:00:00', $hoy));
        self::assertFalse(esProductoNuevo(null, $hoy));                      // sin fecha
        self::assertFalse(esProductoNuevo('no es fecha', $hoy));
    }

    public function testTarjetaDeProductoNuevo(): void
    {
        $html = tarjetaProductoHtml(
            $this->producto(['fechaPublicacion' => '2026-12-09 09:00:00']),
            ['ahora' => $this->fecha('2026-12-11 10:00')]
        );

        self::assertStringContainsString('insignia-nuevo">Nuevo<', $html);
        self::assertStringContainsString('src="/galezarzal/assets/img/demo/blusa.jpg"', $html);
        self::assertStringContainsString('width="400" height="500"', $html);
        self::assertStringContainsString('tarjeta-precio">$45.000<', $html);
        self::assertStringContainsString('Tallas: S, M, L', $html);
        self::assertStringContainsString('Esencia Boutique', $html);
        self::assertStringContainsString('href="/galezarzal/catalogo/catalogo.php?id=7"', $html);
    }

    public function testAgotadoMandaSobreNuevo(): void
    {
        $html = tarjetaProductoHtml(
            $this->producto(['estado' => 'agotado', 'fechaPublicacion' => '2026-12-10 09:00:00']),
            ['ahora' => $this->fecha('2026-12-11 10:00')]
        );

        self::assertStringContainsString('class="tarjeta-producto agotado"', $html);
        self::assertStringContainsString('insignia-agotado">Agotado<', $html);
        self::assertStringNotContainsString('Nuevo', $html);
    }

    public function testBotonGuardarSoloConSesion(): void
    {
        self::assertStringNotContainsString('tarjeta-guardar', tarjetaProductoHtml($this->producto()));

        $guardar = tarjetaProductoHtml($this->producto(), ['guardado' => false, 'volver' => '/galezarzal/local/buscarProducto.php?q=blusa']);
        self::assertStringContainsString('action="/galezarzal/favoritos/alternarProducto.php"', $guardar);
        self::assertStringContainsString('aria-pressed="false"', $guardar);
        self::assertStringContainsString('<span>Guardar</span>', $guardar);
        self::assertStringContainsString('value="/galezarzal/local/buscarProducto.php?q=blusa"', $guardar);

        $guardado = tarjetaProductoHtml($this->producto(), ['guardado' => true]);
        self::assertStringContainsString('aria-pressed="true"', $guardado);
        self::assertStringContainsString('<span>Guardado</span>', $guardado);
    }

    public function testSinTallaDiceUnica(): void
    {
        self::assertStringContainsString('Tallas: Única', tarjetaProductoHtml($this->producto(['talla' => ''])));
    }

    public function testLocalAbiertoElMartesALasDiez(): void
    {
        $html = tarjetaLocalHtml($this->local(), ['ahora' => $this->fecha('2026-12-08 10:00')]);

        self::assertStringContainsString('insignia-abierto">Abierto ahora<', $html);
    }

    public function testLocalCerradoElDomingo(): void
    {
        $html = tarjetaLocalHtml($this->local(), ['ahora' => $this->fecha('2026-12-13 10:00')]);

        self::assertStringContainsString('insignia-cerrado">Cerrado<', $html);
    }

    public function testImagenConLaInicialSobreElColorDeLaCategoria(): void
    {
        $html = tarjetaLocalHtml($this->local(), ['ahora' => $this->fecha('2026-12-08 10:00')]);

        self::assertStringContainsString('tarjeta-local-imagen cat-deport', $html);
        self::assertStringContainsString('tarjeta-local-inicial">E<', $html);
        self::assertStringContainsString('tarjeta-categoria">Deportiva<', $html);
        self::assertStringContainsString('Local 5', $html);
        self::assertStringContainsString('24 productos', $html);
        self::assertSame('Ñ', inicialLocal('ñapa modas'));
    }

    public function testLocalSinProductos(): void
    {
        $html = tarjetaLocalHtml($this->local(['totalProductos' => 0]));

        self::assertStringContainsString('Pronto con productos', $html);
        self::assertStringNotContainsString('0 productos', $html);
        self::assertSame('1 producto', textoProductosLocal(1));
    }

    public function testLocalSinHorarioNoMuestraEstado(): void
    {
        $html = tarjetaLocalHtml($this->local(['diasDisponibles' => null]));

        self::assertStringNotContainsString('Abierto ahora', $html);
        self::assertStringNotContainsString('Cerrado', $html);
    }
}
