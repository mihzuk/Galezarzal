# Errores y registros en producción

Esta guía explica qué pasa cuando algo falla en el sitio, dónde queda el detalle técnico y cómo leerlo (Issue #20, RNF-03 y RNF-07).

## Qué pasa cuando algo falla

| Quién | Qué ve |
|---|---|
| La persona que usa el sitio | El mensaje «No pudimos cargar la página» con código 500. Nunca rutas, consultas SQL ni trazas, y nada de la página a medias. |
| El equipo | El detalle completo en el registro: tipo de error, mensaje, archivo y línea, la ruta pedida (sin la parte `?...`, que puede traer datos personales) y la traza. |

Esto no depende del `php.ini` del servidor. `includes/config.php` fija `display_errors` en apagado y `includes/errores.php` instala los manejadores:

- **Excepciones sin atrapar** (por ejemplo, una consulta que falla): se registran y se responde con el mensaje genérico.
- **Avisos y advertencias de PHP** (variable sin definir, etc.): se registran y no se muestran. La página sigue funcionando.
- **Errores fatales** (memoria agotada, etc.): se registran y se responde con el mensaje genérico.
- **Página a medias:** si algo falla a la mitad, lo que la página ya había escrito se descarta.
- **Consola** (`scripts/*.php`): el error va al registro y en pantalla sale una sola línea con la ruta del registro.

**Límite:** un error de sintaxis en el propio archivo que se abre (antes de que PHP ejecute nada) no lo puede atrapar el código. Por eso, en producción deja también `display_errors = Off` en el `php.ini` (la imagen Docker puede usar `php.ini-production`, que ya lo trae).

## Dónde queda el registro

El archivo se llama `errores.log`. La carpeta se elige así, en este orden:

| Prioridad | Carpeta | Cuándo |
|---|---|---|
| 1 | La de `LOG_DIR` | Si la defines en `includes/config.local.php` (`define('LOG_DIR', '/ruta');`) o como variable de entorno. **Es lo recomendado en producción:** una carpeta fuera de la carpeta pública del sitio. |
| 2 | `/var/log/galezarzal` | Si existe y se puede escribir (servidores Linux y Docker). |
| 3 | Carpeta temporal del sistema (`galezarzal-logs-...`) | Si el servidor es **Nginx** y no definiste lo anterior. Nginx ignora el `.htaccess`, así que dejar el registro dentro del proyecto lo haría descargable. Es temporal: se pierde al reiniciar. |
| 4 | `logs/` dentro del proyecto | Resto de casos (XAMPP y Apache). Se protege con un `.htaccess`, que solo Apache entiende. |

Probamos con Nginx y PHP-FPM reales: con el registro dentro del proyecto, `/logs/errores.log` se descargaba (código 200); con las opciones 1, 2 o 3 responde 404, y con la regla de abajo responde 403.

El archivo se crea con permisos `0640` y la carpeta con `0750`.

### Regla de Nginx (recomendada aunque el registro esté fuera)

Bloquea las carpetas que nunca deben servirse:

```nginx
location ~ ^/(logs|database|docs|features|scripts)/ { deny all; }
```

## Cómo leer el registro

- **XAMPP:** abre `logs/errores.log` dentro del proyecto.
- **Docker:** `docker compose exec web tail -n 50 logs/errores.log` (o en `/var/log/galezarzal/errores.log` si existe esa carpeta). Si el archivo no se puede escribir, el error se manda al registro del servidor: `docker compose logs web`.
- **Servidor Linux:** `tail -n 50 /var/log/galezarzal/errores.log`, o en la carpeta que hayas puesto en `LOG_DIR`.

Cada línea empieza con la fecha y la hora. Qué errores buscar primero: `Fallo de conexión a la BD` (credenciales o MySQL apagado), `RuntimeException` o `PDOException` (consultas) y `PHP fatal`.

## Reglas para quien programa

- Para registrar algo, usa `registrarError('mensaje')`. No uses `echo`, `var_dump` ni `die($e->getMessage())` para mostrar errores.
- **No pongas contraseñas, tokens ni datos personales en el mensaje.** El registro es técnico, pero se copia y se comparte.
- Si atrapas una excepción con `try/catch`, regístrala y muestra un mensaje amable a la persona (como hace `getDB()`).

## Tamaño y rotación

El archivo crece sin límite. En un servidor Linux, rótalo con `logrotate` (por ejemplo, `/etc/logrotate.d/galezarzal`):

```
/var/log/galezarzal/*.log {
    weekly
    rotate 4
    compress
    missingok
    notifempty
    create 0640 www-data www-data
}
```

## Cómo comprobar que funciona

1. Crea un archivo `prueba-error.php` en la raíz del proyecto (no lo subas a Git):

   ```php
   <?php
   require __DIR__ . '/includes/config.php';
   echo 'texto a medias';
   throw new RuntimeException("SELECT * FROM usuario WHERE clave='x'");
   ```

2. Ábrelo en el navegador. Debes ver solo «No pudimos cargar la página», sin la consulta, sin rutas y sin «texto a medias».
3. Mira el registro: debe estar la línea con `RuntimeException`, el archivo y la línea.
4. Si el sitio está en Nginx, intenta abrir `/logs/errores.log` en el navegador: no debe descargarse.
5. Borra `prueba-error.php`.

## Pendiente con Docker

La imagen funciona hoy sin cambios, porque el `Dockerfile` ya bloquea `/logs/` en Apache. Para que el registro sobreviva cuando se recrea el contenedor y quede fuera de la carpeta pública, hay que pedirle al responsable del `Dockerfile` (Juan) estas líneas y montar un volumen en `/var/log/galezarzal` en `docker-compose.prod.yml`:

```dockerfile
RUN mkdir -p /var/log/galezarzal \
    && chown www-data:www-data /var/log/galezarzal \
    && chmod 750 /var/log/galezarzal
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
```

Con la carpeta creada, el código la usa solo (prioridad 2). El `php.ini-production` deja `display_errors` apagado desde el arranque.
