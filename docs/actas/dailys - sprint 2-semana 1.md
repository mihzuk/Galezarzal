# Acta de Daily, Sprint 2 (Semana 1)

| | |
|---|---|
| Ceremonia | Daily (acta semanal, una fila por día) |
| Fecha y hora | Semana del 2026-11-18 al 2026-11-26, todos los días de trabajo a las 9:15 p. m. (15 minutos) |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Sprint Goal | Dejar el marketplace listo para publicarse: que los locales se puedan moderar y aprobar, que los productos se creen con precios normales en COP, que las notificaciones se generen, que la configuración de la plataforma se aplique y que los mensajes de contacto lleguen por correo. |
| Asistentes | Cristian Felipe Arango Gómez, Divis Smith Ramírez y Juan Manuel Cardona Patiño |
| Ausentes y motivo | Divis Smith Ramírez el 2026-11-22 (viaje familiar); Juan Manuel Cardona Patiño el 2026-11-22 (trabajo) |

## Temas que vimos

| Día | Asistentes | Qué hizo cada uno | Qué sigue | Impedimentos |
|---|---|---|---|---|
| Mié 2026-11-18 | No hubo Daily | Motivo: día de cierre del Sprint 1. El #8 se cerró a la medianoche y el equipo dedicó la tarde a la retrospectiva y a preparar el backlog del Sprint 2 (se crearon los issues #41 y #43) | Planeación del Sprint 2 el 2026-11-19 | Ninguno |
| Jue 2026-11-19 | No hubo Daily | Motivo: reunión de planeación del Sprint 2 con el equipo. Se redactaron las actas del Sprint 2 y esa noche se fusionó el PR #44 | La primera Daily del Sprint 2 es el 2026-11-20 | Ninguno |
| Vie 2026-11-20 | Todos | Cristian: tomó #41, creó la rama y listó dónde aparece el nombre del sitio. Juan Manuel: tomó #9 y definió cómo funcionan la búsqueda y el ocultar agotados. Divis: analizó #31, #32 y #33; reprodujo #32 y #33, el #31 todavía no | Cristian empieza el modo mantenimiento; Juan Manuel empieza a implementar #9; Divis sigue probando #31 | Ninguno |
| Sáb 2026-11-21 | Todos | Cristian: creó `includes/mantenimiento.php` y dejó que `Local/crearLocal.php` guarde el local como activo o pendiente. Juan Manuel: empezó #9, la búsqueda ya filtra y falta ocultar agotados. Divis: encontró dónde se rechazan los precios cerrados en #32 y anotó los eventos que deben notificar en #33 | Cristian aplica el nombre del sitio; Juan Manuel termina #9 y abre el PR; Divis sigue con #32 y #33 | Ninguno |
| Dom 2026-11-22 | Cristian (ausentes: Divis por viaje familiar y Juan Manuel por trabajo) | Cristian: terminó #41, probó a mano los 5 escenarios en XAMPP y abrió el PR #45 de Galezarzal | Juan Manuel revisa el PR #45; Divis comprueba si el arreglo de `moderarLocales.php` cubre #31 | Posible solape entre #31 y #41 en `admin/moderarLocales.php` |
| Lun 2026-11-23 | Todos | Divis: revisó los issues, creó la rama y analiza #32. Juan Manuel: #9 aceptado, #10 en revisión, empezó #43. Cristian: #41 cerrado, revisó y aceptó 3 PR de Ágora, trabaja #16 y espera la revisión de su PR #48 de Galezarzal | Divis abre el PR del #32 el 2026-11-24; Juan Manuel corrige el PR a más tardar el 2026-11-28; Cristian corrige el 2026-11-24 si algo está mal | Ninguno |
| Mar 2026-11-24 | Todos | Cristian: PR #48 fusionado y #16 cerrado; PR #77 fusionado y #35 cerrado; las épicas #3 y #4 se cerraron. Juan Manuel: revisó los PR #48 y #77, sigue con #10 y #43. Divis: sigue con #32 y no alcanzó a abrir el PR | Cristian empieza #11; Juan Manuel espera la revisión de #10; Divis abre el PR del #32 | Ninguno |
| Mié 2026-11-25 | Todos | Cristian: empezó #11, revisó el PR del #10 y fusionó el PR #49 de Ágora. Juan Manuel: revisó las observaciones del PR #47, actualizó su rama con `main` y encontró conflictos. Divis: hizo el plan de orden de sus issues | Cristian sigue con #11; Juan Manuel resuelve los conflictos de #10; Divis empieza por #32 | El PR #47 tiene conflictos con `main` |
| Jue 2026-11-26 | Todos | Cristian: revisó los PR #52 y #54 de Ágora y terminó la configuración del correo de #11. Divis: terminó #32 y empezó #18. Juan Manuel: aprobó los PR #53 y #54 de Ágora, resolvió los conflictos del PR #47, implementó Docker de #43 y subió el PR #79 en borrador | Cristian abre el PR de #11; Divis abre los PR de #32 y #18; Juan Manuel integra #18 y hace las pruebas funcionales de Docker | #43 depende de #18; PR #51 de Ágora con conflictos |

