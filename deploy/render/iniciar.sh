#!/bin/bash
# ============================================================
#  GALEZARZAL — Arranque del contenedor en Render (Issue #24)
#
#  1. Arranca MariaDB dentro del contenedor.
#  2. Si la base no existe, la crea con 01, 02 y 03 de database/.
#  3. Crea el usuario de la aplicación solo con permisos de datos.
#  4. Pone Apache en el puerto que da Render (PORT) y lo arranca.
# ============================================================
set -euo pipefail

export DB_HOST=127.0.0.1
export DB_NAME=galezarzal
export DB_USER="${DB_USER:-galezarzal_app}"
if [ -z "${DB_PASS:-}" ]; then
    DB_PASS="$(head -c 48 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 32)"
fi
export DB_PASS
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL%/}/galezarzal"
fi

if [[ ! "$DB_USER" =~ ^[A-Za-z0-9_]+$ ]] || [ "$DB_USER" = root ]; then
    echo "DB_USER no es valido" >&2
    exit 1
fi
CLAVE_SQL="${DB_PASS//\'/\'\'}"

PUERTO="${PORT:-80}"
sed -ri "s/^Listen .*/Listen ${PUERTO}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PUERTO}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld
if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql --skip-test-db > /dev/null
fi
mariadbd --user=mysql --datadir=/var/lib/mysql &

for _ in $(seq 1 60); do
    mariadb-admin ping --silent 2> /dev/null && break
    sleep 1
done
if ! mariadb-admin ping --silent 2> /dev/null; then
    echo "MariaDB no arranco" >&2
    exit 1
fi

cd /var/www/html/galezarzal
if ! mariadb -uroot -e "USE galezarzal" 2> /dev/null; then
    for archivo in 01_esquema 02_datos_referencia 03_datos_demo; do
        mariadb -uroot < "database/${archivo}.sql"
    done
    echo "Base creada con los datos de demostracion."
fi

mariadb -uroot <<SQL
CREATE USER IF NOT EXISTS '${DB_USER}'@'127.0.0.1' IDENTIFIED BY '${CLAVE_SQL}';
ALTER USER '${DB_USER}'@'127.0.0.1' IDENTIFIED BY '${CLAVE_SQL}';
GRANT SELECT, INSERT, UPDATE, DELETE ON galezarzal.* TO '${DB_USER}'@'127.0.0.1';
SQL

exec apache2-foreground
