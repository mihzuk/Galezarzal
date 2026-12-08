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

Si se selecciona un servidor Docker:

1. Construir la imagen del commit validado.
2. Publicarla en un registro de contenedores.
3. Actualizar el servicio web del servidor.
4. Conservar la base de datos y los volumenes existentes.
5. Verificar el sitio mediante HTTPS y su version publicada.

Si se selecciona hosting compartido, se implementara
la transferencia segura de los archivos necesarios.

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

- Issue #24: seleccion y configuracion del hosting.
- Issue #28: integracion continua.
- Issue #43: entorno Docker.

## Estado actual

El workflow se encuentra en preparacion.
La publicacion real esta bloqueada hasta confirmar
el hosting y configurar las credenciales necesarias.

No fusionar este borrador hasta completar la integracion.

## Control de concurrencia y versiones

- Los despliegues se ejecutan uno a la vez.
- Las ejecuciones en curso no se cancelan.
- Se consulta el SHA vigente de main mediante la API de GitHub.
- Las versiones antiguas se omiten.
- Antes de publicar se debera comprobar nuevamente el SHA.
- Los respaldos quedan excluidos del contexto de Docker.

La CI del Issue #28 ya se encuentra integrada en main.
La publicacion real sigue pendiente del hosting del Issue #24.