Si un día no hubo Daily, se deja la fila con "No hubo Daily" y el motivo.

## Detalle de la Daily del 2026-11-18

No hubo Daily. Motivo: día de cierre del Sprint 1. El issue #8 se cerró a la medianoche y el equipo dedicó la tarde a la retrospectiva y a preparar el backlog del Sprint 2, para el que se crearon los issues #41 (aplicar el modo mantenimiento, la aprobación manual y el nombre del sitio) y #43 (entorno de desarrollo con Docker).

## Detalle de la Daily del 2026-11-19

No hubo Daily. Motivo: reunión de planeación del Sprint 2 con el equipo. Se redactaron las actas del Sprint 2 y esa noche se fusionó el PR #44. La primera Daily del Sprint 2 es el 2026-11-20.

## Detalle de la Daily del 2026-11-20

Cristian Felipe Arango Gómez (#41): ayer se fusionó el PR #44 con las actas del Sprint 2. Tomó el issue #41 (aplicar en el sitio el modo mantenimiento, la aprobación manual y el nombre del sitio) y creó la rama `feature/41-aplicar-configuracion-plataforma`. Hizo la lista de los lugares donde aparece el nombre del sitio. Mañana empieza con el modo mantenimiento. No tiene bloqueos.

Juan Manuel Cardona Patiño (#9): tomó el issue #9 (buscar productos y ocultar los agotados). Leyó los escenarios y definió cómo funcionan la búsqueda y el ocultar agotados. Mañana empieza a implementarlo. Vio que #10 (rutas) y #43 (Docker) están relacionados y los deja para después. No tiene bloqueos.

Divis Smith Ramírez (#31, #32, #33): revisó los bugs #31 (moderar locales), #32 (el formulario de producto rechaza precios cerrados como 45000) y #33 (las notificaciones nunca se generan). Reprodujo el #32 y el #33. El #31 todavía no logra reproducirlo. No tiene bloqueos.

## Detalle de la Daily del 2026-11-21

Cristian Felipe Arango Gómez (#41): creó `includes/mantenimiento.php`, que muestra un aviso (503) a visitantes y usuarios que no son administradores y deja entrar a los administradores para desactivarlo. Hizo que `Local/crearLocal.php` guarde el local como `activo` o `pendiente` según la aprobación manual. Mañana aplica el nombre del sitio y actualiza el feature. No tiene bloqueos.

Juan Manuel Cardona Patiño (#9): empezó a implementar el #9. La búsqueda ya filtra y falta ocultar los productos agotados. Está probando con la base demo. Mañana termina y abre el PR. No tiene bloqueos.

Divis Smith Ramírez (#31, #32, #33): revisó el formulario de producto del #32 y encontró dónde se rechazan los precios cerrados. Del #33 anotó qué eventos deberían generar notificación. Sigue sin reproducir el #31. No tiene bloqueos.

## Detalle de la Daily del 2026-11-22

Cristian Felipe Arango Gómez (#41): terminó el issue #41 en la rama `feature/41-aplicar-configuracion-plataforma`. Aplicó el nombre del sitio en el título, el encabezado, el pie, las páginas de error y el correo de recuperación. Corrigió `admin/moderarLocales.php`, que buscaba el estado `revision` en vez de `pendiente`. Actualizó el feature, el RF-22 y el diagrama de arquitectura. Probó a mano los 5 escenarios en XAMPP. Abrió el PR #45 de Galezarzal con `Closes #41` y avisó al equipo. Queda pendiente la revisión de Juan Manuel. No tiene bloqueos.

Divis Smith Ramírez: ausente (viaje familiar).

Juan Manuel Cardona Patiño: ausente (trabajo).

## Detalle de la Daily del 2026-11-23

Divis Smith Ramírez (#32): revisó los issues, creó la rama y está analizando el #32. Lo termina y abre el PR el 2026-11-24.

Juan Manuel Cardona Patiño (#9, #10, #43): el #9 quedó aceptado y el #10 está en revisión. Empezó el #43. Si hay problemas con el PR, los corrige a más tardar el 2026-11-28.

Cristian Felipe Arango Gómez (#41, #16): el #41 quedó cerrado anoche al fusionarse el PR #45 de Galezarzal. Revisó y aceptó 3 PR de Ágora (#46 panel de administración, #47 detalle de un proyecto y #48 acceso directo a Mis reportes). Corrió las pruebas, hizo prueba manual con la base demo y pidió actualizar el conteo de pruebas del README; si entran los tres el total es 125. Trabaja el #16 (que la aplicación funcione en servidores Linux), abrió el PR #48 de Galezarzal y espera la revisión. Si algo está mal, lo corrige el 2026-11-24.

## Detalle de la Daily del 2026-11-24

Cristian Felipe Arango Gómez (#16, #35): el PR #48 de Galezarzal se fusionó de madrugada tras la revisión de Juan Manuel y el #16 quedó cerrado. Abrió el PR #77 de Galezarzal (enviar por correo al equipo los mensajes de contacto, #35), que se revisó y se fusionó esta tarde; el #35 quedó cerrado. Las épicas #3 y #4 se cerraron anoche porque sus historias están completas. Mañana empieza el #11. En Ágora sigue revisando el PR #49 y hoy llegó el #50. No tiene bloqueos.

Juan Manuel Cardona Patiño (#10, #43): revisó los PR #48 y #77 de Galezarzal. Sigue esperando la revisión de su PR del #10. Avanzó el entorno de Docker del #43. No tiene bloqueos.

Divis Smith Ramírez (#32): sigue con el #32 y no alcanzó a abrir el PR hoy, así que lo abre en los próximos días. Dejó escritos los escenarios Gherkin del #32. No tiene bloqueos.

## Detalle de la Daily del 2026-11-25

Cristian Felipe Arango Gómez (#11): empezó el #11 (configurar el correo para la recuperación de contraseña). Revisó el PR del #10 de Juan Manuel (rutas configurables) y le dejó observaciones. En Ágora revisó y fusionó esta mañana el PR #49 (buscar usuarios y cambiar su rol); el #50 sigue en revisión. No tiene bloqueos.

Juan Manuel Cardona Patiño (#10): hoy estuvo revisando los Pull Requests recientes del proyecto y las observaciones del PR #47 de Galezarzal, correspondiente al issue #10. Inició la actualización de su rama con `main` e identificó los conflictos que debe resolver. Mañana va a seguir resolviendo los conflictos, revisando las nuevas rutas y haciendo las pruebas correspondientes. Cuando termine las correcciones, va a pedir de nuevo la revisión del Pull Request. También va a estar pendiente de revisar los Pull Requests de Ágora.

Divis Smith Ramírez (#32, #18, #33, #19): va a agendar y hacer un plan para iniciar los issues en un orden que no le provoque conflictos y le permita desarrollar de manera segura y controlada. El orden que propone es #32, luego #18 (credenciales de la base de datos fuera del código, que también necesita Juan Manuel para el #43) y luego #33. Deja el #19 (sesiones más seguras) para después. No tiene bloqueos.

## Detalle de la Daily del 2026-11-26

Cristian Felipe Arango Gómez (#11): en Ágora revisó y probó el PR #52 (crear y eliminar foros desde el panel). Funciona, sin huérfanos al eliminar un foro; queda un detalle menor: el "Falta por hacer" del README todavía dice que faltan los foros. Revisó el PR #54 (mostrar la agenda de un evento como lista) y vio que el conteo de pruebas del README pasa de 187 a 203. El PR #51 de Ágora (suspender y reactivar cuentas) tiene conflictos con `main` en `README.md` y `funcionales.md`, y pidió que los resuelvan. En Galezarzal terminó la configuración del correo del #11 y abre el PR esta noche. No tiene bloqueos.

Divis Smith Ramírez (#32, #18): terminó el #32 (precio 45000) y empezó el #18 (credenciales de la base de datos fuera del código). Abre los dos PR mañana. No tiene bloqueos.

Juan Manuel Cardona Patiño (#10, #43): revisó y aprobó los PR #53 y #54 de Ágora. Resolvió los conflictos del PR #47 de Galezarzal (centralizar rutas configurables, #10). Implementó el entorno Docker del issue #43 y hizo pruebas de conexión, persistencia de datos y seguridad. Actualizó el README, los diagramas de arquitectura, los RNF y los criterios Gherkin. Subió el PR #79 de Galezarzal en borrador (configurar entorno de desarrollo con Docker, #43). Mañana va a estar pendiente de la revisión del PR #47, a integrar los cambios del #18 cuando estén disponibles y a hacer las pruebas funcionales pendientes de Docker. Su bloqueo es que depende del #18 para completar esas pruebas y pasar el PR #79 a revisión.

## Issues revisados

- #41, Aplicar modo mantenimiento, aprobación manual y nombre del sitio, Done (Cristian)
- #9, Buscar productos y ocultar los agotados, Done (Juan Manuel)
- #16, Que la aplicación funcione en servidores Linux, Done (Cristian)
- #35, Enviar por correo al equipo los mensajes de contacto, Done (Cristian)
- #10, Rutas que no dependan de la carpeta de instalación, en revisión, con el PR #47 con conflictos resueltos (Juan Manuel)
- #43, Entorno de desarrollo con Docker, en trabajo, con el PR #79 en borrador (Juan Manuel)
- #11, Configurar el correo para la recuperación de contraseña, PR por abrir (Cristian)
- #32, El formulario de producto rechaza precios cerrados como 45000, terminado, PR por abrir (Divis)
- #18, Credenciales de la base de datos fuera del código, en trabajo (Divis)
- #31, Moderar locales: los locales pendientes no aparecen y no se pueden aprobar, sin reproducir (Divis)

## Acuerdos y decisiones

1. No se tomaron acuerdos ni decisiones en esta reunión.
2. El Sprint 2 empieza con la primera Daily del 2026-11-20.
3. Si un día no hubo Daily, se deja la fila con "No hubo Daily" y el motivo.

## Impedimentos o riesgos

- El #31 se solapa con el #41 en `admin/moderarLocales.php`. Falta comprobar si el arreglo del #41 ya cubre el bug.
- El PR #47 tuvo conflictos con `main`, ya resueltos y pendientes de la nueva revisión.
- El #43 depende del #18: sin él no se completan las pruebas funcionales de Docker ni se pasa el PR #79 a revisión.
- El PR #51 de Ágora tiene conflictos con `main` en `README.md` y `funcionales.md`.

## Qué sigue

| Acción | Responsable | Fecha límite |
|---|---|---|
| Abrir el PR del #11 | Cristian | 2026-12-01 |
| Abrir los PR del #32 y del #18 | Divis | 2026-12-01 |
| Estar pendiente de la revisión del PR #47 | Juan Manuel | 2026-12-01 |
| Integrar los cambios del #18 cuando estén disponibles | Juan Manuel | 2026-12-01 |
| Hacer las pruebas funcionales pendientes de Docker | Juan Manuel | 2026-12-01 |