<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/horarios.php';

final class HorariosTest extends TestCase
{
    public function testDiasSeguidos(): void
    {
        self::assertSame('Lun a Sáb', formatoDias('LUN,MAR,MIE,JUE,VIE,SAB'));
        self::assertSame('Todos los días', formatoDias('LUN,MAR,MIE,JUE,VIE,SAB,DOM'));
    }

    public function testDiasSueltosYGrupos(): void
    {
        self::assertSame('Lun, Mié y Vie', formatoDias('LUN,MIE,VIE'));
        self::assertSame('Lun a Mié, Vie y Sáb', formatoDias('LUN,MAR,MIE,VIE,SAB'));
        self::assertSame('Sáb', formatoDias('SAB'));
        self::assertSame('', formatoDias(''));
    }

    public function testHoras(): void
    {
        self::assertSame('8:00 a. m.', formatoHora('08:00:00'));
        self::assertSame('6:00 p. m.', formatoHora('18:00:00'));
        self::assertSame('12:00 p. m.', formatoHora('12:00'));
        self::assertSame('12:30 a. m.', formatoHora('00:30:00'));
    }

    public function testHorarioLegibleDelIssue(): void
    {
        self::assertSame(
            'Lun a Sáb · 8:00 a. m. – 6:00 p. m.',
            horarioLegible('LUN,MAR,MIE,JUE,VIE,SAB', '08:00:00', '18:00:00')
        );
    }

    public function testAbiertoAhora(): void
    {
        $zona = new DateTimeZone('America/Bogota');
        $dias = 'LUN,MAR,MIE,JUE,VIE,SAB';

        // 2026-12-10 es jueves
        self::assertTrue(estaAbierto($dias, '08:00:00', '18:00:00', new DateTimeImmutable('2026-12-10 10:00', $zona)));
        self::assertFalse(estaAbierto($dias, '08:00:00', '18:00:00', new DateTimeImmutable('2026-12-10 18:00', $zona)));
        self::assertFalse(estaAbierto($dias, '08:00:00', '18:00:00', new DateTimeImmutable('2026-12-10 07:59', $zona)));
        // 2026-12-13 es domingo
        self::assertFalse(estaAbierto($dias, '08:00:00', '18:00:00', new DateTimeImmutable('2026-12-13 10:00', $zona)));
    }
}
