(
    set -e

    if [[ ! "$MYSQL_USER" =~ ^[a-zA-Z0-9_]+$ ]] || [[ "$MYSQL_USER" == root ]] || [[ "$MYSQL_DATABASE" != galezarzal ]]; then
        echo "Configuracion MySQL no valida"
        exit 1
    fi

    MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql --protocol=socket -uroot <<SQL
REVOKE ALL PRIVILEGES ON galezarzal.* FROM '${MYSQL_USER}'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON galezarzal.* TO '${MYSQL_USER}'@'%';
SQL
)
