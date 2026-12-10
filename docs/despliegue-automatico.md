# Despliegue automatico de Galezarzal

Issue #29 - RNF-02 y RNF-07.

## Objetivo

Publicar automaticamente la version validada de main
cuando las pruebas de integracion continua finalicen
correctamente.

## Funcionamiento

El workflow despliegue.yml escucha la finalizacion
del workflow Integracion continua mediante workflow_run.

El despliegue requiere:

- Resultado exitoso de la CI.
- Evento push.
- Rama main.
- Repositorio de origen igual al repositorio actual.

Se utiliza el SHA exacto del commit que supero las pruebas.
No se modifica el nombre del job pruebas de ci.yml.

## Publicacion

1. Construir la imagen del commit validado (linux/amd64).
2. Publicarla en GitHub Container Registry (GHCR) como
   `ghcr.io/mihzuk/galezarzal-marketplace:<sha>` y `:latest`.
3. Llamar al Deploy Hook del servicio de Render con la imagen
   del commit (`imgURL`). Render descarga la imagen desde GHCR.

### Configuracion unica en Render

1. New > Web Service > Deploy an existing image from a registry.
2. Imagen: `ghcr.io/mihzuk/galezarzal-marketplace:latest`
   (hacer el paquete publico en GitHub, o dar credenciales a Render).
3. Variables de entorno: DB_HOST, DB_NAME, DB_USER, DB_PASS,
   APP_URL y las de correo si se usan. `MOSTRAR_ENLACE_RECUPERACION=false`.
4. Settings > Deploy Hook: copiar la URL.
5. En GitHub: Settings > Secrets and variables > Actions >
   `RENDER_DEPLOY_HOOK` con esa URL.

La base de datos MySQL no la ofrece Render de forma gestionada:
va como servicio privado de Docker con disco, o en un MySQL externo.

## Seguridad

- Guardar las credenciales en GitHub Actions Secrets.
- Utilizar permisos minimos.
- No publicar archivos .env ni respaldos.
- No desplegar desde Pull Requests.
- No publicar cuando la CI falle.
- Evitar despliegues simultaneos y versiones antiguas.

## Verificacion

| Escenario | Resultado esperado | Estado |
|---|---|---|
| CI exitosa en main | Publicar el commit validado | Pendiente |
| CI fallida | No publicar | Pendiente |
| CI de un Pull Request | No publicar | Pendiente |
| HTTPS | Sitio accesible y version correcta | Pendiente |

## Dependencias

- Issue #24: configuracion del servicio en Render.
- Issue #28: integracion continua.
- Issue #43: entorno Docker.

## Estado actual

El workflow publica en GHCR y avisa a Render. Si falta el
secreto `RENDER_DEPLOY_HOOK`, solo publica en GHCR y deja una advertencia.

## Control de concurrencia y versiones

- Los despliegues se ejecutan uno a la vez.
- Las ejecuciones en curso no se cancelan.
- Se consulta el SHA vigente de main mediante la API de GitHub.
- Las versiones antiguas se omiten.
- Antes de solicitar el despliegue en Render se comprueba nuevamente el SHA.
- Los respaldos quedan excluidos del contexto de Docker.

La CI del Issue #28 ya se encuentra integrada en main.
