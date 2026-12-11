<?php

// ============================================================
//  GALEZARZAL — Mapa de la Galería de Zarzal (#71)
//
//  Contorno y calles tomados de OpenStreetMap (vía 236656577,
//  «Galería Principal», Carrera 12, Zarzal): manzana de unos
//  80 × 86 m entre la Carrera 12, la Carrera 13, la Calle 10 y la
//  Calle 11. La distribución de los puestos por dentro es aproximada.
//  Las medidas del SVG están en metros.
// ============================================================

require_once __DIR__ . '/horarios.php';

const TOTAL_PUESTOS = 60;

/**
 * Posición de cada puesto: [número => [x, y, ancho, alto]] en metros.
 * Seis filas de diez puestos (cinco a cada lado del pasillo central),
 * con pasillos entre filas y la entrada principal por la Calle 10.
 */
function puestosGaleria(): array
{
    $columnas = [22, 29, 36, 43, 50, 63, 70, 77, 84, 91];   // 7 m de frente
    $filas    = [22, 38, 46, 62, 70, 86];                   // 8 m de fondo
    $puestos  = [];
    $n = 1;
    foreach ($filas as $y) {
        foreach ($columnas as $x) {
            $puestos[$n++] = [$x, $y, 7, 8];
        }
    }
    return $puestos;
}

/**
 * Número de puesto a partir de la ubicación del local:
 * «Local 5» → 5, «Local demo 01» → 1, «Puesto 12B» → 12.
 * Devuelve null si no hay un número entre 1 y TOTAL_PUESTOS.
 */
function numeroPuesto(?string $ubicacion): ?int
{
    if ($ubicacion === null || !preg_match('/(\d{1,3})/', $ubicacion, $m)) {
        return null;
    }
    $n = (int)$m[1];
    return ($n >= 1 && $n <= TOTAL_PUESTOS) ? $n : null;
}

/** Nombre corto y clase de color de una categoría. */
function categoriaMapa(?string $categoria): array
{
    $c = mb_strtolower((string)$categoria);
    foreach ([
        'mujer'   => ['Mujer', 'mujer'],
        'hombre'  => ['Hombre', 'hombre'],
        'niñ'     => ['Niños', 'ninos'],
        'nin'     => ['Niños', 'ninos'],
        'acceso'  => ['Accesorios', 'acces'],
        'calzado' => ['Calzado', 'calzado'],
        'deport'  => ['Deportiva', 'deport'],
    ] as $clave => $dato) {
        if (str_contains($c, $clave)) {
            return $dato;
        }
    }
    return [$categoria !== null && $categoria !== '' ? $categoria : 'Varios', 'otra'];
}

/**
 * Locales activos ubicados en el plano: [número de puesto => datos].
 * Si dos locales dicen el mismo número, queda el más antiguo.
 */
function localesEnMapa(PDO $db, ?DateTimeInterface $ahora = null): array
{
    $st = $db->query(
        "SELECT l.idLocal, l.nomLocal, l.ubiLocal,
                h.horarioApertura, h.horarioCierre, h.diasDisponibles,
                (SELECT cat.nomCategoria
                   FROM producto p JOIN categoria cat ON cat.idcategoria = p.idcategoria
                  WHERE p.idLocal = l.idLocal AND p.estado <> 'inactivo'
                  GROUP BY cat.idcategoria, cat.nomCategoria
                  ORDER BY COUNT(*) DESC, cat.nomCategoria
                  LIMIT 1) AS categoria
           FROM local l
           LEFT JOIN horario h ON h.idHorario = l.idHorario
          WHERE l.estado = 'activo'
          ORDER BY l.fechaRegistro, l.idLocal"
    );
    return ubicarLocales($st->fetchAll(), $ahora);
}

/** Separa del acceso a datos para poder probarlo sin base de datos. */
function ubicarLocales(array $filas, ?DateTimeInterface $ahora = null): array
{
    $mapa = [];
    foreach ($filas as $f) {
        $n = numeroPuesto($f['ubiLocal'] ?? null);
        if ($n === null || isset($mapa[$n])) {
            continue;
        }
        [$catCorta, $catClase] = categoriaMapa($f['categoria'] ?? null);
        $dias = (string)($f['diasDisponibles'] ?? '');
        $abierto = $dias !== '' && estaAbierto($dias, $f['horarioApertura'] ?? '08:00', $f['horarioCierre'] ?? '18:00', $ahora);
        $mapa[$n] = [
            'id'        => (int)$f['idLocal'],
            'nombre'    => (string)$f['nomLocal'],
            'ubicacion' => (string)($f['ubiLocal'] ?? ''),
            'categoria' => $catCorta,
            'clase'     => $catClase,
            'abierto'   => $abierto,
            'horario'   => $dias !== '' ? horarioLegible($dias, $f['horarioApertura'] ?? '08:00', $f['horarioCierre'] ?? '18:00') : '',
        ];
    }
    return $mapa;
}

