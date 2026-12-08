# Estrategia de pruebas de Galezarzal

## 1. Objetivo

Esta guía establece cómo comprobar los escenarios Gherkin
de las historias de usuario y registrar sus resultados
en los Pull Requests.

Referencias:

- Issue #30: estrategia de pruebas.
- Issue #28: pruebas automatizadas e integración continua.
- Issue #43: entorno de desarrollo con Docker.
- Épica #37: calidad y criterios de aceptación.
- RNF-06: compatibilidad.
- RNF-07: mantenibilidad.

## 2. Preparación del entorno

Requisitos:

- Git.
- Docker y Docker Compose.
- Navegadores correspondientes a la prueba.
- Cuentas y datos de prueba según el escenario.

Si no existe el archivo .env, ejecutar:

```bash
cp -n .env.example .env
```

Configurar las variables necesarias y levantar el entorno:

```bash
docker compose up -d --build --wait
docker compose ps
```

Acceder a:

http://localhost:8080/galezarzal

La base de datos se inicializa con los scripts de database/
cuando se crea el volumen por primera vez.

No ejecutar docker compose down -v sobre una base
que contenga información que se desee conservar.

## 3. Cuentas y roles de prueba

| Rol | Uso |
|---|---|
| Visitante | Navegación pública, registro y acceso sin sesión |
| Comprador | Favoritos, búsquedas, preferencias y notificaciones |
| Vendedor | Creación de locales, productos y precios |
| Administrador | Configuración, moderación y mantenimiento |

Utilizar cuentas de prueba, no cuentas personales.
Registrar el identificador o alias utilizado en el PR,
sin publicar contraseñas, tokens ni credenciales.

Para escenarios que requieren datos específicos,
preparar los registros indicados en el apartado Dado.

## 4. Cómo probar un escenario Gherkin

1. Identificar la historia y el archivo de features/.
2. Leer el escenario completo y sus antecedentes.
3. Preparar las condiciones indicadas en Dado.
4. Ejecutar las acciones indicadas en Cuando.
5. Verificar todos los resultados indicados en Entonces y Y.
6. Comparar el resultado obtenido con el esperado.
7. Registrar la evidencia en el Pull Request.
8. Restaurar los datos de prueba si fueron modificados.

Estados posibles:

- Aprobado: cumple todos los resultados esperados.
- Fallido: uno o más resultados no se cumplen.
- Bloqueado: falta una cuenta, dato, configuración o entorno.
- No ejecutado: la comprobación todavía no se realizó.

Un escenario bloqueado o no ejecutado no se considera aprobado.

## 5. Ejemplo de prueba manual

Archivo: features/preferencias-usuario.feature

Escenario: Conservar preferencias después de cerrar sesión.

Dado:

- Existe una cuenta de comprador.
- El comprador ha guardado sus preferencias.

Cuando:

1. Iniciar sesión con la cuenta de prueba.
2. Modificar y guardar las preferencias.
3. Cerrar sesión.
4. Iniciar sesión nuevamente.
5. Abrir la configuración de preferencias.

Entonces:

- Las preferencias conservan los valores guardados.

Registrar la cuenta, navegador, tamaño de pantalla,
resultado obtenido y evidencia.

Este ejemplo explica el procedimiento; no constituye
una evidencia de ejecución real.

## 6. Clasificación de las pruebas

### Automatizables

Son escenarios con resultados objetivos que pueden
comprobarse mediante código:

- Validación de formularios.
- Respuestas HTTP.
- Persistencia de datos.
- Permisos y roles.
- Búsqueda de productos.
- Autenticación y sesiones.
- Configuración de la plataforma.

### Solo manuales

Son comprobaciones que requieren evaluación humana:

- Comprensión de los textos y mensajes.
- Presentación visual de la interfaz.
- Facilidad de navegación.
- Apariencia en diferentes dispositivos.
- Experiencia de uso de formularios.

Un escenario automatizable puede requerir pruebas manuales
mientras no exista una prueba automática que lo cubra.

Las pruebas automáticas parciales no sustituyen la
comprobación completa de los criterios Gherkin.

## 7. Navegadores y dispositivos

