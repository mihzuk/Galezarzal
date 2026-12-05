#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080/galezarzal}"
BASE_URL="${BASE_URL%/}"

TEMP_FILE=$(mktemp)
trap 'rm -f "$TEMP_FILE"' EXIT

rutas=(
    "/"
    "/local/buscarLocal.php"
    "/local/verLocal.php?id=1"
    "/catalogo/catalogo.php?id=1"
    "/usuario/ingresarCuenta.php"
)

echo "Iniciando pruebas de humo de Galezarzal"

fallos=0

for ruta in "${rutas[@]}"; do
    echo "Probando: $ruta"

    if ! codigo=$(curl -sS --max-time 30 \
        -o "$TEMP_FILE" \
        -w "%{http_code}" \
        "$BASE_URL$ruta"); then
        echo "ERROR: No se pudo conectar a $ruta"
        fallos=$((fallos + 1))
        continue
    fi

    if [[ "$codigo" != "200" ]]; then
        echo "ERROR: $ruta devolvio HTTP $codigo"
        fallos=$((fallos + 1))
    elif grep -qiE 'Fatal error|Warning' "$TEMP_FILE"; then
        echo "ERROR: Se detectaron errores PHP en $ruta"
        grep -iE 'Fatal error|Warning' "$TEMP_FILE" || true
        fallos=$((fallos + 1))
    else
        echo "OK: $ruta - HTTP 200"
    fi
done

if [[ "$fallos" -gt 0 ]]; then
    echo "Pruebas de humo fallidas: $fallos"
    exit 1
fi

echo "OK: Todas las pruebas de humo superadas (5/5)"
