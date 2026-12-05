# Pruebas automatizadas e integracion continua

## Issue #28

Se implementaron pruebas automatizadas para verificar el
funcionamiento de Galezarzal antes de integrar cambios a main.

## Herramientas utilizadas

- Docker y Docker Compose.
- PHP 8.3.
- MySQL 8.4.
- Composer.
- PHPUnit 12.
- GitHub Actions.

## Preparar el entorno

Desde la raiz del proyecto, si no existe el archivo .env:

```bash
cp -n .env.example .env
```

Configurar las variables de entorno correspondientes y ejecutar:

```bash
docker compose up -d --build --wait
```

## Verificar sintaxis PHP

```bash
docker compose exec -T web sh -c 'find . -path ./vendor -prune -o -name "*.php" -type f -print0 | xargs -0 -r -n1 php -l'
```

## Pruebas unitarias

Las pruebas se encuentran en tests/ValidacionesTest.php
y verifican las funciones compartidas de includes/validaciones.php.

Se comprueban las validaciones de textos, nombres, usuarios,
correos, celulares, contrasenas, precios, fotografias,
categorias, horarios y formularios.

Para ejecutarlas:

```bash
docker compose exec -T web php vendor/bin/phpunit --display-all-issues --fail-on-warning --fail-on-deprecation
```

Resultado de la validacion local:

- 21 pruebas correctas.
- 77 aserciones.
- Sin advertencias ni deprecaciones.

## Pruebas de humo

El archivo scripts/pruebas-humo.sh comprueba las siguientes paginas:

- Inicio.
- Buscar local.
- Ver local.
- Catalogo.
- Inicio de sesion.

Para ejecutarlas:

```bash
bash scripts/pruebas-humo.sh
```

Las cinco paginas respondieron con codigo HTTP 200
y no presentaron los errores PHP buscados por el script.

## Integracion continua

El workflow .github/workflows/ci.yml se ejecuta automaticamente
cuando se crea o actualiza un pull request hacia main,
o cuando se realizan cambios en dicha rama.

El proceso realiza las siguientes verificaciones:

1. Descarga el repositorio.
2. Prepara las variables de entorno.
3. Construye e inicia los contenedores.
4. Verifica la sintaxis PHP.
5. Ejecuta PHPUnit.
6. Ejecuta las pruebas de humo.
7. Muestra los registros si ocurre un error.
8. Limpia el entorno temporal de CI.

El job pruebas debe configurarse como verificacion obligatoria
en la proteccion de main para impedir la integracion de cambios
cuando las pruebas fallen.

## Correcciones realizadas

Durante las pruebas se detectaron cuatro advertencias en
includes/validaciones.php relacionadas con la interpolacion
de variables en los mensajes de validacion.

Se corrigieron utilizando la sintaxis {$campo}, compatible
con PHP 8.3.

## Seguridad

Los archivos .env, las dependencias vendor y la cache de PHPUnit
no deben subirse al repositorio.

Se restringio el acceso HTTP a los directorios tests y vendor
y a los archivos de configuracion de Composer y PHPUnit.

No utilizar docker compose down -v en el entorno local
si se desea conservar la informacion de la base de datos.

## Estado

La validacion local fue satisfactoria.
La ejecucion remota de GitHub Actions y la configuracion de
la verificacion obligatoria de main quedan pendientes de comprobar.