/**
 * Dibuja el plano en SVG.
 * Con $interactivo los puestos con local se pueden enfocar y abrir (mapa.php);
 * sin él es una vista previa decorativa (inicio).
 */
function svgMapa(array $locales, bool $interactivo = true): string
{
    $e = static fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    $vista = $interactivo ? 'class="mapa-svg" role="group" aria-label="Plano de la Galería de Zarzal con ' . count($locales) . ' locales"'
                          : 'class="mapa-svg mapa-previa" aria-hidden="true" focusable="false"';

    $s  = '<svg ' . $vista . ' viewBox="0 0 120 126" xmlns="http://www.w3.org/2000/svg">';
    // Calles alrededor de la manzana
    $s .= '<g class="mapa-calles">'
        . '<rect x="0" y="6" width="120" height="12"/><rect x="0" y="108" width="120" height="12"/>'
        . '<rect x="6" y="0" width="12" height="126"/><rect x="102" y="0" width="12" height="126"/>'
        . '</g>';
    $s .= '<g class="mapa-nombres-calles" aria-hidden="true">'
        . '<text x="60" y="13.6">Calle 11</text><text x="60" y="115.6">Calle 10</text>'
        . '<text x="12" y="63" transform="rotate(-90 12 63)">Carrera 13</text>'
        . '<text x="108" y="63" transform="rotate(90 108 63)">Carrera 12</text>'
        . '</g>';
    // Edificio, pasillos y entradas
    $s .= '<rect class="mapa-edificio" x="20" y="20" width="80" height="86" rx="1.5"/>';
    $s .= '<g class="mapa-pasillos" aria-hidden="true">'
        . '<text x="60" y="35">Pasillo norte</text><text x="60" y="59">Pasillo central</text><text x="60" y="83">Pasillo sur</text>'
        . '</g>';
    $s .= '<g class="mapa-entradas" aria-hidden="true">'
        . '<rect x="56" y="104.6" width="8" height="2.8" rx=".6"/><text x="60" y="102.4">Entrada principal</text>'
        . '<rect x="98.6" y="55" width="2.8" height="6" rx=".6"/>'
        . '</g>';
    // Brújula
    $s .= '<g class="mapa-norte" aria-hidden="true"><path d="M112 1.5l2 5h-4z"/><text x="112" y="10.6">N</text></g>';

    // Puestos
    $s .= '<g class="mapa-puestos">';
    foreach (puestosGaleria() as $n => [$x, $y, $w, $h]) {
        $cx = $x + $w / 2;
        $cy = $y + $h / 2 + 1.1;
        $rect = '<rect x="' . ($x + .25) . '" y="' . ($y + .25) . '" width="' . ($w - .5) . '" height="' . ($h - .5) . '" rx=".8"/>';
        $num  = '<text x="' . $cx . '" y="' . $cy . '">' . $n . '</text>';
        $local = $locales[$n] ?? null;

        if ($local === null) {
            $s .= '<g class="puesto puesto-vacio">' . $rect . $num . '</g>';
            continue;
        }

        $estado = $local['abierto'] ? 'Abierto ahora' : 'Cerrado';
        $atributos = ' class="puesto puesto-local cat-' . $e($local['clase']) . ($local['abierto'] ? ' abierto' : ' cerrado') . '"'
            . ' data-puesto="' . $n . '"'
            . ' data-id="' . $local['id'] . '"'
            . ' data-nombre="' . $e($local['nombre']) . '"'
            . ' data-categoria="' . $e($local['categoria']) . '"'
            . ' data-clase="' . $e($local['clase']) . '"'
            . ' data-abierto="' . ($local['abierto'] ? '1' : '0') . '"'
            . ' data-horario="' . $e($local['horario']) . '"';
        if ($interactivo) {
            $atributos .= ' role="button" tabindex="0" aria-label="'
                . $e('Puesto ' . $n . ': ' . $local['nombre'] . ', ' . $local['categoria'] . ', ' . $estado) . '"';
        }
        $s .= '<g' . $atributos . '>' . ($interactivo ? '<title>' . $e($local['nombre']) . '</title>' : '') . $rect . $num . '</g>';
    }
    $s .= '</g></svg>';
    return $s;
}
