# Demostración publicada con HTTPS

Esta guía cumple la historia técnica **#24** (épica #5, RNF-02 y RNF-10): dónde corren los contenedores de Galezarzal, cómo se publica la demostración y cómo se vigila.

| | |
|---|---|
| Dirección de la demostración | _Pendiente: se completa al publicar (y se enlaza en el README el 14 de diciembre)_ |
| Página de estado pública | _Pendiente: se completa al crear el monitor_ |
| Datos | Solo de demostración. Nunca correos ni contraseñas de personas reales |

## 1. Dónde publicamos y por qué

La nota del issue pedía, en orden de preferencia: (1) una plataforma de contenedores con plan gratuito **y** un MySQL gratuito aparte; (2) un hosting compartido de PHP y MySQL, sin Docker en producción.

Revisamos las opciones el **8 de diciembre de 2026**. Los planes gratuitos cambian seguido (varios cambiaron este mismo año), así que vuelve a comprobar antes de crear la cuenta.

| Opción | Qué encontramos | Veredicto |
|---|---|---|
| Render (servicio web gratis) | Se duerme tras 15 minutos sin visitas; el disco no es persistente y no ofrece MySQL propio | No: los datos no sobreviven |
| Koyeb (instancia gratis) | Se apaga tras una hora sin tráfico, sin volúmenes, y pide tarjeta con una retención de 29 USD | No |
| Fly.io | El plan gratuito nuevo (desde el 23 de noviembre de 2026) dura 7 días sin tarjeta; después son 5 USD de uso al mes con tarjeta, y los volúmenes se cobran | No: no es gratis de forma estable |
| MySQL gratis en Aiven | Ya no se pueden crear servicios MySQL gratuitos (desde el 6 de noviembre de 2026) y los que existían se apagan el 21 de diciembre | No |
| MySQL gratis en PlanetScale | Quitó su plan gratuito | No |
| **Oracle Cloud «Always Free»** | Una máquina virtual (Arm con 2 CPU y 12 GB, o dos AMD pequeñas de 1 GB) con disco propio y sin dormirse | **Elegida** |

Con las dos primeras opciones del issue descartadas por lo anterior (no hay MySQL gratuito aparte, y las plataformas gratis pierden los datos o se duermen), elegimos una **máquina virtual gratuita de Oracle Cloud con Docker Compose**. Es el mismo entorno de Docker del desarrollo, con MySQL en un volumen que se conserva, cron del sistema para las copias del #26 y sin depender de un MySQL de terceros. No es una «plataforma de contenedores» administrada, y esa es la diferencia con lo que decía el issue: la administramos nosotros.

**El Plan B del issue (hosting compartido de PHP y MySQL sin Docker) no lo evaluamos a fondo**: no se compararon proveedores concretos. Si Oracle no deja crear la cuenta o no hay capacidad, se evalúa con la misma lista de la sección 2, y el #29 subiría archivos en vez de una imagen.

### Riesgos de la opción elegida