| Navegador | Dispositivo | Cuándo |
|---|---|---|
| Chrome | Escritorio | Todo PR que cambie la interfaz |
| Chrome | Android real o vista móvil de 390 px | Todo PR que cambie la interfaz |
| Firefox | Escritorio | Todo PR que cambie la interfaz |
| Edge | Escritorio | Todo PR que cambie la interfaz |
| Safari | iPhone real o herramientas de desarrollo | Sprint Review y PR de formularios |
| Opera | Escritorio y móvil | Comprobación complementaria del RNF-06 |

La línea base del RNF-06 exige compatibilidad móvil y
de escritorio en los cinco navegadores.

La matriz anterior establece el mínimo indicado en
la historia #30. Las demás combinaciones se deben
planificar y registrar para verificar el RNF-06 completo.

La emulación de un iPhone en Chrome no ejecuta Safari.
Registrar la diferencia entre dispositivo real,
navegador real y emulación de tamaño de pantalla.

En cada prueba de interfaz comprobar:

- Distribución de los elementos.
- Navegación y enlaces.
- Funcionamiento de botones y formularios.
- Legibilidad de textos.
- Ausencia de desbordamiento horizontal.
- Mensajes de confirmación y error.

Registrar navegador, versión, sistema operativo,
dispositivo, dimensiones y resultado.

## 8. Escenarios que no se pueden comprobar

Cuando un escenario sea ambiguo o falten datos:

1. Registrar el escenario como bloqueado.
2. Identificar el archivo y criterio afectado.
3. Describir el dato o condición que falta.
4. Llevar el caso al refinamiento.
5. Acordar con el equipo la corrección.
6. Actualizar la historia y el archivo Gherkin.
7. Ejecutar nuevamente la prueba.

No modificar unilateralmente los criterios de aceptación
para hacer que una prueba fallida aparezca como aprobada.

## 9. Pruebas automáticas e integración continua

La historia #28 incorpora PHPUnit, pruebas de humo
y GitHub Actions mediante el PR #91.

Los siguientes comandos estarán disponibles en main
cuando dicha implementación sea integrada.

### Verificar sintaxis PHP

```bash
docker compose exec -T web sh -c 'find . -path ./vendor -prune -o -name "*.php" -type f -print0 | xargs -0 -r -n1 php -l'
```

### Pruebas unitarias

```bash
docker compose exec -T web php vendor/bin/phpunit --display-all-issues --fail-on-warning --fail-on-deprecation
```

### Pruebas de humo

```bash
bash scripts/pruebas-humo.sh
```

Estas verificaciones corresponden al workflow de
.github/workflows/ci.yml.

La CI no sustituye las pruebas manuales ni demuestra
por sí sola el cumplimiento completo del RNF-06.

## 10. Registro de evidencias en el Pull Request

Completar una fila por escenario y por entorno relevante.

| Archivo y escenario | Cuenta o rol | Navegador y tamaño | Resultado esperado | Resultado obtenido | Estado | Evidencia |
|---|---|---|---|---|---|---|
| Pendiente | Pendiente | Pendiente | Pendiente | Pendiente | No ejecutado | Pendiente |

Para pruebas técnicas sin navegador, registrar el
entorno y utilizar No aplica en el campo del navegador.

Las evidencias pueden ser capturas, resultados de
terminal, enlaces a GitHub Actions o videos breves.

No adjuntar credenciales ni información sensible.

## 11. Definition of Done

Antes de solicitar la integración de una historia:

- Comprobar cada escenario Gherkin afectado.
- Registrar los resultados en el Pull Request.
- Ejecutar las pruebas automáticas disponibles.
- Realizar las pruebas de navegadores correspondientes.
- Resolver los fallos y bloqueos.
- Solicitar la revisión del equipo.

La aprobación de la CI no reemplaza la revisión
de los escenarios manuales.

## 12. Trazabilidad

La matriz de escenarios y cobertura automática se
documentará en docs/matriz-pruebas.md.

Cada prueba automática debe identificar el escenario
Gherkin relacionado y el alcance real de su cobertura.

La estrategia deberá actualizarse cuando se agreguen
nuevas historias, escenarios o pruebas.
