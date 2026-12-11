<?php

// ============================================================
//  GALEZARZAL — Horario legible y estado «Abierto ahora» (#61)
// ============================================================

require_once __DIR__ . '/validaciones.php';

/** Zona horaria de la Galería de Zarzal. */
const ZONA_HORARIA_LOCALES = 'America/Bogota';

/** Nombre corto de cada día, en el orden de DIAS_SEMANA. */
const NOMBRES_DIAS = [
    'LUN' => 'Lun',
    'MAR' => 'Mar',
    'MIE' => 'Mié',
    'JUE' => 'Jue',
    'VIE' => 'Vie',
    'SAB' => 'Sáb',
    'DOM' => 'Dom',
];

/**
 * Convierte «LUN,MAR,MIE,JUE,VIE,SAB» en «Lun a Sáb».
 * Los días seguidos se agrupan («Lun a Mié, Vie y Sáb»).
 */
function formatoDias(string $dias): string
{
    $marcados = array_map('trim', explode(',', strtoupper($dias)));
    $indices = [];
    foreach (DIAS_SEMANA as $i => $codigo) {
        if (in_array($codigo, $marcados, true)) {
            $indices[] = $i;
        }
    }

    if (!$indices) {
        return '';
    }
    if (count($indices) === 7) {
        return 'Todos los días';
    }

    // Agrupa los días consecutivos
    $grupos = [];
    $inicio = $anterior = $indices[0];
    foreach (array_slice($indices, 1) as $i) {
        if ($i !== $anterior + 1) {
            $grupos[] = [$inicio, $anterior];
            $inicio = $i;
        }
        $anterior = $i;
    }
    $grupos[] = [$inicio, $anterior];

    $partes = [];
    foreach ($grupos as [$desde, $hasta]) {
        $nombreDesde = NOMBRES_DIAS[DIAS_SEMANA[$desde]];
        $nombreHasta = NOMBRES_DIAS[DIAS_SEMANA[$hasta]];
        if ($desde === $hasta) {
            $partes[] = $nombreDesde;
        } elseif ($hasta === $desde + 1) {
            $partes[] = $nombreDesde;
            $partes[] = $nombreHasta;
        } else {
            $partes[] = $nombreDesde . ' a ' . $nombreHasta;
        }
    }

    if (count($partes) === 1) {
        return $partes[0];
    }
    $ultima = array_pop($partes);
    return implode(', ', $partes) . ' y ' . $ultima;
}

/** Convierte «18:00:00» en «6:00 p. m.». */
function formatoHora(string $hora): string
{
    $partes = explode(':', $hora);
    $h = (int)($partes[0] ?? 0);
    $m = (int)($partes[1] ?? 0);
    $sufijo = $h < 12 ? 'a. m.' : 'p. m.';
    $h12 = $h % 12 === 0 ? 12 : $h % 12;
    return sprintf('%d:%02d %s', $h12, $m, $sufijo);
}

/** «Lun a Sáb · 8:00 a. m. – 6:00 p. m.» */
function horarioLegible(string $dias, string $apertura, string $cierre): string
{
    $textoDias = formatoDias($dias);
    $textoHoras = formatoHora($apertura) . ' – ' . formatoHora($cierre);
    return $textoDias !== '' ? $textoDias . ' · ' . $textoHoras : $textoHoras;
}

/** ¿El local atiende en este momento? */
function estaAbierto(string $dias, string $apertura, string $cierre, ?DateTimeInterface $ahora = null): bool
{
    $ahora = $ahora ?? new DateTimeImmutable('now', new DateTimeZone(ZONA_HORARIA_LOCALES));

    $codigoHoy = DIAS_SEMANA[(int)$ahora->format('N') - 1];
    $marcados = array_map('trim', explode(',', strtoupper($dias)));
    if (!in_array($codigoHoy, $marcados, true)) {
        return false;
    }

    $minutos = static function (string $hora): int {
        $p = explode(':', $hora);
        return (int)($p[0] ?? 0) * 60 + (int)($p[1] ?? 0);
    };
    $actual = (int)$ahora->format('G') * 60 + (int)$ahora->format('i');

    return $actual >= $minutos($apertura) && $actual < $minutos($cierre);
}

/** Fecha y hora actual en Colombia, lista para guardar en la base (#60). */
function fechaHoraColombia(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(ZONA_HORARIA_LOCALES)))->format('Y-m-d H:i:s');
}
