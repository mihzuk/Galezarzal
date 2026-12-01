# Galezarzal

Galezarzal es un marketplace web para los comerciantes de la Galería de Zarzal, Valle del Cauca. Cada local puede publicar su catálogo en línea, y cualquier persona puede entrar al sitio desde el navegador, ver los productos, comparar estilos, tallas y precios, y escribirle al vendedor por WhatsApp sin pasar por intermediarios.

## Qué se puede hacer

Hay tres tipos de usuario y cada uno tiene su propio recorrido.

**Compradores.** Pueden explorar los locales y filtrarlos por categoría, entrar al perfil de cada uno para ver su catálogo, guardar sus favoritos y escribirle al vendedor por WhatsApp con un clic. También reciben notificaciones, pueden leer las preguntas frecuentes y mandar un mensaje desde la sección de ayuda.

**Vendedores.** Registran su local con un asistente de cuatro pasos (datos del local, productos, horarios y confirmación) y después lo manejan desde su panel: información, catálogo con precio y talla, horarios de atención y visibilidad. Un local nuevo queda pendiente y solo se hace público cuando un administrador lo aprueba.

**Administradores.** Gestionan usuarios y moderan locales y productos. La pantalla de configuración general (nombre del sitio, modo mantenimiento, registro abierto o cerrado y aprobación manual) guarda los cambios en la base de datos. Por ahora solo se aplica el registro abierto o cerrado; el resto está pendiente en el Issue #41.

Todos pueden crear y editar su cuenta, cambiar la contraseña o borrar la cuenta. Las preferencias de notificaciones y de privacidad se guardan y se mantienen al volver a iniciar sesión. Los locales se clasifican en seis categorías: Ropa Mujer, Ropa Hombre, Ropa Niños, Accesorios, Calzado y Ropa Deportiva.

## Con qué está hecho

PHP 8 con PDO para hablar con la base de datos, MySQL o MariaDB para guardar los datos, y HTML y CSS escritos a mano. Los colores del sitio están en `assets/css/style.css`: rojo `#E94560`, azul oscuro `#1A1A2E` y crema `#F1FAEE`. Para desarrollar usamos XAMPP o Docker Compose.

## Antes de instalar: una advertencia sobre PHP

El código usa `match` y `str_contains`, así que necesitas **PHP 8.0 o superior**. Pero no te quedes con cualquier XAMPP que encuentres, porque los instaladores viejos traen una vulnerabilidad seria.

En junio de 2024 se publicó el **CVE-2024-4577**, una falla crítica (9.8 sobre 10) en PHP para Windows. Permite que alguien de afuera ejecute código en el servidor aprovechando cómo PHP-CGI interpreta ciertos caracteres. Quedó corregida en PHP 8.1.29, 8.2.20 y 8.3.8, así que cualquier versión anterior a esas, o una rama que ya no recibe soporte, sigue expuesta.

Lo que lo hace delicado para nosotros es que XAMPP en Windows deja por defecto la carpeta de PHP accesible desde Apache mediante un `ScriptAlias`, y con eso basta para que sea explotable aunque no uses CGI a propósito. El caso documentado es con Windows configurado en chino o japonés, pero no conviene apostar a que el idioma te protege. Los ataques empezaron a los pocos días de publicarse la falla, incluso con ransomware.

Esto significa que los XAMPP 8.2.12, 8.1.25 y 8.0.30 de noviembre de 2023 (los que se recomendaban hasta hace poco) traen un PHP anterior al parche. Si ya los tienes instalados, actualiza.

Lo que recomendamos:

