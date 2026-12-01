# Acta de Daily, Sprint 2 (Semana 2)

| | |
|---|---|
| Ceremonia | Daily (acta semanal, una fila por día) |
| Fecha y hora | Semana del 2026-11-27 al 2026-11-30, todos los días de trabajo a las 9:15 p. m. (15 minutos) |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Sprint Goal | Dejar el marketplace listo para publicarse: que los locales se puedan moderar y aprobar, que los productos se creen con precios normales en COP, que las notificaciones se generen, que la configuración de la plataforma se aplique y que los mensajes de contacto lleguen por correo. |
| Asistentes | Cristian Felipe Arango Gómez, Divis Smith Ramírez y Juan Manuel Cardona Patiño |
| Ausentes y motivo | Ninguno |

## Temas que vimos

| Día | Asistentes | Qué hizo cada uno | Qué sigue | Impedimentos |
|---|---|---|---|---|
| Vie 2026-11-27 | Todos | Cristian: PR #78 de Galezarzal revisado y fusionado, #11 cerrado, empieza #17; en Ágora se fusionó el PR #56. Divis: #32 y #18 en PR esperando la revisión de un Code Owner; dejó comentario al PO en #31 porque no logró reproducir el bug. Juan Manuel: PR #79 en borrador esperando #18; revisó el PR #78 y el #56 de Ágora | Cristian revisa el PR del #32; Divis empieza #33; Juan Manuel revisa el PR del #18 | #18 frena el #43 |
| Sáb 2026-11-28 | Todos | Cristian: revisó el PR del #32 (acepta precios como 45000), sigue con #17 y aprobó el PR #55 de Ágora. Divis: creó la rama de #33 y empezó la notificación para favoritos. Juan Manuel: revisó el PR del #18, probó que no haya credenciales en el código y dejó una observación | Cristian sigue con #17; Divis corrige observaciones de #32 y #18; Juan Manuel revisa de nuevo #18 | Falta fusionar #18 |
| Dom 2026-11-29 | Todos | Cristian: aprobó el PR del #32, avanzó #17 y revisó el PR #60 de Ágora. Divis: corrigió #32, escribió los 2 escenarios Gherkin de #33 y probó la notificación. Juan Manuel: aprobó el PR de #10 y revisó los PR #62 y #63 de Ágora | Cristian prueba #17 y abre el PR; Divis abre el PR del #33; Juan Manuel fusiona #10 | #18 sin fusionar bloquea #43 |
| Lun 2026-11-30 | Todos | Cristian: abrió el PR #84 de Galezarzal (#17), sin revisión. Divis: #32 y #33 fusionados y cerrados, #18 esperando revisión, #31 a la espera del PO. Juan Manuel: PR #47 fusionado y #10 cerrado, #43 sigue en borrador | Cristian espera la revisión del #84; Divis empieza #19; Juan Manuel revisa el #84 e integra #18 cuando se fusione | #18 sin fusionar; falta la respuesta del PO sobre #31 |

## Detalle de la Daily del 2026-11-27

