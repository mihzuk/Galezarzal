#!/usr/bin/env bash
# ============================================================
#  GALEZARZAL — Restaurar una copia de seguridad
#  Issue #27 (RNF-09, #26)
#
#  Uso:
#    bash scripts/restaurar.sh ARCHIVO.sql.gz --verificar
#        Prueba la copia: la restaura en una base temporal, compara fila
#        por fila las tablas con lo que dice el archivo y borra la temporal.
#        No toca la base real. Es la prueba de restauración del RNF-09.
#
#    bash scripts/restaurar.sh ARCHIVO.sql.gz
#        Restaura en DB_NAME, solo si está vacía o no existe.
#
#    bash scripts/restaurar.sh ARCHIVO.sql.gz --reemplazar
#        BORRA la base actual y la deja como la copia. Antes hace una copia
#        de lo que hay (se salta con --sin-copia-previa) y te pide escribir
#        el nombre de la base para confirmar (se salta con --si).
#
#    Opciones extra: --base OTRO_NOMBRE   restaura en otra base
#                    --docker             la base está en docker compose
#
#  Restaurar necesita un usuario que pueda crear tablas y bases (el de la
#  aplicación no puede): DB_ADMIN_USER y DB_ADMIN_PASS, o con --docker el
#  root del contenedor (MYSQL_ROOT_PASSWORD en .env).
# ============================================================
set -euo pipefail
umask 077

# shellcheck source=scripts/_bd.sh
source "$(dirname "${BASH_SOURCE[0]}")/_bd.sh"

ARCHIVO=""; BASE=""; VERIFICAR=0; REEMPLAZAR=0; SI=0; COPIA_PREVIA=1
while [ $# -gt 0 ]; do
    case "$1" in
        --docker)           DOCKER=1 ;;
        --verificar)        VERIFICAR=1 ;;
        --reemplazar)       REEMPLAZAR=1 ;;
        --si)               SI=1 ;;
        --sin-copia-previa) COPIA_PREVIA=0 ;;
        --base)             BASE="${2:?Falta el nombre después de --base}"; shift ;;
        -h|--help)          sed -n '2,26p' "$0"; exit 0 ;;
        -*)                 fallar "Opción desconocida: $1 (usa --help)" ;;
        *)                  [ -z "$ARCHIVO" ] || fallar "Solo se puede indicar un archivo."; ARCHIVO="$1" ;;
    esac
    shift
done

[ -n "$ARCHIVO" ] || fallar "Indica la copia a restaurar. Ejemplo: bash scripts/restaurar.sh ~/galezarzal-respaldos/galezarzal_20261205_100000.sql.gz --verificar"
[ -f "$ARCHIVO" ] || fallar "No existe el archivo: $ARCHIVO"

cargar_env
valores_por_defecto
credenciales_admin

gzip -t "$ARCHIVO" || fallar "El archivo está dañado (gzip no puede leerlo)."
gunzip -c "$ARCHIVO" | tail -n 5 | grep -q 'Dump completed' \
    || fallar "La copia está incompleta (no termina con 'Dump completed')."

admin_mysql() { correr "$ADMIN_USER" "$ADMIN_PASS" mysql --default-character-set=utf8mb4 "$@"; }
# Para consultas sueltas: sin entrada estándar. Con Docker, "exec -T" reenvía la entrada
# al contenedor y se come lo que no usa; dentro de un bucle eso cortaba la verificación
# después de la primera tabla. Solo la restauración (que recibe el volcado) la necesita.
admin_consulta() { admin_mysql "$@" </dev/null; }

if [ "$VERIFICAR" = 1 ]; then
    [ -z "$BASE" ] || fallar "--verificar usa una base temporal propia; no se combina con --base."
    BASE="${DB_NAME}_verif_$(date +%s)"
    [ "$REEMPLAZAR" = 0 ] || fallar "--verificar no se combina con --reemplazar."
fi
BASE="${BASE:-$DB_NAME}"
[[ "$BASE" =~ ^[A-Za-z0-9_]+$ ]] || fallar "El nombre de la base solo puede tener letras, números y guion bajo."

existentes="$(admin_consulta -N -B -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$BASE'")"
inicio="$(date +%s)"