- Instalar la versión más reciente de XAMPP desde [apachefriends.org](https://www.apachefriends.org/download.html). Al momento de escribir esto es la 8.5.12 (octubre de 2026), que trae PHP 8.5.12 y MariaDB 10.11.16.
- Si no necesitas CGI, abrir `C:\xampp\apache\conf\extra\httpd-xampp.conf` y comentar con `#` la línea `ScriptAlias /php-cgi/ "C:/xampp/php/"`. Reinicia Apache después.
- No publicar este proyecto en internet tal como está. La configuración de la base de datos (usuario `root` sin contraseña) es solo para trabajar en local.

### ¿Se puede usar un MariaDB más nuevo con el PHP reciente?

Sí. PHP no está atado a una versión de MariaDB: el proyecto solo usa PDO con el driver de MySQL, y el script SQL funciona desde MariaDB 10.4 en adelante. XAMPP trae MariaDB 10.11, que sigue siendo una versión soportada, así que para trabajar no necesitas cambiar nada.

Si de todas formas quieres una versión más reciente (por ejemplo una 11.x), se puede cambiar el motor dentro de XAMPP a mano. No es un procedimiento oficial de XAMPP, así que haz el respaldo antes y guarda la carpeta vieja por si toca volver atrás:

1. Abre el Shell del panel de XAMPP y saca un respaldo de todo: `mysqldump -u root -p --all-databases > respaldo.sql`
2. Detén Apache y MySQL desde el panel y ciérralo.
3. Renombra `C:\xampp\mysql` a `mysql-old`.
4. Descarga el ZIP de Windows de la versión que quieras desde [mariadb.org/download](https://mariadb.org/download/) y descomprímelo para que su contenido quede en `C:\xampp\mysql`.
5. Copia desde `mysql-old` las carpetas `data`, `backup` y `scripts`, el archivo `bin\my.ini` y los `.bat` de la raíz (`mysql_installservice.bat` y `mysql_uninstallservice.bat`).
6. Inicia MySQL desde el panel y ejecuta el actualizador de tablas: `mysql_upgrade.exe` (en las versiones nuevas se llama `mariadb-upgrade.exe`).
7. Reinicia MySQL y revisa que la aplicación abra bien.

Si algo sale mal, borra la carpeta `mysql` nueva, devuelve `mysql-old` a su nombre y listo.

## Instalación en local con XAMPP

Necesitas XAMPP para Windows (con PHP 8.0 o superior, pero ya viste que conviene la última) y Git, este último solo si quieres clonar el repositorio.

**1. Copia el proyecto.** Puedes instalarlo en `C:\xampp\htdocs\galezarzal` o en otra carpeta, por ejemplo `C:\xampp\htdocs\mitienda`. Los enlaces usan `BASE_PATH`, calculado a partir de `APP_URL`.

```
git clone https://github.com/mihzuk/Galezarzal.git C:\xampp\htdocs\galezarzal
```

Si prefieres bajar el ZIP desde GitHub, descomprímelo y elige el nombre de carpeta que quieras. Revisa que `index.php` quede directamente dentro de esa carpeta y no en una subcarpeta.

**2. Enciende los servicios.** Abre el Panel de Control de XAMPP e inicia Apache y MySQL.

**3. Crea la base de datos.** Entra a phpMyAdmin (http://localhost/phpmyadmin) y:

1. Haz clic en Nueva, ponle de nombre `galezarzal`, elige el cotejamiento `utf8mb4_unicode_ci` y presiona Crear.
2. Selecciona la base `galezarzal` en el panel de la izquierda. El script no trae `CREATE DATABASE` ni `USE`, así que si lo importas sin tenerla seleccionada te sale el error "No database selected".
3. Ve a la pestaña Importar, elige `database/galezarzalBD.sql` y presiona Importar.
4. Al terminar deberías ver 17 tablas.

Si ya tenías la base importada antes de que existieran las tablas de mensajes de contacto y de recuperación de contraseña, no hace falta rehacerla: ejecuta `database/mensajeContacto.sql` y `database/tokenRecuperacion.sql` en la pestaña SQL, con la base seleccionada.

Si necesitas repetir la importación, borra primero la base desde Operaciones y vuélvela a crear. El script no usa `IF NOT EXISTS`, entonces sobre tablas que ya existen falla con "Table already exists".

**4. Configura la URL base y abre el sitio.** Por defecto `APP_URL` es `http://localhost/galezarzal`. Para usar otra carpeta o dominio sin editar el código, copia `includes/config.local.example.php` a `includes/config.local.php` y añade/descomenta, por ejemplo:

```php
define('APP_URL_OVERRIDE', 'http://localhost/mitienda');
```

También puedes configurar la variable de entorno `APP_URL` del servidor (tiene prioridad sobre `APP_URL_OVERRIDE`). Para un dominio propio, usa `https://midominio.com` o `https://midominio.com/subcarpeta`. Reinicia Apache si cambias variables de entorno. `BASE_PATH` se calcula automáticamente y sirve para enlaces y redirecciones. No subas `config.local.php` a Git.

Abre la URL configurada y comprueba inicio, catálogo, login, locales y favoritos.

La conexión a la base de datos se configura en `includes/config.php`: usuario `root`, sin contraseña y base `galezarzal`.
## Instalación en local con Docker

Como alternativa a XAMPP, Galezarzal cuenta con un entorno de desarrollo basado en Docker Compose (Issue #43). Esto permite trabajar con la misma configuración en Windows, Linux y macOS.

### Requisitos

- Docker Desktop o Docker Engine con Docker Compose.
- Git.
- Tener Docker iniciado antes de ejecutar los comandos.

### Instalación

1. Clona el repositorio:

   ```bash
   git clone https://github.com/mihzuk/Galezarzal.git
   cd Galezarzal
   ```

2. Crea el archivo de variables de entorno:

   ```bash
   cp .env.example .env
   ```

3. Abre el archivo `.env` y configura las contraseñas de la base de datos. Este archivo está excluido de Git y no debe subirse al repositorio.

4. Construye e inicia los contenedores:

   ```bash
   docker compose up -d --build
   ```

5. Comprueba el estado de los servicios:

   ```bash
   docker compose ps
   ```

6. Abre la aplicación en:

   http://localhost:8080/galezarzal/

### Configuración de variables de entorno

Las variables `DB_NAME`, `DB_USER`, `DB_PASS` y `MYSQL_ROOT_PASSWORD` son obligatorias. Docker Compose detiene el inicio si alguna está vacía o no está definida.

La configuración de correo es opcional y se realiza desde el archivo `.env`:

- `SMTP_HOST`, `SMTP_PORT` y `SMTP_SEGURIDAD`: conexión con el servidor SMTP.
- `SMTP_USUARIO` y `SMTP_CLAVE`: credenciales del correo.
- `CORREO_REMITENTE` y `CORREO_REMITENTE_NOMBRE`: datos del remitente.
- `CORREO_EQUIPO`: destinatarios de los mensajes de contacto.
- `MOSTRAR_ENLACE_RECUPERACION`: desactivado por defecto (`false`).

Si el puerto y la seguridad SMTP quedan vacíos, PHP determina sus valores automáticamente.

El modo de recuperación en desarrollo debe utilizarse únicamente en entornos locales de pruebas. Docker puede presentar una IP interna distinta de localhost, por lo que el enlace podría no mostrarse en pantalla. Se conserva la restricción de seguridad existente.

El SMTP se utiliza para la recuperación de contraseña. Los mensajes de contacto continúan utilizando `mail()`.

Nunca subas el archivo `.env` ni credenciales reales al repositorio.

### Servicios

| Servicio | Tecnología | Puerto |
|---|---|---|
| web | PHP 8.3 + Apache + PDO MySQL | 8080 |
| db | MySQL 8.4 | 3306 interno |

La base de datos se inicializa automáticamente mediante el archivo `database/galezarzalBD.sql` cuando se crea el volumen por primera vez.

Los datos se almacenan en el volumen `mysql_data`, lo que permite conservarlos al detener o recrear los contenedores.

### Comandos útiles

```bash
# Iniciar los contenedores
docker compose up -d

# Consultar el estado
docker compose ps

# Consultar los registros
docker compose logs

# Reconstruir después de modificar el código
docker compose up -d --build

# Detener y eliminar los contenedores
docker compose down
```

No utilices `docker compose down -v` si quieres conservar la información de la base de datos, ya que este comando elimina el volumen.

### Compatibilidad con XAMPP

Docker es una alternativa de desarrollo y no reemplaza XAMPP. Ambos entornos pueden funcionar de manera independiente y utilizan bases de datos separadas.

### Estado de integración

Pruebas realizadas:

- Construcción e inicio de los contenedores.
- Inicialización de MySQL desde un volumen nuevo.
- Importación automática de las 17 tablas.
- Carga de los datos de ejemplo.
- Conexión PHP con MySQL mediante `getenv()`.
- Consulta de locales y productos.
- Registro e inicio de sesión de usuarios.
- Confirmación del almacenamiento de nuevos usuarios en MySQL.
- Conservación de los datos al recrear los contenedores.
- Funcionamiento simultáneo con XAMPP.
- Protección de las credenciales mediante `.gitignore` y `.dockerignore`.
- Validación de variables obligatorias de la base de datos.
- Rechazo de contraseñas vacías en Docker Compose.
- Lectura de variables SMTP predeterminadas y personalizadas desde PHP.
- Activación y desactivación del modo de recuperación mediante variables de entorno.
- Verificación de las restricciones de recuperación con direcciones IP simuladas.


Se identificó una URL incorrecta en una imagen de los datos de ejemplo. Se corrigió únicamente en la base de datos de pruebas, sin modificar el archivo SQL del repositorio.

Queda pendiente la verificación desde un clon limpio del repositorio y la integración definitiva del Issue #18. Hasta entonces, la configuración de las credenciales mediante variables de entorno se considera provisional.

## Primeros pasos en la aplicación

Los datos de `galezarzalBD.sql` son inventados. El usuario de ejemplo (`demo@example.com`, con rol de administrador) no tiene una contraseña válida, así que no sirve para iniciar sesión. Lo primero es crear tu propia cuenta.

Para eso entra a http://localhost/galezarzal/usuario/ingresarCuenta.php, abre la pestaña Crear cuenta y llena el formulario (la contraseña debe tener mínimo seis caracteres). La cuenta nace con rol de comprador.

Si quieres publicar un local, inicia sesión y usa el botón "tengo un local" en la página de inicio. Al terminar el asistente pasas a ser vendedor, pero tu local queda pendiente y no aparece en el inicio ni en el buscador hasta que un administrador lo apruebe.

**Recuperar la contraseña en local.** Cuando alguien pide restablecer su contraseña, el sitio le manda un enlace por correo. En tu equipo no hay servidor de correo, así que ese correo no llegaría. Para trabajar sin él, copia `includes/config.local.example.php` como `includes/config.local.php` (Git ignora ese archivo, así que no se sube). Con eso el sitio no envía correo: el enlace aparece en pantalla, en un recuadro de "Modo desarrollo", y también queda en `logs/recuperacion.log`. El recuadro solo se muestra si abres el sitio desde el mismo equipo (`localhost`); si lo abres desde el celular u otro computador de la red, busca el enlace en ese archivo de log.

**Configurar el correo para que el envío de la recuperación sea real.** El sitio envía el correo de recuperación por SMTP si le das los datos de una cuenta de correo, por ejemplo una cuenta del equipo en Gmail. En Gmail la cuenta debe tener la verificación en dos pasos y necesitas crear una "contraseña de aplicación" (no sirve la contraseña normal). Pon estos datos en `includes/config.local.php` (copia `config.local.example.php`, que trae el ejemplo comentado), o como variables de entorno con los mismos nombres si publicas el sitio en un contenedor u hosting:

| Ajuste | Para qué sirve |
|---|---|
| `SMTP_HOST` | Servidor de correo, por ejemplo `smtp.gmail.com`. Si no existe, el sitio usa `mail()` de PHP |
| `SMTP_PORT` | `587` (por defecto) o `465` |
| `SMTP_SEGURIDAD` | `tls` (por defecto con el 587), `ssl` (con el 465) o `ninguna` (solo hacia el propio equipo) |
| `SMTP_USUARIO` y `SMTP_CLAVE` | Cuenta y contraseña con las que se inicia sesión |
| `CORREO_REMITENTE` y `CORREO_REMITENTE_NOMBRE` | Remitente que ve quien recibe el correo (por defecto, la cuenta SMTP y el nombre del sitio). `CORREO_REMITENTE` es el mismo ajuste de los mensajes de contacto |

Para probar el envío real en tu equipo, pon `MOSTRAR_ENLACE_RECUPERACION` en `false` o quita esa línea, porque con el modo desarrollo activo no se envía correo. Si el correo no se puede enviar (datos incorrectos, servidor caído o sin correo configurado), la persona ve un aviso de que no se pudo enviar, el enlace no se muestra en pantalla y queda vencido; el motivo técnico se guarda en `logs/errores.log`, sin contraseñas. Un detalle para el hosting: muchos hostings gratuitos desactivan `mail()` o bloquean los puertos SMTP, por eso conviene comprobarlo al elegirlo (issue #24). Por ahora, el SMTP solo se usa en la recuperación de contraseña; los mensajes de contacto siguen saliendo con `mail()`.

**Decisión sobre el mensaje cuando el envío falla.** Si el correo no se puede enviar, solo quien escribe un correo registrado ve "No se pudo enviar el correo de recuperación", porque el envío solo se intenta cuando la cuenta existe. Quien escribe un correo no registrado ve el mensaje de éxito de siempre. Con el envío funcionando no hay ninguna diferencia. Se aceptó así para cumplir el escenario 2 del Issue #11 (avisar cuando el correo no sale). Pendiente de confirmar con el PO. Además, con un servidor SMTP que no responde, la solicitud de un correo registrado puede tardar hasta 8 segundos (tiempo máximo de conexión y de espera en `includes/smtp.php`).

Sin ese archivo, el sitio se comporta como en producción: nunca muestra el enlace en pantalla. Eso es a propósito, porque si se mostrara en un sitio publicado cualquiera podría cambiarle la contraseña a otra persona. No copies `config.local.php` al servidor donde publiques el sitio.

**Correo de los mensajes de contacto.** Cada mensaje del formulario de Ayuda y Contacto se guarda en la base y, además, se manda por correo al equipo. Para activarlo define `CORREO_EQUIPO` (uno o varios correos separados por coma) y, si tu hosting lo exige, `CORREO_REMITENTE` (una dirección de tu dominio desde la que sale el correo). Se pueden poner como variables de entorno del servidor o en `includes/config.local.php` (hay un ejemplo comentado en `includes/config.local.example.php`). Si no están definidas, o si el servidor no puede enviar el correo, el mensaje se guarda igual y aparece en el panel de administración, y el aviso queda en `logs/errores.log`; quien escribió no ve ningún error. En el servidor publicado, si usas `config.local.php`, que tenga solo esas líneas y nunca `MOSTRAR_ENLACE_RECUPERACION`.

Y como el proyecto no trae ningún administrador utilizable, ese rol hay que asignarlo a mano. En phpMyAdmin, con la base `galezarzal` seleccionada, ve a la pestaña SQL y ejecuta esto cambiando el correo por el de tu cuenta:

```sql
UPDATE usuario SET idRol = 3 WHERE email = 'tu_correo@ejemplo.com';
```

Cierra sesión y vuelve a entrar, porque el rol se guarda en la sesión al ingresar. En el menú de Configuración te va a aparecer la parte de administración, y los locales pendientes los apruebas en http://localhost/galezarzal/admin/moderarLocales.php.

## Si algo falla

- **Error 404, página sin estilos o enlaces rotos.** Comprueba que `APP_URL` corresponda al dominio y carpeta reales y que el directorio `local/` conserve las minúsculas.
- **"Error de conexión a la base de datos".** Revisa que MySQL esté encendido, que la base se llame `galezarzal` y que `root` no tenga contraseña. Si la tiene, cambia `DB_PASS` en `includes/config.php`.
- **Errores de sintaxis o `Call to undefined function str_contains()`.** Tu PHP es anterior a la 8.0. Actualiza XAMPP.
- **Apache no arranca porque el puerto 80 está ocupado.** Cambia el puerto en la configuración de XAMPP y entra con `http://localhost:PUERTO/galezarzal/`.

## Lo que Galezarzal no hace (por ahora)

Es una vitrina y un canal de contacto, no una tienda con pagos en línea. La compra se acuerda directamente entre comprador y vendedor por WhatsApp y no hay pasarela de pago.

La recuperación de contraseña funciona con enlaces de un solo uso que vencen a los 60 minutos, pero el envío del correo depende de que el servidor tenga correo configurado: por SMTP con los ajustes de `includes/config.local.php` (o variables de entorno), o con `mail()`, que en XAMPP no viene listo (ver "Configurar el correo para que el envío de la recuperación sea real" más arriba). Por seguridad, el enlace nunca se muestra en pantalla a menos que actives el modo desarrollo en tu propio equipo (ver "Recuperar la contraseña en local" más arriba).

La guía de instalación incluye XAMPP y Docker Compose. En servidores Linux, el módulo de locales utiliza la carpeta `local/` y los nombres de las tablas SQL en minúscula, tal como están en `database/galezarzalBD.sql`.

Gracias a la configuración centralizada mediante `APP_URL` y `BASE_PATH` en `includes/config.php` (Issue #10), el proyecto puede instalarse en diferentes carpetas o dominios sin modificar los enlaces internos.

Si agregas código nuevo, escribe siempre en minúscula los nombres de carpeta y de tabla.
## Equipo

Mantenemos el repositorio [@josdaver3000](https://github.com/josdaver3000), [@Johan-v-p](https://github.com/Johan-v-p), [@mihzuk](https://github.com/mihzuk) y [@lizarazo2005](https://github.com/lizarazo2005). Lo desarrolla el grupo de Agora: Cristian, que es el Scrum Master fijo, Divis y Juan Cardona. Los roles y los cambios en el equipo están en [`docs/scrum.md`](docs/scrum.md#roles).

## Proceso Scrum y documentación

Trabajamos con Scrum y un tablero Kanban en GitHub Projects. Cómo lo hacemos, con las ceremonias y las plantillas, está en la carpeta `docs/`:

- [Cómo trabajamos con Scrum](docs/scrum.md): roles y cambios en el equipo, Product Goal, duración del sprint, ceremonias, tablero, Git y cambios de diseño.
- [Definition of Done](docs/DoD.md) y [Definition of Ready](docs/DoR.md).
- [Requerimientos funcionales](docs/requerimientos/funcionales.md) y [no funcionales](docs/requerimientos/no-funcionales.md).
- Diagramas en código (Mermaid): [entidad-relación](docs/diagramas/er.md), [clases](docs/diagramas/clases.md), [casos de uso](docs/diagramas/casos-de-uso.md), [secuencia](docs/diagramas/secuencia.md) y [arquitectura](docs/diagramas/arquitectura.md).
- [Colaboración entre grupos](docs/colaboracion-entre-grupos.md) y [backlog inicial](docs/backlog-inicial.md).
- Los documentos originales de Desarrollo de Software I (ICONIX): el [documento funcional](docs/legacy/Documento_Funcional_ICONIX.pdf) y los [diagramas en draw.io](docs/legacy/Diagramas_ICONIX.drawio).
- Los criterios de aceptación en Gherkin están en [`features/`](features/) y las actas en [`docs/actas/`](docs/actas/).

Si un cambio modifica el diseño original, hay que actualizar los diagramas y la documentación en el mismo pull request.

## Cómo contribuir

La rama `main` está protegida: nadie sube cambios directo, todo entra con un pull request aprobado. Trabajamos con una tarea por Issue, una rama y un pull request.

1. Elige un Issue del Backlog en el Project, asígnatelo y muévelo a In progress.
2. Actualiza `main` y crea una rama nueva para la tarea:

   ```
   git switch main
   git pull origin main
   git switch -c feature/nombre-de-la-tarea
   ```

   Usamos `feature/...` para funciones nuevas, `fix/...` para correcciones y `docs/...` para documentación.

3. Haz los cambios, pruébalos en XAMPP y sube la rama:

   ```
   git add .
   git commit -m "feat: descripción breve del cambio"
   git push -u origin feature/nombre-de-la-tarea
   ```

4. Abre un pull request hacia `main` y escribe en la descripción `Closes #número-del-issue`.
5. Espera la revisión. Si piden cambios, corrígelos en la misma rama y haz push; el pull request se actualiza solo.
6. Cuando lo aprueben y se una a `main`, borra la rama. Para la siguiente tarea crea una rama nueva (no reutilices la anterior) y siempre después de hacer `git pull` en `main`.

## Rutas configurables — Issue #10

`includes/config.php` es el punto central de `APP_URL` y `BASE_PATH`. Los enlaces internos y redirecciones usan `BASE_PATH`, mientras que los enlaces absolutos (por ejemplo, recuperación de contraseña) usan `APP_URL`. La instalación puede usar un nombre de carpeta distinto o un dominio propio ajustando únicamente `APP_URL` mediante el entorno o `APP_URL_OVERRIDE` en `includes/config.local.php`.

**Pruebas sugeridas:** abrir inicio, login, buscador, ficha de local, catálogo, favoritos y panel de configuración; comprobar las redirecciones de formularios y páginas de error; repetir en una carpeta distinta y en la raíz del dominio. La prueba en un navegador con base de datos real debe realizarse en el entorno de despliegue.