Cristian Felipe Arango Gómez (#11, #17): el PR #78 de Galezarzal (correo de recuperación de contraseña, #11) lo revisó Juan Manuel y se fusiona hoy; el #11 queda cerrado. Empieza el #17 (base de datos lista para producción). En Ágora el PR #56 (abrir el chat con mi propia cuenta) se fusionó y el #57 sigue en revisión. Mañana revisa los PR de Divis del #32 y del #18. No tiene bloqueos.

Divis Smith Ramírez (#32, #18, #31, #33): los issues #32 (precio 45000) y #18 (credenciales de la base de datos fuera del código) están en PR, esperando la revisión de un Code Owner. También dejó un comentario al PO en el #31 (moderar locales) porque no logró reproducir el bug. Va a empezar el #33 (las notificaciones nunca se generan): va a crear la rama desde `main` y generar la notificación cuando un vendedor agrega un producto a un local que está en favoritos de un comprador, con sus dos escenarios Gherkin. No tiene bloqueos por ahora; solo falta que revisen los PR del #32 y del #18.

Juan Manuel Cardona Patiño (#43): el PR #79 sigue en borrador y espera el #18. Revisó el PR #78 de Galezarzal y el #56 de Ágora. Mañana revisa el PR del #18 para poder integrarlo. Su bloqueo sigue siendo el #18.

## Detalle de la Daily del 2026-11-28

Cristian Felipe Arango Gómez (#32, #17): revisó el PR de Divis del #32. Probó que el formulario acepte precios como 45000 y dejó una observación menor. Sigue con el #17. En Ágora aprobó el PR #55 (estadísticas de la plataforma), que se fusiona esta noche. No tiene bloqueos.

Divis Smith Ramírez (#33, #32, #18): creó la rama del #33 desde `main` y empezó a generar la notificación cuando un vendedor agrega un producto a un local en favoritos de un comprador. Corrige la observación que dejó Cristian en el #32. No tiene bloqueos.

Juan Manuel Cardona Patiño (#18, #43): revisó el PR de Divis del #18 y probó que la aplicación no tenga credenciales dentro del código. Dejó una observación. En Ágora revisó los PR #57 y #59. Sigue sin poder completar Docker hasta que se fusione el #18. Su bloqueo es el #18.

## Detalle de la Daily del 2026-11-29

Cristian Felipe Arango Gómez (#32, #17): aprobó el PR del #32 tras la corrección de Divis. Avanzó el #17: ya tiene la parte principal y falta probarla. En Ágora revisó el PR #60 (notificar cuando responden a mi pregunta). No tiene bloqueos.

Divis Smith Ramírez (#32, #33): corrigió el #32 y avanzó el #33. Escribió los dos escenarios Gherkin y probó la notificación al agregar un producto a un local en favoritos. Va a abrir el PR del #33. No tiene bloqueos.

Juan Manuel Cardona Patiño (#10, #43): aprobó el PR de su #10 tras revisar de nuevo las rutas nuevas, y espera la fusión. Revisó los PR #62 y #63 de Ágora. El #43 sigue esperando el #18. Su bloqueo es el #18.

## Detalle de la Daily del 2026-11-30

Cristian Felipe Arango Gómez (#17): abrió el PR #84 de Galezarzal (base de datos lista para producción, #17), que todavía no tiene revisión; le pidió a Juan Manuel que lo revise. En Ágora revisó y se fusionaron esta mañana los PR #57, #58, #59 y #60; llegaron el #64 y el #65, que quedan abiertos. No tiene bloqueos.

Divis Smith Ramírez (#32, #33, #18, #31, #19): esta mañana se fusionaron el #32 (precio 45000) y el #33 (las notificaciones nunca se generan), y los dos issues quedaron cerrados. El #18 sigue esperando revisión. El #31 sigue abierto a la espera de la respuesta del PO. Sigue con el #19 (sesiones más seguras). No tiene bloqueos.

Juan Manuel Cardona Patiño (#10, #43): se fusionó el PR #47 de Galezarzal y el #10 quedó cerrado. En Ágora se fusionaron los #62 y #63. El #43 sigue en borrador y depende del #18. Va a revisar el PR #84 mañana. Su bloqueo es el #18.

## Issues revisados

- #11, Configurar el correo para la recuperación de contraseña, Done (Cristian)
- #10, Rutas que no dependan de la carpeta de instalación, Done (Juan Manuel)
- #32, El formulario de producto rechaza precios cerrados como 45000, Done (Divis)
- #33, Las notificaciones nunca se generan, Done (Divis)
- #17, Base de datos lista para producción, en revisión, con el PR #84 sin revisión (Cristian)
- #18, Credenciales de la base de datos fuera del código, en PR, esperando revisión (Divis)
- #43, Entorno de desarrollo con Docker, en borrador, a la espera del #18 (Juan Manuel)
- #31, Moderar locales: los locales pendientes no aparecen y no se pueden aprobar, abierto, a la espera de la respuesta del PO (Divis)
- #19, Sesiones más seguras, por empezar (Divis)

## Acuerdos y decisiones

1. No se tomaron acuerdos ni decisiones en esta reunión.

## Impedimentos o riesgos

- El #18 sigue sin fusionarse y mantiene bloqueado el #43.
- Falta que el PO responda sobre el #31.
- El PR #84 del #17 todavía no tiene revisión.

## Qué sigue

| Acción | Responsable | Fecha límite |
|---|---|---|
| Esperar la revisión del PR #84 y revisar los PR #64 y #65 de Ágora | Cristian | 2026-12-01 |
| Revisar el PR #84 | Juan Manuel | 2026-12-01 |
| Confirmar si el bug del #31 ya estaba corregido en `main` o si falta algún caso | Michael Calderón | 2026-12-01 |
| Empezar el #19 | Divis | 2026-12-01 |
| Integrar el #18 cuando se fusione y completar las pruebas de Docker | Juan Manuel | 2026-12-01 |