#!/usr/bin/env bash
# ============================================================
#  GALEZARZAL — Funciones comunes de respaldo.sh y restaurar.sh
#  (Issue #27, RNF-09). No se ejecuta solo: lo cargan los otros dos.
# ============================================================

RAIZ="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DOCKER=0

# Lee el archivo .env de la raíz SIN ejecutarlo (solo líneas CLAVE=valor).
# Lo que ya viene definido en el entorno tiene prioridad.
cargar_env() {
    local archivo="$RAIZ/.env" linea clave valor
    [ -f "$archivo" ] || return 0
    while IFS= read -r linea || [ -n "$linea" ]; do
        linea="${linea%$'\r'}"
        case "$linea" in ''|'#'*) continue ;; esac
        clave="${linea%%=*}"
        valor="${linea#*=}"
        [[ "$clave" =~ ^[A-Za-z_][A-Za-z0-9_]*$ ]] || continue
        valor="${valor%\"}"; valor="${valor#\"}"
        valor="${valor%\'}"; valor="${valor#\'}"
        if [ -z "${!clave+x}" ]; then
            export "$clave=$valor"
        fi
    done < "$archivo"
}

fallar() { echo "ERROR: $*" >&2; exit 1; }

# Ruta del programa de MySQL. En XAMPP/Windows define MYSQL_BIN
# (por ejemplo /c/xampp/mysql/bin) si mysqldump no está en el PATH.
binario() {
    if [ -n "${MYSQL_BIN:-}" ]; then echo "$MYSQL_BIN/$1"; else echo "$1"; fi
}

# Ejecuta un programa de MySQL (mysql o mysqldump) con un usuario.
# La contraseña viaja en MYSQL_PWD, nunca en la línea de comandos.
#   correr USUARIO CLAVE PROGRAMA [argumentos...]
correr() {
    local usuario="$1" clave="$2" prog="$3"
    shift 3
    if [ "$DOCKER" = 1 ]; then
        docker compose -f "$RAIZ/docker-compose.yml" exec -T \
            -e MYSQL_PWD="$clave" db "$prog" -u"$usuario" "$@"
    else
        MYSQL_PWD="$clave" "$(binario "$prog")" \
            -h"$DB_HOST" -P"$DB_PORT" -u"$usuario" "$@"
    fi
}

# Valores por defecto comunes.
valores_por_defecto() {
    : "${DB_HOST:=localhost}"
    : "${DB_PORT:=3306}"
    : "${DB_NAME:=galezarzal}"
    [[ "$DB_NAME" =~ ^[A-Za-z0-9_]+$ ]] || fallar "DB_NAME solo puede tener letras, números y guion bajo."
    [ -n "${DB_USER:-}" ] || fallar "Falta DB_USER (defínelo en .env o como variable de entorno)."
    [ -n "${DB_PASS+x}" ] || fallar "Falta DB_PASS (defínelo en .env o como variable de entorno)."
}

# Usuario con permisos para crear y borrar bases (solo para restaurar).
# Docker: root del contenedor. Fuera de Docker: DB_ADMIN_USER / DB_ADMIN_PASS.
credenciales_admin() {
    if [ "$DOCKER" = 1 ]; then
        ADMIN_USER="root"
        ADMIN_PASS="${MYSQL_ROOT_PASSWORD:-}"
        [ -n "$ADMIN_PASS" ] || fallar "Falta MYSQL_ROOT_PASSWORD en .env (hace falta para restaurar en Docker)."
    else
        ADMIN_USER="${DB_ADMIN_USER:-}"
        ADMIN_PASS="${DB_ADMIN_PASS:-}"
        [ -n "$ADMIN_USER" ] || fallar "Para restaurar define DB_ADMIN_USER y DB_ADMIN_PASS (un usuario que pueda crear tablas; el de la aplicación no puede)."
    fi
}
