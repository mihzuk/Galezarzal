<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/mapa.php';

final class MapaTest extends TestCase
{
    public function testNumeroDePuesto(): void
    {
        self::assertSame(5, numeroPuesto('Local 5'));
        self::assertSame(1, numeroPuesto('Local demo 01'));
        self::assertSame(12, numeroPuesto('Puesto 12B, pasillo central'));
        self::assertNull(numeroPuesto('Segundo piso'));
        self::assertNull(numeroPuesto('Local 0'));
        self::assertNull(numeroPuesto('Local 61'));
        self::assertNull(numeroPuesto(null));
    }

    public function testHaySesentaPuestos(): void
    {
        $puestos = puestosGaleria();

        self::assertCount(TOTAL_PUESTOS, $puestos);
        self::assertSame([22, 22, 7, 8], $puestos[1]);
    }

    public function testUbicarLocalesYEstadoAbierto(): void
    {
        $martes10am = new DateTimeImmutable('2026-12-08 10:00', new DateTimeZone('America/Bogota'));
        $filas = [
            ['idLocal' => 7, 'nomLocal' => 'el niche store', 'ubiLocal' => 'Local 5', 'categoria' => 'Ropa Deportiva',
             'horarioApertura' => '08:00:00', 'horarioCierre' => '18:00:00', 'diasDisponibles' => 'LUN,MAR,MIE,JUE,VIE,SAB'],
            ['idLocal' => 8, 'nomLocal' => 'Repetido', 'ubiLocal' => 'Local 5', 'categoria' => 'Calzado',
             'horarioApertura' => null, 'horarioCierre' => null, 'diasDisponibles' => null],
            ['idLocal' => 9, 'nomLocal' => 'Sin número', 'ubiLocal' => 'Segundo piso', 'categoria' => 'Calzado',
             'horarioApertura' => null, 'horarioCierre' => null, 'diasDisponibles' => null],
        ];

        $mapa = ubicarLocales($filas, $martes10am);

        self::assertSame([5], array_keys($mapa));
        self::assertSame('el niche store', $mapa[5]['nombre']);
        self::assertSame('Deportiva', $mapa[5]['categoria']);
        self::assertTrue($mapa[5]['abierto']);
    }

    public function testPuestoSinLocalNoSeEnfoca(): void
    {
        $svg = svgMapa([5 => ['id' => 7, 'nombre' => 'el niche store', 'ubicacion' => 'Local 5', 'categoria' => 'Deportiva',
                              'clase' => 'deport', 'abierto' => true, 'horario' => '']]);

        self::assertStringContainsString('data-puesto="5"', $svg);
        self::assertStringContainsString('tabindex="0"', $svg);
        self::assertSame(1, substr_count($svg, 'tabindex="0"'));
        self::assertStringContainsString('Puesto 5: el niche store, Deportiva, Abierto ahora', $svg);
    }

    public function testVistaPreviaNoEsInteractiva(): void
    {
        $svg = svgMapa([1 => ['id' => 1, 'nombre' => 'A', 'ubicacion' => 'Local 1', 'categoria' => 'Mujer',
                              'clase' => 'mujer', 'abierto' => false, 'horario' => '']], false);

        self::assertStringNotContainsString('tabindex', $svg);
        self::assertStringContainsString('aria-hidden="true"', $svg);
    }
}