if [ "$VERIFICAR" = 0 ] && [ "$existentes" -gt 0 ]; then
    [ "$REEMPLAZAR" = 1 ] || fallar "La base '$BASE' ya tiene $existentes tablas. No la voy a pisar. Si de verdad quieres reemplazarla, usa --reemplazar."
    if [ "$COPIA_PREVIA" = 1 ]; then
        echo "Haciendo una copia de lo que hay ahora antes de reemplazar..."
        # La copia previa es de la base que se va a reemplazar (BASE), con el usuario
        # administrador: el de la aplicación solo tiene permisos sobre DB_NAME.
        previa=(env BACKUP_KEEP=1000 DB_NAME="$BASE" DB_USER="$ADMIN_USER" DB_PASS="$ADMIN_PASS" bash "$(dirname "${BASH_SOURCE[0]}")/respaldo.sh")
        [ "$DOCKER" = 1 ] && previa+=(--docker)
        "${previa[@]}" || fallar "No se pudo hacer la copia previa. Usa --sin-copia-previa solo si estás seguro."
    fi
    if [ "$SI" = 0 ]; then
        read -r -p "Esto BORRA la base '$BASE'. Escribe su nombre para confirmar: " confirma
        [ "$confirma" = "$BASE" ] || fallar "No coincide. No se hizo nada."
    fi
fi

if [ "$VERIFICAR" = 1 ]; then
    trap 'admin_consulta -e "DROP DATABASE IF EXISTS \`'"$BASE"'\`" >/dev/null 2>&1 || true' EXIT
fi

echo "Restaurando en la base '$BASE'..."
admin_consulta -e "DROP DATABASE IF EXISTS \`$BASE\`; CREATE DATABASE \`$BASE\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
gunzip -c "$ARCHIVO" | admin_mysql "$BASE"
segundos=$(( $(date +%s) - inicio ))

tablas="$(gunzip -c "$ARCHIVO" | sed -n 's/^CREATE TABLE `\([^`]*\)`.*/\1/p')"

if [ "$VERIFICAR" = 0 ]; then
    echo "Restauración terminada en ${segundos} s. Filas de las tablas principales:"
    for t in usuario local producto; do
        printf '  %-10s %s\n' "$t" "$(admin_consulta -N -B -e "SELECT COUNT(*) FROM \`$BASE\`.\`$t\`")"
    done
    exit 0
fi

# --- Verificación: lo restaurado debe coincidir con lo que dice la copia ---
gunzip -c "$ARCHIVO" | head -n 3 | grep -q 'galezarzal-respaldo v1' \
    || fallar "Esta copia no se hizo con scripts/respaldo.sh, así que no se pueden contar sus filas. Se restauró bien, pero no se pudo verificar."

echo
printf '%-24s %10s %12s\n' "TABLA" "EN COPIA" "RESTAURADAS"
fallos=0
verificadas=0
total="$(grep -c . <<<"$tablas" || true)"
while IFS= read -r t <&3; do
    [ -n "$t" ] || continue
    verificadas=$((verificadas + 1))
    esperadas="$(gunzip -c "$ARCHIVO" | grep -c "^INSERT INTO \`$t\` " || true)"
    reales="$(admin_consulta -N -B -e "SELECT COUNT(*) FROM \`$BASE\`.\`$t\`")"
    if [ "$esperadas" = "$reales" ]; then estado="OK"; else estado="NO COINCIDE"; fallos=$((fallos + 1)); fi
    printf '%-24s %10s %12s  %s\n' "$t" "$esperadas" "$reales" "$estado"
done 3<<<"$tablas"

en_base="$(admin_consulta -N -B -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$BASE'")"

echo
echo "Tablas verificadas: $verificadas de $total (la base restaurada tiene $en_base)."
echo "Tiempo de restauración: ${segundos} s (el RNF-09 pide menos de 1 día)."
# Nunca se declara éxito si no se revisaron todas las tablas de la copia.
if [ "$total" -eq 0 ] || [ "$verificadas" -ne "$total" ] || [ "$en_base" -ne "$total" ]; then
    fallar "Verificación FALLIDA: la copia tiene $total tablas, se verificaron $verificadas y la base restaurada tiene $en_base. No confíes en esta copia."
fi
if [ "$fallos" -gt 0 ]; then
    fallar "Verificación FALLIDA: $fallos tabla(s) no coinciden. No confíes en esta copia."
fi
echo "Verificación EXITOSA: se verificaron las $total tablas y todas las filas coinciden."
