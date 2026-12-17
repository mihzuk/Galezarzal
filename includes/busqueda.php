<?php
// ============================================================
//  GALEZARZAL — Palabras de la búsqueda de productos (RF-13)
//  «jeans» encuentra «Jean femenino» y «vestidos» encuentra «Vestido floral».
// ============================================================

/** Máximo de palabras que se tienen en cuenta en una búsqueda. */
const MAX_PALABRAS_BUSQUEDA = 8;

/** Quita el plural: «vestidos» → «vestido», «pantalones» → «pantalon». */
function raizPalabra(string $palabra): string
{
    // Terminada en consonante + «es»: se quita «es» si queda una raíz de 3 letras o más
    if (preg_match('/^(.{2,}[^aeiouáéíóú])es$/iu', $palabra, $m)) {
        return $m[1];
    }
    if (preg_match('/^(.{3,})s$/iu', $palabra, $m)) {
        return $m[1];
    }
    return $palabra;
}

/**
 * Patrones LIKE de una búsqueda, uno por palabra. El producto debe cumplirlos todos.
 * Los comodines de SQL (% y _) que escriba la persona se buscan como texto.
 */
function patronesBusqueda(string $texto): array
{
    $palabras = preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    return array_map(
        static fn(string $p): string => '%' . addcslashes(raizPalabra($p), '%_\\') . '%',
        array_slice($palabras, 0, MAX_PALABRAS_BUSQUEDA)
    );
}
