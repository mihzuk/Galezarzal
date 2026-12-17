# Arquitectura y paquetes

Es una aplicación web en PHP, sin framework, sobre MySQL o MariaDB y servida con Apache. Para el desarrollo local se puede utilizar XAMPP o Docker Compose (Issue #43). Cada carpeta de la raíz del repositorio es un módulo.

Las rutas de la aplicación se configuran de forma centralizada mediante `APP_URL` y `BASE_PATH`, definidos en `includes/config.php` (Issue #10).

```mermaid
flowchart TB
    B[Navegador: móvil o escritorio]

    subgraph WEB[Servidor web Apache + PHP]
        direction TB
        IDX[index.php · Vitrina pública]

        subgraph MOD[Módulos]
            direction LR
            USR[usuario/<br/>registro, login,<br/>cuenta]
            LOC[local/<br/>crear, ver,<br/>buscar, mi local]
            CAT[catalogo/<br/>producto: ver,<br/>agregar, modificar]
            FAV[favoritos/]
            NOT[notificaciones/]
            CFG[configuracion/<br/>perfil, local,<br/>privacidad]
            ADM[admin/<br/>usuarios, moderación,<br/>plataforma, mensajes]
            AYU[ayudas/<br/>FAQ y contacto]
        end

        subgraph INC[includes/ · núcleo compartido]
            direction LR
            CONF[config.php<br/>APP_URL y BASE_PATH<br/>conexión PDO]
            AUT[aut_verifica.php<br/>sesión y roles]
            HF[header.php · footer.php]
            ERR[aut_visualizar_error.php]
            IMG[imagenes.php<br/>Resolucion de fotografias]
            SEG[csrf.php · validaciones.php<br/>recuperacion.php · correo.php]
            SMTP[smtp.php<br/>envío por SMTP o mail]
            PLAT[configuracion.php · mantenimiento.php<br/>parámetros de la plataforma]
        end

        ASSETS[assets/css/]
        DEMO[assets/img/demo/]
    end

    URL[Configuración de URL base]
    DB[(MySQL<br/>17 tablas)]

    B -->|HTTP| IDX
    B -->|HTTP| MOD
    URL -->|APP_URL| CONF
    MOD --> INC
    IDX --> INC
    CONF -.->|BASE_PATH para enlaces| MOD
    CONF -.->|BASE_PATH para enlaces| IDX
    INC -->|PDO| DB
    MOD --> ASSETS
    IMG --> DEMO
    IDX --> DEMO
```

## Configuración de rutas

La aplicación utiliza dos constantes definidas en `includes/config.php`:

- `APP_URL`: dirección base de la aplicación.
- `BASE_PATH`: ruta base obtenida de `APP_URL` para construir enlaces internos y redirecciones.

Esto permite instalar Galezarzal en carpetas con distintos nombres sin modificar manualmente los enlaces de cada módulo.

### Ejemplos

| Instalación | APP_URL | BASE_PATH |
|---|---|---|
| Carpeta original | `http://localhost/galezarzal` | `/galezarzal` |
| Otra carpeta | `http://localhost/mitienda` | `/mitienda` |
| Dominio propio | `https://ejemplo.com` | Cadena vacía |

## Errores y registros

Cuando una página falla, `includes/errores.php` esconde el detalle técnico: la persona ve un mensaje genérico con código 500 y el detalle queda en el registro, que se guarda fuera de la carpeta pública. Más en `docs/registros-y-errores.md`.

```mermaid
flowchart LR
    PET["Petición"] --> PAG["Página PHP"]
    PAG -->|"error o excepción sin atrapar"| MAN["includes/errores.php"]
    MAN -->|"detalle técnico"| LOG[("Registro de errores<br/>fuera de la carpeta pública")]
    MAN -->|"500 y mensaje genérico"| USU["Persona usuaria"]
```

## Requerimientos relacionados

- **RNF-02 — Disponibilidad:** la configuración facilita cambiar la ubicación de despliegue, pero no garantiza el 95 % de disponibilidad.
- **RNF-05 — Escalabilidad:** la centralización de rutas permite trasladar la aplicación sin modificar los enlaces de cada módulo.

## Arquitectura del entorno Docker

El entorno de desarrollo utiliza Docker Compose para gestionar dos servicios independientes: `web` y `db`. Esto permite tener un entorno de ejecución uniforme sin reemplazar la instalación tradicional con XAMPP.

```mermaid
flowchart TB
    B[Navegador]
    ENV["Archivo .env"]
    SQL["Scripts SQL 01, 02 y 03"]

    subgraph DOCKER[Docker Compose]
        subgraph WEB[Servicio web]
            PHP[PHP 8.3 + Apache]
            APP[Galezarzal]
            PDO[Extensión pdo_mysql]

            PHP --> APP
            APP --> PDO
        end

        subgraph DB[Servicio db]
            MYSQL[(MySQL 8.4<br/>17 tablas)]
        end

        VOL[(Volumen mysql_data)]

        PDO -->|Conexión interna: 3306| MYSQL
        MYSQL -->|Almacenamiento persistente| VOL
    end

    B -->|HTTP: 8080| PHP
    ENV -->|Variables de entorno| PHP
    ENV -->|Credenciales| MYSQL
    SQL -->|Inicialización automática| MYSQL
```

### Componentes del entorno Docker

- `Dockerfile`: define la imagen de PHP 8.3 con Apache y la extensión `pdo_mysql`.
- `docker-compose.yml`: configura los servicios web y db, la red interna y el volumen de almacenamiento.
- `.env.example`: contiene un ejemplo de las variables de entorno necesarias.
- `.env`: contiene las credenciales locales y está excluido del repositorio mediante `.gitignore`.
- `.dockerignore`: evita copiar archivos innecesarios y configuraciones locales a la imagen Docker.
- Los scripts `01_esquema.sql`, `02_datos_referencia.sql` y `03_datos_demo.sql` inicializan automáticamente la base de datos cuando se crea el volumen por primera vez.
- `mysql_data`: volumen que permite conservar la información al detener o recrear los contenedores.

### Comunicación entre servicios

El navegador accede a la aplicación mediante el puerto 8080 del equipo anfitrión. El servicio web se comunica con MySQL utilizando el nombre del servicio `db` y el puerto interno 3306.

El puerto de MySQL no se publica en el equipo anfitrión, evitando conflictos con la instalación local de XAMPP.

### Estado de integración

Durante el desarrollo del Issue #43 se realizaron las siguientes pruebas:

- Construcción de la imagen PHP 8.3 con Apache.
- Inicio de los servicios web y db.
- Importación automática de las 17 tablas.
- Verificación de los datos de ejemplo.
- Conexión directa entre PHP y MySQL mediante PDO.
- Conservación de los datos existentes al eliminar y recrear los contenedores.
- Carga de la página principal desde XAMPP.

La configuración de credenciales del Issue #18 ya está integrada. Las siguientes pruebas se realizaron antes de integrar los Issues #17, #18 y #19 y deben verificarse nuevamente. Se verificaron el catálogo, el buscador, las rutas configurables, el inicio de sesión y la persistencia de cuentas nuevas después de recrear los contenedores. También se comprobó la compatibilidad con XAMPP.

## Cosas que tener en cuenta

- Las rutas internas utilizan `BASE_PATH`, por lo que la carpeta en Apache no tiene que llamarse obligatoriamente `galezarzal`.
- Los roles son comprador, vendedor y administrador (tabla `rol`). El visitante es simplemente alguien sin sesión.
- La base se instala con los scripts de `database/` (esquema, datos de referencia, demo opcional y usuario de MySQL con permisos mínimos). La aplicación solo necesita SELECT, INSERT, UPDATE y DELETE sobre la base `galezarzal`; el primer administrador se crea con `scripts/crear-admin.php`.
- No hay pasarela de pago: la compra se acuerda entre comprador y vendedor por WhatsApp o en persona.
- La compatibilidad completa con servidores Linux y Windows se trabaja por separado en RNF-11.
- En Docker, el proyecto se encuentra en `/var/www/html/galezarzal`.
- Docker y XAMPP utilizan bases de datos independientes.
- No se debe subir el archivo `.env` al repositorio.
- No se debe ejecutar `docker compose down -v` si se desea conservar la información de la base de datos.

## Fotografías y datos de demostración (Issue #67)

- El script 03_datos_demo.sql contiene 7 locales (uno en revisión) y 23 productos ficticios, además de un comprador con favoritos, notificaciones y mensajes de contacto.
- includes/imagenes.php resuelve las fotografías locales y externas.
- assets/img/demo/ almacena las fotografías de demostración.
- Las rutas locales utilizan BASE_PATH.
- Los estados vacíos incluyen iconos, mensajes y acciones.
- Los locales sin número no muestran enlaces inválidos de WhatsApp.

No se modificó el esquema de la base de datos.

## Arquitectura de pruebas e integración continua — Issues #28 y #30

```mermaid
flowchart TB
    F[Escenarios Gherkin en features/]
    G[Guía de pruebas]
    M[Matriz de trazabilidad]
    D[Entorno Docker Compose]

    F --> G
    F --> M
    G --> PM[Pruebas manuales]
    M --> PA[Pruebas automáticas]

    PM --> NAV[Navegadores y dispositivos]
    NAV --> D

    PA --> CI[GitHub Actions]
    CI --> D
    CI --> PHP[Verificación de sintaxis PHP]
    CI --> UNIT[PHPUnit]
    CI --> HUMO[Pruebas de humo]

    PM --> PR[Evidencias en Pull Request]
    PHP --> PR
    UNIT --> PR
    HUMO --> PR

    PR --> REV[Revisión del Code Owner]
    REV --> MAIN[Integración en main]
```

Las pruebas manuales se realizan siguiendo la
[guía de pruebas](../pruebas.md).

La [matriz de trazabilidad](../matriz-pruebas.md)
identifica los escenarios y su cobertura automática.

La integración continua corresponde al Issue #28
(PR #91), integrado en main.

La CI complementa las pruebas manuales y no
reemplaza los criterios de aceptación del DoD.

## Despliegue continuo (Issue #29)

Diseño del flujo de despliegue automático relacionado
con RNF-02 y RNF-07.

```mermaid
flowchart TD
    PR["Pull Request revisado"] --> MAIN["Merge en main"]
    MAIN --> CI["ci.yml: linter y pruebas"]
    CI --> OK{"CI exitosa"}
    OK -->|No| BLOQUEO["No publicar"]
    OK -->|Si| CD["despliegue.yml"]
    CD --> BUILD["Construir imagen"]
    BUILD --> GHCR["Publicar en GHCR"]
    GHCR --> HOOK["Deploy Hook de Render"]
    HOOK --> RENDER["Render descarga la imagen"]
    SEC["GitHub Actions Secrets"] -.-> HOOK
```

El Issue #28 ya está integrado en main.
La imagen se publica en GHCR y Render la despliega con un Deploy Hook (Issue #24).
El despliegue no debe eliminar los datos existentes.

El diagrama representa el diseño previsto, no un
despliegue de producción ya realizado.

## Mantenimiento automático y versiones

Diseño del mantenimiento automático correspondiente al
Issue #73, relacionado con RNF-03 y RNF-07.

```mermaid
flowchart TD
    DEP["Dependencias del proyecto"]
    BOT["Dependabot: revisión semanal"]
    PR["Pull Request de actualización"]
    CI["GitHub Actions: pruebas"]
    OK{"Pruebas exitosas"}
    REV["Revisión de Code Owner"]
    MAIN["Rama main"]
    BADGE["Insignias del README"]
    REL["Release v2.0"]
    NOTAS["Notas automáticas de release"]
    FIX["Corregir o revisar actualización"]

    DEP --> BOT
    BOT --> PR
    PR --> CI
    CI --> OK
    OK -->|No| FIX
    FIX --> PR
    OK -->|Sí| REV
    REV -->|Aprobado| MAIN
    CI --> BADGE
    MAIN -->|Cierre del Sprint 3| REL
    REL --> NOTAS
    REL --> BADGE
```

Dependabot revisa las imágenes Docker, Docker Compose,
las acciones de GitHub y las dependencias de Composer.

Las actualizaciones siguen el mismo proceso de pruebas
y revisión que los demás Pull Requests.

La publicación de la release es manual al cierre del sprint,
con notas generadas automáticamente por GitHub.

El Issue #28 ya está integrado en main. La integración
del despliegue depende del Issue #29. Este diseño no constituye evidencia
de que los servicios ya estén funcionando.

## Arquitectura de la demostración publicada — Issue #24

La demostración corre en Render con la misma imagen de Docker que publica el despliegue automático (#29) en GHCR, y un MySQL como servicio privado con disco. `docker-compose.yml` sigue siendo solo para desarrollo y CI. La guía está en `docs/demostracion.md`.

```mermaid
flowchart TB
    B[Navegador: móvil o escritorio]
    MON[Monitor gratuito<br/>cada 5 minutos]
    MAIL[Correo del equipo]
    GHCR[GHCR<br/>galezarzal-marketplace]

    subgraph RENDER[Render]
        EDGE[HTTPS de Render<br/>certificado y redirección<br/>http a https]
        WEB[Web Service<br/>PHP 8.3 + Apache<br/>/galezarzal/]
        DB[(Private Service<br/>MySQL 8<br/>datos de demostración)]
        DISK[(Disco<br/>/var/lib/mysql)]
    end

    B -->|HTTPS 443| EDGE
    B -.->|http 80 · redirige| EDGE
    EDGE -->|HTTP interno · X-Forwarded-Proto| WEB
    WEB -->|PDO: 3306 red privada| DB
    DB --> DISK
    GHCR -->|Deploy Hook: imagen nueva| WEB
    MON -->|GET /galezarzal/salud.php| EDGE
    MON -->|aviso si falla| MAIL
```

### Qué cambia respecto al desarrollo

- Solo el Web Service tiene dirección pública. El MySQL es un servicio privado: lo ve la web por la red privada de Render y nadie más.
- La aplicación se sirve en `/galezarzal/`, como en desarrollo: `APP_URL=https://NOMBRE.onrender.com/galezarzal`.
- Los datos viven en el disco del MySQL: publicar una imagen nueva cambia el Web Service y no toca el disco.
- Las credenciales van en las variables de entorno de Render. `MOSTRAR_ENLACE_RECUPERACION` queda en `false` y solo se cargan datos de demostración.

### Chequeo de salud

`salud.php` hace `SELECT 1` y responde JSON: `{"app":"ok","db":"ok"}` con 200, o 503 si la base no contesta, sin versiones, rutas ni errores (el detalle va al registro del servidor). No carga `includes/config.php` a propósito: con la base caída, `getDB()` corta con un 500 genérico y el modo mantenimiento consulta la base antes de que la página corra. Lo usan el monitor externo, el Health Check de Render y, si se quiere, las pruebas de humo de la CI.
