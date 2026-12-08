#!/usr/bin/env bash
# ============================================================
#  GALEZARZAL — Copia de seguridad de la base de datos
#  Issue #27 (RNF-09, #26)
#
#  Uso:
#    bash scripts/respaldo.sh                 (MySQL/MariaDB local o remoto)
#    bash scripts/respaldo.sh --docker        (base dentro de docker compose)
#    bash scripts/respaldo.sh --dir /ruta --conservar 7
#
#  Qué hace:
#    1. Vuelca la base con mysqldump (una fila por INSERT, para poder
#       verificar la copia contando filas) y la comprime con gzip.
#    2. Comprueba que la copia quedó completa y tiene las tablas clave.
#    3. Conserva solo las últimas N copias (por defecto 4) y borra el resto.
#
#  Las copias tienen datos personales: se guardan FUERA del repositorio
#  (por defecto en ~/galezarzal-respaldos) con permisos solo para ti.
#  El script se niega a guardar dentro del repositorio.
#
#  Credenciales: las mismas de la aplicación (DB_HOST, DB_PORT, DB_NAME,
#  DB_USER, DB_PASS) desde el entorno o desde .env. El usuario de permisos
#  mínimos (SELECT, INSERT, UPDATE, DELETE) alcanza para la copia.
#
#  Variables opcionales: BACKUP_DIR, BACKUP_KEEP, MYSQL_BIN (carpeta de
#  mysqldump, útil en XAMPP).
# ============================================================
set -euo pipefail
umask 077

# shellcheck source=scripts/_bd.sh
source "$(dirname "${BASH_SOURCE[0]}")/_bd.sh"

while [ $# -gt 0 ]; do
    case "$1" in
        --docker)    DOCKER=1 ;;
        --dir)       BACKUP_DIR="${2:?Falta la ruta después de --dir}"; shift ;;
        --conservar) BACKUP_KEEP="${2:?Falta el número después de --conservar}"; shift ;;
        -h|--help)   sed -n '2,27p' "$0"; exit 0 ;;
        *)           fallar "Opción desconocida: $1 (usa --help)" ;;
    esac
    shift
done

cargar_env
valores_por_defecto

BACKUP_DIR="${BACKUP_DIR:-$HOME/galezarzal-respaldos}"
BACKUP_KEEP="${BACKUP_KEEP:-4}"
[[ "$BACKUP_KEEP" =~ ^[0-9]+$ ]] && [ "$BACKUP_KEEP" -ge 1 ] || fallar "BACKUP_KEEP debe ser un número entero mayor o igual a 1."

mkdir -p "$BACKUP_DIR"
BACKUP_DIR="$(cd "$BACKUP_DIR" && pwd)"
case "$BACKUP_DIR/" in
    "$RAIZ"/*) rmdir "$BACKUP_DIR" 2>/dev/null || true
               fallar "La carpeta de copias ($BACKUP_DIR) está dentro del repositorio. Las copias tienen datos personales y no pueden ir en Git. Usa otra ruta con --dir." ;;
esac
chmod 700 "$BACKUP_DIR"

marca="$(date +%Y%m%d_%H%M%S)"
destino="$BACKUP_DIR/${DB_NAME}_${marca}.sql.gz"
parcial="$destino.parcial"
trap 'rm -f "$parcial"' EXIT

echo "Copiando la base '$DB_NAME'..."
if ! {
    echo "-- galezarzal-respaldo v1: una fila por INSERT"
    correr "$DB_USER" "$DB_PASS" mysqldump \
        --single-transaction --no-tablespaces --skip-extended-insert \
        --hex-blob --default-character-set=utf8mb4 "$DB_NAME"
} | gzip -9 > "$parcial"; then
    fallar "No se pudo copiar la base (revisa usuario, contraseña y que MySQL esté encendido). No se guardó nada."
fi

# Comprobaciones: archivo íntegro, volcado completo y tablas clave.
gzip -t "$parcial" || fallar "El archivo comprimido quedó dañado. Se descartó la copia."
gunzip -c "$parcial" | tail -n 5 | grep -q 'Dump completed' \
    || fallar "El volcado quedó incompleto (no termina con 'Dump completed'). Se descartó la copia."
tablas="$(gunzip -c "$parcial" | sed -n 's/^CREATE TABLE `\([^`]*\)`.*/\1/p')"
for t in usuario local producto; do
    grep -qx "$t" <<<"$tablas" || fallar "La copia no tiene la tabla '$t'. Se descartó."
done

mv "$parcial" "$destino"
chmod 600 "$destino"
trap - EXIT

# Conservar solo las últimas BACKUP_KEEP copias.
n=0
while IFS= read -r vieja; do
    n=$((n + 1))
    if [ "$n" -gt "$BACKUP_KEEP" ]; then
        rm -f -- "$vieja"
        echo "Copia antigua borrada: $(basename "$vieja")"
    fi
done < <(ls -1 -- "$BACKUP_DIR"/"${DB_NAME}"_*.sql.gz 2>/dev/null | sort -r)

tam="$(wc -c < "$destino" | tr -d ' ')"
echo "Copia lista: $destino ($tam bytes, $(grep -c . <<<"$tablas") tablas)"
echo "Conservadas: las últimas $BACKUP_KEEP. Recuerda guardar también una copia fuera de este equipo."
