# Demostración publicada con HTTPS

Esta guía cumple la historia técnica **#24** (épica #5, RNF-02 y RNF-10): dónde corre Galezarzal, cómo se publica la demostración y cómo se vigila.

| | |
|---|---|
| Dirección de la demostración | _Pendiente: se completa al publicar (y se enlaza en el README el 14 de diciembre)_ |
| Página de estado pública | _Pendiente: se completa al crear el monitor_ |
| Datos | Solo de demostración. Nunca correos ni contraseñas de personas reales |

## 0. Lo que usamos: un solo servicio gratis en Render

El equipo no tiene presupuesto, así que la demostración corre en **un Web Service gratis** con la imagen `ghcr.io/mihzuk/galezarzal-marketplace:render`. Esa imagen (`Dockerfile.render`) es la normal más MariaDB dentro del mismo contenedor, porque los servicios privados y los discos de Render son de pago.

Al arrancar, `deploy/render/iniciar.sh`:

1. Arranca MariaDB (configurada para poca memoria en `deploy/render/mariadb.cnf`).
2. Crea la base con `01_esquema.sql`, `02_datos_referencia.sql` y `03_datos_demo.sql`.
3. Crea el usuario de la aplicación solo con permisos de datos (como `05_permisos_docker.sh`).
4. Pone Apache en el puerto que da Render (`PORT`) y lo arranca.

La CI la prueba en el job `render`: construye la imagen, la arranca con 512 MB y comprueba `salud.php`.

**Lo que hay que saber:** sin disco, cada vez que el servicio se duerme (15 minutos sin visitas) o se publica una versión nueva, la base vuelve a los datos de demostración. Lo que se cree en la demo se pierde después. Para la sustentación, abre el sitio unos minutos antes.

**Crear el servicio (una vez):**

1. **New > Web Service > Deploy an existing image from a registry**, imagen `ghcr.io/mihzuk/galezarzal-marketplace:render`, plan **Free**.
2. Variables: ninguna es obligatoria. La base, el usuario y la contraseña se crean solos, y `APP_URL` sale de la dirección que da Render. `MOSTRAR_ENLACE_RECUPERACION` queda en `false`.
3. **Health Check Path:** `/galezarzal/salud.php`.
4. **Settings > Deploy Hook:** se guarda en GitHub como el secreto `RENDER_DEPLOY_HOOK`. Desde ahí cada fusión en `main` publica sola (sección 4).

Las secciones 1 a 3 describen la opción de pago (MySQL aparte con disco), por si algún día hay presupuesto.

## 1. Dónde publicamos

En **Render**, con dos servicios:

| Servicio | Qué es | Plan |
|---|---|---|
| `galezarzal` (Web Service) | La imagen `ghcr.io/mihzuk/galezarzal-marketplace:latest` que publica el workflow `despliegue.yml` (#29) en GitHub Container Registry | Gratis o Starter (ver abajo) |
| `mysql` (Private Service) | MySQL desde la plantilla [render-examples/mysql](https://github.com/render-examples/mysql), con un disco en `/var/lib/mysql` | De pago: los servicios privados y los discos no existen en el plan gratis |

Render pone el HTTPS (certificado automático en `*.onrender.com`) y redirige `http://` a `https://`. El MySQL privado no tiene dirección pública: solo lo ven los servicios de la misma cuenta y región.

**Precio.** Los planes cambian. **Confirma el precio en el panel de Render antes de crear cada servicio.** Como referencia, en diciembre de 2026 el servicio privado más pequeño (Starter) se cobra por mes y el disco aparte por GB. El Web Service gratis se duerme tras 15 minutos sin visitas (la primera visita tarda cerca de un minuto) y no tiene consola (Shell). Si el monitor de la sección 5 lo mantiene despierto, el plan gratis cubre un servicio encendido todo el mes.

### Riesgos

- **Se duerme (plan gratis):** la primera visita tras un rato quieto es lenta. Para la Sprint Review, abre el sitio unos minutos antes, o sube el Web Service a Starter.
- **Red privada:** el Web Service y el MySQL deben estar en la **misma región**. Si con el plan gratis la aplicación no llega al MySQL (`salud.php` da 503 con todo encendido), sube el Web Service a Starter.
- **Copias:** el disco de Render guarda los datos entre publicaciones, pero no es una copia de seguridad. Las copias del #26 y #27 siguen siendo necesarias.
- **Correo:** el SMTP (recuperación de contraseña, #11) debe probarse en Render. Los mensajes de contacto que usan `mail()` pueden no salir, y se guardan igual en la base.

Por todo esto el RNF-02 (95 %) se mide aquí como «mejor esfuerzo»: el porcentaje del monitor (sección 5) es la medida.

## 2. Revisión del plan elegido

| Punto | Render (Web Service con imagen + MySQL privado con disco) |
|---|---|
| PHP 8.1 o superior con parches | Lo define la imagen `php:8.3-apache` del `Dockerfile` (Linux, no PHP-CGI de Windows, donde aplica el CVE-2024-4577) |
| MySQL y cuánto dura | MySQL 8 de la plantilla de Render, en un disco propio; no vence mientras el servicio exista |
| HTTPS | Render da el certificado y la redirección de `http` a `https` en `*.onrender.com` |
| Si se duerme | El Web Service gratis sí, tras 15 minutos sin visitas; el MySQL privado no |
| Si los datos se conservan | Sí: están en el disco del MySQL; publicar una imagen nueva no lo toca |
| Correo y cron | Correo: ver riesgos. Cron: Render tiene Cron Jobs de pago; las copias se deciden en el #26 |
| Renovaciones y publicidad | No hay renovaciones periódicas ni publicidad en el sitio |

## 3. Publicar la primera vez

Lo hace una persona con acceso de administración al repositorio y a la cuenta de Render.

1. **Imagen pública en GitHub.** En el repositorio, **Packages > galezarzal-marketplace > Package settings > Change visibility > Public**. Así Render la descarga sin credenciales. (La imagen aparece después de la primera ejecución de `despliegue.yml` en `main`.)
2. **MySQL en Render.**
   1. Haz un fork de [render-examples/mysql](https://github.com/render-examples/mysql) (o usa el botón «Deploy to Render» de su README).
   2. **New > Private Service** con ese repositorio, en la misma región que vas a usar para la web.
   3. Variables: `MYSQL_DATABASE=galezarzal` (los scripts usan ese nombre), `MYSQL_USER=galezarzal_app`, y `MYSQL_PASSWORD` y `MYSQL_ROOT_PASSWORD` largas y distintas (o que Render las genere).
   4. **Disk:** montado en `/var/lib/mysql`. Con 1 GB sobra para la demostración.
   5. Revisa el precio que muestra el panel y crea el servicio.
3. **Cargar los scripts de la base.** Cuando el MySQL esté «Live», abre su **Shell** en Render y ejecuta (descarga los scripts de `main`, que es público):

   ```bash
   export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"
   URL=https://raw.githubusercontent.com/mihzuk/Galezarzal/main/database
   for f in 01_esquema 02_datos_referencia 03_datos_demo; do
     curl -fsSL "$URL/$f.sql" | mysql -uroot || { echo "Fallo en $f"; break; }
   done
   ```

   Si la consola no tiene `curl`, abre cada archivo de `database/` en GitHub, cópialo y pégalo dentro de `mysql -uroot -p` en el mismo orden.

   Después deja al usuario de la aplicación solo con los permisos mínimos (como `05_permisos_docker.sh`; `04_usuario_aplicacion.sql` no hace falta porque la plantilla ya creó el usuario):

   ```bash
   mysql -uroot -e "REVOKE ALL PRIVILEGES ON galezarzal.* FROM '$MYSQL_USER'@'%'; GRANT SELECT, INSERT, UPDATE, DELETE ON galezarzal.* TO '$MYSQL_USER'@'%';"
   ```

4. **Web Service.** **New > Web Service > Deploy an existing image from a registry**, imagen `ghcr.io/mihzuk/galezarzal-marketplace:latest`, en la **misma región** que el MySQL.
5. **Variables del Web Service** (Environment):

   | Variable | Valor |
   |---|---|
   | `DB_HOST` | El nombre interno del MySQL (en el MySQL, **Connect > Internal**, sin el `:3306`) |
   | `DB_NAME` | `galezarzal` |
   | `DB_USER` | El mismo `MYSQL_USER` del MySQL |
   | `DB_PASS` | El mismo `MYSQL_PASSWORD` del MySQL |
   | `APP_URL` | `https://NOMBRE.onrender.com/galezarzal` (la imagen sirve la aplicación en la carpeta `/galezarzal/`) |
   | `MOSTRAR_ENLACE_RECUPERACION` | `false` |
   | `DEMO_PASSWORD` | Opcional, solo con la imagen `:render`. Clave (mínimo 6 caracteres) de las cuentas de prueba `admin@example.com`, `comprador@example.com` y `vendedor@example.com` (dueña de Esencia Boutique). Se crean cada vez que la base arranca de cero |
   | `DEMO_WHATSAPP` | Opcional, solo con la imagen `:render`. Celular (10 dígitos) que se pone a los locales de demostración para que funcione el botón «Escríbele por WhatsApp» |

   Las de correo (`SMTP_HOST`, `SMTP_PORT`, etc.) solo si se usan. Las contraseñas van solo en Render, nunca en el repositorio.
6. **Health Check Path** (Settings): `/galezarzal/salud.php`.
7. **Deploy Hook.** En **Settings > Deploy Hook** copia la URL y pásasela **por un canal privado** a quien administra los secretos de GitHub (Juan, #29). Se guarda en **Settings > Secrets and variables > Actions** como `RENDER_DEPLOY_HOOK`. Esa URL permite publicar: no la pegues en issues, PR ni chats del grupo.
8. **Comprobar** (sección 6) y escribir la dirección en la tabla de arriba.

La raíz `https://NOMBRE.onrender.com/` muestra la carpeta de Apache; la demostración está en `/galezarzal/`. Para servirla en la raíz hay que cambiar el `Dockerfile` (ver sección 7).

## 4. Publicar una versión nueva

Es automático (#29): al fusionar en `main` y pasar la CI, `despliegue.yml` publica la imagen en GHCR y llama al Deploy Hook. Render cambia la imagen del Web Service; el MySQL y su disco no se tocan. También se puede publicar a mano con **Manual Deploy** en el panel de Render.

Para publicar a mano, volver a una versión anterior y verificar después, sigue la [guía de despliegue](despliegue.md) (#25).

## 5. Chequeo de salud y monitoreo

`salud.php` hace una consulta mínima a la base (`SELECT 1`):

| Situación | Respuesta |
|---|---|
| Aplicación y base bien | `200` con `{"app":"ok","db":"ok"}` |
| La base no responde | `503` con `{"app":"ok","db":"error"}`, sin versiones, rutas ni mensajes de error. El detalle técnico queda en los registros de Render |

Responde igual a `GET` y `HEAD`, no se ve afectado por el modo mantenimiento y tiene un tiempo máximo de 3 segundos para conectarse. Render lo usa como Health Check.

**Monitor de disponibilidad.** Crea una cuenta gratuita en UptimeRobot (el plan gratuito es solo para uso personal y no comercial, lo que cubre este proyecto académico):

1. Nuevo monitor de tipo HTTP(s) con la URL `https://NOMBRE.onrender.com/galezarzal/salud.php` y el intervalo de 5 minutos (el del plan gratuito).
2. Contactos de alerta: el correo del equipo (en el plan gratuito solo hay alertas por correo).
3. Crea una página de estado pública con ese monitor y copia su enlace a la tabla de arriba. El README lo enlaza el 14 de diciembre.

Si prefieren otra herramienta, StatusCake y Better Stack también tienen plan gratuito con alertas por correo y página de estado; compruébalo al crearla. El porcentaje de disponibilidad que muestre el monitor es la medida del RNF-02.

## 6. Cómo comprobar los escenarios

Desde `features/demostracion-publicada.feature`:

- **Abrir desde internet.** Con datos móviles (no el wifi de la casa), abre `https://NOMBRE.onrender.com/galezarzal/`: debe cargar el catálogo con el candado.
- **HTTP redirige.** `curl -I http://NOMBRE.onrender.com/galezarzal/` debe responder `301` o `308` con `Location: https://...`.
- **Chequeo de salud.** `curl -i https://NOMBRE.onrender.com/galezarzal/salud.php` debe dar `200` y `{"app":"ok","db":"ok"}`.
- **Base caída.** En el MySQL de Render, **Settings > Suspend Service**, y el mismo `curl` debe dar `503` sin detalles. Espera hasta 10 minutos a que llegue el correo del monitor y vuelve con **Resume Service**.
- **Los datos sobreviven.** Crea una cuenta de prueba (con un correo `@example.com`), publica una versión nueva (sección 4) y entra otra vez con esa cuenta.
- **Sin datos reales.** En el Shell del MySQL, busca correos que no sean de demostración; no debe salir ninguno:

  ```bash
  MYSQL_PWD="$MYSQL_PASSWORD" mysql -u"$MYSQL_USER" galezarzal \
    -e "SELECT iduser, email FROM usuario WHERE email NOT LIKE '%@example.com';"
  ```

### Primer administrador

`scripts/crear-admin.php` necesita una consola en el Web Service, que el plan gratis no tiene. Si el Web Service es Starter, abre su Shell y ejecuta:

```bash
cd /var/www/html/galezarzal
ADMIN_EMAIL=admin.demo@example.com ADMIN_USERNAME=admindemo ADMIN_NOMBRE=Admin \
ADMIN_APELLIDO=Demo ADMIN_PASSWORD='una-clave-larga' php scripts/crear-admin.php
```

Usa un correo inventado `@example.com` y comparte la contraseña con el equipo por un canal privado.

### Cuidado: el registro está abierto

Cualquiera que tenga el enlace puede crear una cuenta. Mientras sea una demostración, todo el equipo usa correos inventados `@example.com`. Antes de compartir el enlace con otras personas, desactiva el registro abierto desde el panel de administración, en la configuración de la plataforma (RF-22), o repasa la consulta de arriba y borra lo que no sea de demostración.

## 7. Pendiente con otros paquetes

- **`Dockerfile`** (Juan, #29): para servir la demostración en la raíz del dominio, la imagen podría redirigir `/` a `/galezarzal/` (por ejemplo, `RedirectMatch 302 "^/$" "/galezarzal/"` en su configuración de Apache). Hoy instala también las dependencias de desarrollo (PHPUnit); para la imagen publicada conviene `--no-dev`.
- **#22** (HTTPS): Render ya redirige a `https` y manda `X-Forwarded-Proto`, así que la cookie de sesión sale con `Secure`; el #22 cierra el RNF-10 (por ejemplo, con HSTS).
- **#28** (CI): `salud.php` se puede agregar a `scripts/pruebas-humo.sh`.
- **#26 y #27**: decidir cómo programar la copia diaria del MySQL de Render y repetir ahí la prueba de restauración.
- **README** (#73): añadir la dirección de la demostración y el enlace de estado cuando esté fusionado.
