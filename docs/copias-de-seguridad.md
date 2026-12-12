# Copias de seguridad y restauración de la base de datos

Esta guía cumple el **RNF-09** (#26) con la historia técnica **#27**: copias periódicas de la base, guardadas en un lugar privado, y un procedimiento probado para restaurarlas.

La base tiene datos personales de usuarios (correos, celulares, direcciones). Por eso las copias **nunca se suben a Git**: `scripts/respaldo.sh` se niega a guardarlas dentro del repositorio y el `.gitignore` bloquea los `.sql.gz`.

## Qué hay que tener

- Un cliente de MySQL o MariaDB con `mysqldump` y `mysql` (en Docker ya vienen en el contenedor `db`).
- `bash` y `gzip`. En Windows vienen con **Git Bash**, que se instala junto con Git.
- Las credenciales de la base, las mismas de la aplicación: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`. Los scripts las leen del entorno o del archivo `.env` de la raíz.
- Solo para restaurar: un usuario que pueda crear tablas y bases (`DB_ADMIN_USER` y `DB_ADMIN_PASS`). El usuario de la aplicación no puede, a propósito (#17). Para hacer la copia sí alcanza con el usuario de la aplicación, porque solo necesita leer.

## Hacer una copia

Desde la raíz del proyecto:

```bash
bash scripts/respaldo.sh
```

**Con Docker** (la base corre en `docker compose`):

```bash
bash scripts/respaldo.sh --docker
```

**En XAMPP con Windows** (Git Bash). Si `mysqldump` no está en el PATH, indica dónde está:

```bash
export MYSQL_BIN=/c/xampp/mysql/bin
export DB_HOST=localhost DB_NAME=galezarzal DB_USER=root DB_PASS=
bash scripts/respaldo.sh
```

Qué hace el script:

1. Vuelca la base con `mysqldump` y la comprime en `~/galezarzal-respaldos/galezarzal_AAAAMMDD_HHMMSS.sql.gz`, con permisos solo para tu usuario.
2. Comprueba que el archivo no está dañado, que el volcado terminó completo y que tiene las tablas `usuario`, `local` y `producto`. Si algo falla, descarta la copia y avisa.
3. Conserva las **últimas 4 copias** y borra las anteriores.

Opciones: `--dir /otra/ruta` para cambiar la carpeta (nunca dentro del repo) y `--conservar N` o `BACKUP_KEEP=N` para cambiar cuántas se guardan.

### Con qué frecuencia

- **Mínimo:** una copia manual cada 7 días, conservando las últimas 4.
- **Si el hosting permite tareas programadas:** una copia diaria. Con copias diarias conviene subir lo que se conserva, por ejemplo 7, para tener una semana de margen. En Linux, con `cron` (`crontab -e`):

  ```cron
  0 3 * * * cd /ruta/a/Galezarzal && BACKUP_KEEP=7 bash scripts/respaldo.sh >> ~/galezarzal-respaldos/respaldo.log 2>&1
  ```

  En Windows se puede programar lo mismo con el Programador de tareas, ejecutando `bash.exe scripts/respaldo.sh`.

### Una copia en el mismo servidor no basta

Si el servidor se pierde, la copia se pierde con él. Después de cada copia, llévate una a otro lugar **privado** (una carpeta de Drive que no sea pública, un disco externo). Nunca a GitHub ni a un enlace abierto.

## Probar que la copia sirve (prueba de restauración)

Una copia que nunca se ha restaurado no es una garantía. Esta prueba no toca la base real:

```bash
bash scripts/restaurar.sh ~/galezarzal-respaldos/galezarzal_AAAAMMDD_HHMMSS.sql.gz --verificar
```

El script crea una base temporal, restaura la copia ahí, compara tabla por tabla las filas restauradas con las que contiene el archivo (usuarios, locales, productos y el resto), muestra el tiempo que tardó y borra la temporal. Al final dice **EXITOSA** o **FALLIDA**. Si falla, la copia no es confiable y hay que hacer otra.

Esta prueba se repite **antes de cada publicación importante** y se anota en la tabla del final.

## Restaurar de verdad (si se perdió o se dañó la base)

1. **Para el sitio** o ponlo en modo mantenimiento (configuración de la plataforma), para que nadie escriba datos mientras restauras.
2. Elige la copia más reciente que pase la verificación (`--verificar`).
3. Restaura:

   ```bash
   # Base nueva o vacía: restaura directamente
   bash scripts/restaurar.sh RUTA/AL/ARCHIVO.sql.gz

   # Base que todavía existe y quieres reemplazar:
   bash scripts/restaurar.sh RUTA/AL/ARCHIVO.sql.gz --reemplazar
   ```

   `--reemplazar` **borra la base actual**. Antes hace por su cuenta una copia de lo que hay (por si la restauración era un error) y te pide escribir el nombre de la base para confirmar. Sin `--reemplazar`, el script no pisa una base que ya tiene tablas.
4. Mira las filas que muestra al terminar (usuarios, locales, productos) y entra al sitio: inicia sesión, abre un local y un producto.
5. Vuelve a abrir el sitio.

**Si el hosting no te deja crear ni borrar bases:** `restaurar.sh` hace `DROP DATABASE` y `CREATE DATABASE`, así que necesita ese permiso. En ese caso restaura a mano: descomprime la copia (`gunzip -k archivo.sql.gz`) e impórtala desde phpMyAdmin con la base del hosting seleccionada. El archivo no trae `CREATE DATABASE` ni `USE`, así que se importa en la base que elijas. La verificación (`--verificar`) también necesita ese permiso, por eso conviene hacerla en tu equipo con una copia descargada.

Los permisos de la aplicación sobre la base (`galezarzal_app`: solo SELECT, INSERT, UPDATE y DELETE) se conservan al restaurar, porque pertenecen al servidor de MySQL, no al contenido de la copia.

## Qué no cubre

- Las fotos que suben los vendedores (#68) no están en la base: quedan en `uploads/productos/` (en Docker, en el volumen `fotos_subidas`) y se respaldan aparte, copiando esa carpeta. Aquí solo se guarda la base de datos.
- Los secretos (`.env`, `config.local.php`) tampoco van en la copia ni en Git. Guárdalos en un lugar privado del equipo.

## Registro de pruebas de restauración

Se completa cada vez que se hace la prueba (`--verificar`). La primera se hizo en local con los datos de demostración; se repite en el entorno publicado cuando esté la demostración (#24) y antes de cada publicación importante.

| Fecha | Copia usada | Entorno | Resultado | Duración | Quién |
|---|---|---|---|---|---|
| 2026-12-10 | `galezarzal_20261210_141251.sql.gz` (17 tablas, 6 usuarios, 6 locales, 20 productos) | Local, MariaDB con `01_esquema`, `02_datos_referencia` y `03_datos_demo` | EXITOSA con `--verificar` (17 de 17 tablas coinciden) y restauración completa en una base vacía (6 usuarios, 6 locales, 20 productos) | Menos de 1 s | Cristian Felipe Arango Gómez |
