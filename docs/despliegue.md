# Guía de despliegue

Paso a paso para **publicar, actualizar y volver atrás** la demostración de Galezarzal, pensado para alguien del equipo que nunca lo ha hecho (#25, RNF-02 y RNF-07).

La configuración del servicio la explican otros documentos:
- [`demostracion.md`](demostracion.md): cómo se creó el servicio en Render, el chequeo de salud y el monitor (#24).
- [`despliegue-automatico.md`](despliegue-automatico.md): el flujo de GitHub Actions que publica la imagen (#29).
- [`copias-de-seguridad.md`](copias-de-seguridad.md): copias y restauración de la base (#27).

## Antes de empezar

| Qué | Dónde |
|---|---|
| Sitio publicado | `https://galezarzal.onrender.com/galezarzal/` |
| Chequeo de salud | `https://galezarzal.onrender.com/galezarzal/salud.php` → `{"app":"ok","db":"ok"}` con código 200 |
| Panel de Render | Servicio **galezarzal** (Web Service, plan Free, imagen `ghcr.io/mihzuk/galezarzal-marketplace:render`) |
| Imágenes publicadas | Paquete `galezarzal-marketplace` en GitHub (GHCR), con una etiqueta `render-<sha>` por cada versión de `main` |

Necesitas acceso al panel de Render (invitación al espacio de trabajo) y permiso para fusionar en `main` en GitHub.

> **Qué pasa con los datos.** En el plan gratis la base vive **dentro del contenedor** (`Dockerfile.render`): cada vez que se publica una versión, se hace una reversa o el servicio se duerme, la base vuelve a los **datos de demostración**. Publicar o volver atrás nunca borra datos reales, porque la demo no los tiene. Si algún día se pasa a una base con disco, antes de cada despliegue hay que sacar una copia (sección 5).

## 1. Publicar una versión nueva

### Camino normal: automático

1. Abre el PR, espera la CI en verde y la revisión, y fusiónalo en `main`.
2. GitHub Actions corre **Integración continua** sobre `main` y, si pasa, **Despliegue automático** (`despliegue.yml`): construye la imagen, la publica en GHCR con las etiquetas `render-<sha>` y `render`, y avisa a Render con el *Deploy Hook*.
3. Unos 2 a 3 minutos después del merge, Render muestra un despliegue nuevo con disparador **Deploy Hook**.
4. Haz la verificación de la sección 3.

> **Si Render no muestra el despliegue nuevo**, abre el último «Despliegue automático» en GitHub (pestaña **Actions**). Si tiene la advertencia «Falta el secreto RENDER_DEPLOY_HOOK», el flujo publicó la imagen pero no avisó a Render: sigue el camino manual. Para arreglarlo, un administrador del repositorio copia la URL de **Render → Settings → Deploy Hook** y la guarda en **GitHub → Settings → Secrets and variables → Actions** con el nombre `RENDER_DEPLOY_HOOK`. Esa URL funciona como una contraseña: nunca la pegues en un issue, un PR ni un chat.

### Camino manual

Úsalo si el aviso automático falló o si quieres forzar una publicación.

1. Comprueba en GitHub (**Actions → Despliegue automático**) que la ejecución del último merge terminó en verde: así la imagen ya está publicada.
2. En Render, abre el servicio **galezarzal** y toca **Manual Deploy → Deploy latest reference**. Render descarga la imagen `render` más reciente.
3. Espera a que el despliegue diga **Deploy succeeded · Live** (unos 20 a 60 segundos más el chequeo de salud).
4. Haz la verificación de la sección 3.

## 2. Volver a la versión anterior (reversa)

Hazla cuando una versión nueva falla: `salud.php` no da 200, el inicio no carga o algo importante dejó de funcionar.

1. En Render, abre el servicio **galezarzal**. En la lista de **Deploys**, el de arriba es el que está en vivo.
2. Busca el último despliegue que funcionaba bien (normalmente el segundo de la lista) y toca **Rollback** en su fila.
3. Render muestra «Confirm Rollback» y avisa que **desactivará el Auto-Deploy**. Toca **Rollback to this deploy**.
4. Espera a que diga **Deploy succeeded · Live**. Render no deja la versión en vivo hasta que `salud.php` responde bien.
5. Haz la verificación de la sección 3.
6. **Arregla el fallo con un PR nuevo.** Lo más rápido es revertir el PR que falló: en GitHub, abre el PR fusionado y toca **Revert**. Eso crea un PR que deshace el cambio; fusiónalo con la CI en verde. Desde una terminal también sirve `git revert -m 1 <sha del merge>` en una rama nueva.
7. **Vuelve a publicar `main`** cuando ya esté bien: **Manual Deploy → Deploy latest reference** (sección 1). El aviso naranja de Auto-Deploy puede seguir apareciendo: este servicio se publica desde una imagen y en **Settings** no hay un interruptor de Auto-Deploy. En el ensayo, **Manual Deploy** y el despliegue automático (Deploy Hook) siguieron funcionando con el aviso visible.

> **Plan B sin Render (hosting sin Docker, #24).** No hay imágenes a las que volver: la reversa es el **Revert** del paso 6, que pasa por la CI y se vuelve a subir.
>
> **Si la base tuviera disco** y la versión nueva cambió el esquema, la versión anterior podría no entender la base. En ese caso restaura la copia sacada antes del despliegue con `scripts/restaurar.sh` ([`copias-de-seguridad.md`](copias-de-seguridad.md)).

## 3. Verificar después de publicar o volver atrás

1. Abre `https://galezarzal.onrender.com/galezarzal/salud.php`. Debe responder `{"app":"ok","db":"ok"}`. Desde una terminal:

   ```bash
   curl -s -o /dev/null -w "%{http_code}\n" https://galezarzal.onrender.com/galezarzal/salud.php
   ```

   Debe dar `200`. Si da `503`, la base no arrancó: revisa **Logs** en Render.
2. Abre el inicio **en el celular** (o con la vista de celular del navegador, 390 px): debe cargar con los locales y productos de demostración.
3. Si la página se ve con estilos viejos, recarga con **Ctrl + F5** (en el celular, borra la caché del navegador): la hoja de estilos pudo quedar guardada en el navegador.
4. La primera visita después de un rato sin uso puede tardar cerca de un minuto: es el plan gratis despertando el servicio, no una falla.

## 4. Si algo falla durante el despliegue

| Lo que ves | Qué hacer |
|---|---|
| El despliegue queda en **Failed** | Render deja en vivo la versión anterior. Revisa **Logs** del despliegue y arregla con un PR. |
| `salud.php` da 503 | La base no arrancó. Mira **Logs**: debe aparecer «Base creada con los datos de demostración». Si no, haz la reversa (sección 2). |
| La CI de `main` está en rojo | No se publica nada (escenario de #29). Arregla la CI con un PR antes de seguir. |
| «Falta el secreto RENDER_DEPLOY_HOOK» en Actions | Publica con el camino manual (sección 1) y pide a un administrador que guarde el secreto. |

## 5. Copias de seguridad

Con la base dentro del contenedor no hay nada que copiar: se recrea con los datos de demostración en cada arranque. Si la demo pasa a una base con disco o a un servidor con datos reales, **antes de cada despliegue** saca una copia con `scripts/respaldo.sh` y guárdala fuera del repositorio ([`copias-de-seguridad.md`](copias-de-seguridad.md)).

## 6. Registro de ensayos de la reversa

El ensayo se hace al menos una vez antes de la presentación final. Se mide desde que se toca **Rollback** hasta comprobar `salud.php` con 200 en la versión anterior.

| Fecha | Quién | De → a (despliegue de Render) | Minutos | Resultado |
|---|---|---|---|---|
| 2026-12-11 | Cristian Felipe Arango Gómez | 6206e0c → 9e99762 | 2 (1 min 30 s; el despliegue tardó 35 s) | Exitosa: `salud.php` respondió `{"app":"ok","db":"ok"}` y el sitio mostró la versión anterior. La vuelta a 6206e0c tardó 5 min 21 s (instancia gratuita) y quedó sana; después **Deploy latest reference** publicó c3159fa en 15,6 s. |