- **Registro:** Oracle verifica una tarjeta al crear la cuenta y a veces rechaza solicitudes. No se cobra mientras uses solo lo gratuito. Debe hacerlo una persona del equipo con tarjeta.
- **Capacidad:** las máquinas Arm gratuitas a veces no tienen cupo en la región. La región de origen no se puede cambiar después: elige con cuidado.
- **Máquinas ociosas:** según la documentación de Oracle, una máquina gratuita con muy poca actividad durante 7 días puede ser reclamada. Este sitio es liviano y puede caer en esa categoría. Por eso las copias de seguridad (#26 y #27) y este repositorio son lo que nos permite reconstruir todo en minutos en otra máquina.
- **Cuenta inactiva:** entra a la consola de Oracle de vez en cuando; una cuenta sin uso durante 30 días puede suspenderse.
- **Cambios del plan:** Oracle redujo este año el cupo gratuito de las máquinas Arm. Si vuelve a cambiar, aplica el Plan B.
- **Correo:** Oracle trae cerrado el puerto 25 de salida. El SMTP por el 587 (recuperación de contraseña, #11) debe probarse en el servidor; los mensajes de contacto que usan `mail()` pueden no salir, y se guardan igual en la base.

Por todo esto el RNF-02 (95 %) se mide aquí como «mejor esfuerzo»: el porcentaje del monitor (sección 5) es la medida.

## 2. Revisión del plan elegido

Lo que pedía revisar el issue:

| Punto | Oracle Always Free + Docker Compose |
|---|---|
| PHP 8.1 o superior con parches | Lo define la imagen `php:8.3-apache` (Linux, no PHP-CGI de Windows, que es donde aplica el CVE-2024-4577). Para recibir el último parche 8.3.x, construye con `build --pull` |
| MySQL o MariaDB y cuánto dura | MySQL 8.4 en un contenedor propio con volumen; no vence |
| HTTPS con subdominio gratis | Caddy saca y renueva el certificado solo, con un subdominio gratuito (por ejemplo, de DuckDNS) apuntando a la IP del servidor. Comprueba que el servicio siga gratis cuando lo crees |
| Si se duerme | No se duerme (ver riesgo de máquina ociosa) |
| Si datos y `logs/` se conservan | Sí: `mysql_data` y `app_logs` son volúmenes que `build` y `up` no tocan |
| Correo y cron | Cron del sistema, sí (copias del #26). Correo: ver el riesgo del puerto 25 |
| Renovaciones y publicidad | No hay renovaciones periódicas ni publicidad en el sitio |

## 3. Publicar la primera vez

1. **Cuenta y máquina.** Crea la cuenta de Oracle Cloud y una máquina virtual Ubuntu dentro de lo gratuito (Arm de 2 CPU y 12 GB si hay cupo). Guarda la llave SSH en un lugar privado, nunca en el repositorio.
2. **Puertos.** En la red de la máquina permite la entrada por los puertos **80 y 443** (además del 22). Las imágenes de Ubuntu de Oracle suelen traer también reglas del firewall de la propia máquina que bloquean todo menos el 22: si el sitio no abre desde afuera, revisa ahí.
3. **Subdominio.** Crea un subdominio gratuito y apúntalo a la IP pública de la máquina.
4. **Docker y el código.**

   ```bash
   curl -fsSL https://get.docker.com | sudo sh
   sudo usermod -aG docker $USER      # cierra la sesión SSH y vuelve a entrar
   git clone https://github.com/mihzuk/Galezarzal.git
   cd Galezarzal
   ```

5. **Variables.** Copia la plantilla y cambia **todas** las contraseñas (largas y distintas). El archivo `.env` no se sube a Git.

   ```bash
   cp deploy/env.prod.example .env
   nano .env
   ```

6. **Levantar todo.**

   ```bash
   docker compose -f docker-compose.prod.yml build --pull
   docker compose -f docker-compose.prod.yml up -d
   docker compose -f docker-compose.prod.yml ps
   ```

   La base se crea sola con el esquema, los datos de referencia y los **datos de demostración** (`01`, `02` y `03`), y el usuario de la aplicación queda con permisos mínimos. Caddy tarda un momento en obtener el certificado.
7. **Primer administrador de la demostración.** Usa un correo inventado `@example.com` y una contraseña propia; compártela con el equipo por un canal privado.

   ```bash
   docker compose -f docker-compose.prod.yml exec -T \
     -e ADMIN_EMAIL=admin.demo@example.com -e ADMIN_USERNAME=admindemo \
     -e ADMIN_NOMBRE=Admin -e ADMIN_APELLIDO=Demo -e ADMIN_PASSWORD='una-clave-larga' \
     web php scripts/crear-admin.php
   ```

8. **Comprobar** (sección 6) y escribir la dirección en la tabla de arriba.

## 4. Publicar una versión nueva

```bash
cd Galezarzal
git pull origin main
docker compose -f docker-compose.prod.yml build --pull
docker compose -f docker-compose.prod.yml up -d
```

Solo se reconstruye `web`; la base y sus cuentas no se tocan. **Nunca uses `docker compose down -v`**: borra los volúmenes y con ellos la base. Cuando el #29 esté listo, este paso lo hará la CI al fusionar en `main`.

Para volver a una versión anterior: `git checkout <etiqueta>` y repetir `build` y `up -d` (el detalle de la reversa va en el #25).

## 5. Chequeo de salud y monitoreo

`salud.php` (en la raíz del sitio) hace una consulta mínima a la base (`SELECT 1`):

| Situación | Respuesta |
|---|---|
| Aplicación y base bien | `200` con `{"app":"ok","db":"ok"}` |
| La base no responde | `503` con `{"app":"ok","db":"error"}`, sin versiones, rutas ni mensajes de error. El detalle técnico queda en el registro del servidor |

Responde igual a `GET` y `HEAD`, no se ve afectado por el modo mantenimiento y tiene un tiempo máximo de 3 segundos para conectarse. El servicio `web` lo usa como `healthcheck` de Docker.

**Monitor de disponibilidad.** Crea una cuenta gratuita en UptimeRobot (el plan gratuito es solo para uso personal y no comercial, lo que cubre este proyecto académico):

1. Nuevo monitor de tipo HTTP(s) con la URL `https://TU-DOMINIO/salud.php` y el intervalo de 5 minutos (es el del plan gratuito).
2. Contactos de alerta: el correo del equipo (en el plan gratuito solo hay alertas por correo).
3. Crea una página de estado pública con ese monitor y copia su enlace a la tabla de arriba. El README lo enlaza el 14 de diciembre.

Si prefieren otra herramienta, StatusCake y Better Stack también tienen plan gratuito con alertas por correo y página de estado; compruébalo al crearla. El porcentaje de disponibilidad que muestre el monitor es la medida del RNF-02.

## 6. Cómo comprobar los escenarios

Desde `features/demostracion-publicada.feature`:

- **Abrir desde internet.** Con datos móviles (no el wifi de la casa), abre `https://TU-DOMINIO/`: debe cargar el catálogo con el candado.
- **HTTP redirige.** `curl -I http://TU-DOMINIO/` debe responder `301` o `308` con `Location: https://...`.
- **Chequeo de salud.** `curl -i https://TU-DOMINIO/salud.php` debe dar `200` y `{"app":"ok","db":"ok"}`.
- **Base caída.** `docker compose -f docker-compose.prod.yml stop db`, y `curl -i https://TU-DOMINIO/salud.php` debe dar `503` sin detalles. Espera hasta 10 minutos a que llegue el correo del monitor y vuelve con `... start db`.
- **Los datos sobreviven.** Crea una cuenta de prueba (con un correo `@example.com`), haz la publicación de la sección 4 y entra otra vez con esa cuenta.
- **Sin datos reales.** Entra a MySQL y busca correos que no sean de demostración; no debe salir ninguno:

  ```bash
  docker compose -f docker-compose.prod.yml exec db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
  ```

  ```sql
  SELECT iduser, email FROM usuario WHERE email NOT LIKE '%@example.com';
  ```

### Cuidado: el registro está abierto

Cualquiera que tenga el enlace puede crear una cuenta. Mientras sea una demostración, todo el equipo usa correos inventados `@example.com`. Antes de compartir el enlace con otras personas, desactiva el registro abierto desde el panel de administración, en la configuración de la plataforma (RF-22), o repasa la consulta de arriba y borra lo que no sea de demostración. Si hace falta empezar de cero, se borra el volumen de MySQL y se vuelve a levantar (`down -v` solo en este caso, a propósito).

## 7. Pendiente con otros paquetes

- **#22** (HTTPS): esta publicación ya redirige y marca la cookie como `Secure`; el #22 cierra el RNF-10 (por ejemplo, con HSTS).
- **#29** (despliegue automático) y **#28** (CI): el `Dockerfile` ahora instala también las dependencias de desarrollo (PHPUnit); para la imagen publicada conviene `--no-dev`. `salud.php` se puede agregar a `scripts/pruebas-humo.sh`.
- **#26 y #27**: programar la copia diaria con cron en el servidor y repetir la prueba de restauración ahí.
- **README** (#73): añadir la dirección de la demostración y el enlace de estado cuando esté fusionado.
