# Acta de Daily, Sprint 3 (Semana 1)

| | |
| --- | --- |
| Ceremonia | Daily (acta semanal, una fila por día) |
| Fecha y hora | Semana del 2026-12-03 al 2026-12-08, todos los días de trabajo a las 9:00 p. m. (15 minutos) |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Sprint Goal | Dejar el marketplace publicado en línea: con HTTPS, copias de seguridad, pruebas automáticas y CI, y con una experiencia visual y de compra clara en el celular. Meta medible: mínimo el 85 % de los issues del proyecto completados (48 de 56). |
| Asistentes | Cristian Felipe Arango Gómez, Divis Smith Ramírez y Juan Manuel Cardona Patiño |
| Ausentes y motivo | Ninguno |

## Temas que vimos

| Día | Asistentes | Qué hizo cada uno | Qué sigue | Impedimentos |
| --- | --- | --- | --- | --- |
| jue 2026-12-03 | Todos | Cristian dirigió la Sprint Review, la Retrospectiva y el Sprint Planning del Sprint 3 en una sola reunión (22:00 a 23:00) y subió las tres actas en el PR #87. En Ágora revisó y fusionó los PR #69 y #68. | Empezar el #57 (inicio) y el #27 (copias de seguridad). | Ninguno. |
| vie 2026-12-04 | Cristian | Cristian ajustó la fecha y la hora del acta de Planning, y José David fusionó el PR #87. Hizo el inicio nuevo del #57 y el respaldo y la restauración con verificación del #27 y el #26. En Ágora fusionó el PR #161 (acta de Planning del Sprint 3). | Abrir los PR del #57 y del #27 y empezar el #20. | Ninguno. |
| sáb 2026-12-05 | Cristian y Juan Manuel | Juan Manuel hizo las pruebas automatizadas y la integración continua del #28 y la estrategia de pruebas Gherkin y trazabilidad del #30. En la revisión del PR #88 (#57), josdaver3000 pidió revisar el contraste de los botones según el RNF-12 y el tamaño del botón «Buscar». En Ágora, Cristian fusionó los PR #165, #163 y #164 (actas del Sprint 2 y Planning del Sprint 3). | Cristian corregir lo pedido en el PR #88; Juan Manuel abrir los PR del #28 y del #30. | Ninguno. |
| dom 2026-12-06 | Cristian y Divis | Divis renombró «Contactos» a «Ayuda» y ocultó «Configuración» sin sesión (#56), y quitó el botón «Comprar» de la tarjeta de producto (#54). Cristian hizo el #20 (errores genéricos y registro fuera de la carpeta pública). Corrigió el contraste AA y el buscador del #57, y se fusionó el PR #88. Corrigió la verificación del #27, que ahora revisa las 17 tablas, y se fusionó el PR #89. Unificó los textos del sitio del #64 y se fusionó el PR #90. En Ágora fusionó los PR #166, #168, #169, #167, #171 y #170. | Cristian esperar la revisión del PR #93 (#20) y empezar el #24; Divis abrir los PR del #56 y del #54. | Ninguno. |
| lun 2026-12-07 | Cristian, Divis y Juan Manuel | Johan aprobó y fusionó el PR #93 de Cristian y el #20 quedó en Done. Divis actualizó con `main` la rama del #54; Johan fusionó los PR #94 (#56) y #95 (#54). Juan Manuel hizo los datos demo y los estados vacíos del #67. | Cristian empezar el #24; Juan Manuel actualizar sus ramas con `main`. | Ninguno. |
| mar 2026-12-08 | Cristian y Juan Manuel | Juan Manuel actualizó sus ramas con `main`: la matriz de trazabilidad del #30 llegó a 64 escenarios, corrigió la documentación de los datos demo del #67, configuró Dependabot, insignias y releases del #73 y preparó el workflow de despliegue automático del #29. Johan fusionó los PR #92 (#30) y #91 (#28). Cristian hizo la demostración publicada con HTTPS y el chequeo de salud del #24 y abrió el PR #99. | Cristian esperar la revisión del PR #99 y elegir dónde publicar; Juan Manuel esperar la revisión del #67, el #73 y el #29. | Ninguno. |

Si un día no hubo Daily, se deja la fila con "No hubo Daily" y el motivo abajo en detalles de la daily.

## Detalles de la Daily

### Daily jue 2026-12-03

- **Cristian Felipe Arango Gómez:** dirigió como Scrum Master la Sprint Review, la Retrospectiva y el Sprint Planning del Sprint 3, en una sola reunión por Meet de 22:00 a 23:00, sin ausentes. Quedó a cargo de las tarjetas de despliegue: #24, #22, #25, #27, #26 y #20. Para la segunda semana dejó el #57, el #58 y el #64. Subió las tres actas en el PR #87. En Ágora revisó y fusionó los PR #69 (el PO también revisa PR) y #68 (daily de la semana 2 del Sprint 2). Siguiente: empezar el #57 y el #27. Sin bloqueos.

### Daily vie 2026-12-04

- **Cristian Felipe Arango Gómez:** corrigió la fecha y la hora de la reunión en el acta de Planning, y el PR #87 se fusionó. Hizo el Issue [#57](https://github.com/mihzuk/Galezarzal/issues/57): título «La Galería de Zarzal, ahora en tu celular», buscador grande en el encabezado, botón «Explorar locales», cifras reales desde la base de datos y «Cómo funciona» en 3 pasos. Hizo el respaldo y la restauración de la base con verificación de los Issues [#27](https://github.com/mihzuk/Galezarzal/issues/27) y [#26](https://github.com/mihzuk/Galezarzal/issues/26). En Ágora fusionó el PR #161. Siguiente: abrir los PR #88 (#57) y #89 (#27). Sin bloqueos.

### Daily sáb 2026-12-05

- **Juan Manuel Cardona Patiño:** hizo el Issue [#28](https://github.com/mihzuk/Galezarzal/issues/28), con pruebas automatizadas e integración continua, y el Issue [#30](https://github.com/mihzuk/Galezarzal/issues/30), con la estrategia de pruebas Gherkin y la matriz de trazabilidad. Siguiente: abrir los PR. Sin bloqueos.
- **Cristian Felipe Arango Gómez:** en el PR #88, josdaver3000 pidió revisar el contraste y los colores de los botones según el RNF-12 y que el botón «Buscar» del inicio no se viera desproporcionado. El dueño del repositorio dejó la decisión en manos de Cristian. En Ágora fusionó los PR #165 (retrospectiva), #163 (Planning del Sprint 3) y #164 (Sprint Review 2). Siguiente: corregir el PR #88. Sin bloqueos.

### Daily dom 2026-12-06

- **Divis Smith Ramírez:** en el Issue [#56](https://github.com/mihzuk/Galezarzal/issues/56) renombró «Contactos» a «Ayuda» en el menú y ocultó «Configuración» cuando no hay sesión. En el Issue [#54](https://github.com/mihzuk/Galezarzal/issues/54) quitó el botón «Comprar» de la tarjeta de producto. Siguiente: abrir los PR. Sin bloqueos.
- **Cristian Felipe Arango Gómez:** hizo el Issue [#20](https://github.com/mihzuk/Galezarzal/issues/20): ya no se muestran errores de PHP al usuario, aparece un mensaje genérico sin rutas ni trazas, y el registro queda fuera de la carpeta pública sin depender de Apache. Abrió el PR #93. En el #57 corrigió el contraste AA de los botones y el tamaño del buscador, y el PR #88 se fusionó. En el #27 corrigió la verificación: ahora revisa las 17 tablas y no da éxito si falta alguna. El PR #89 se fusionó. Hizo el Issue [#64](https://github.com/mihzuk/Galezarzal/issues/64), que unifica los textos de botones y mensajes, y se fusionó el PR #90. En Ágora fusionó los PR #166 (error 500 en tendencias), #168 (lint con ruff), #169 (CI en Python 3.13 y 3.14), #167 (menú lateral), #171 (preferencias de notificaciones) y #170 (auditoría de dependencias). Siguiente: esperar la revisión del PR #93 y empezar el #24. Sin bloqueos.

### Daily lun 2026-12-07

- **Divis Smith Ramírez:** actualizó con `main` la rama del #54. Johan aprobó y fusionó los PR #94 (#56) y #95 (#54), y los dos Issues quedaron en Done.
- **Juan Manuel Cardona Patiño:** hizo el Issue [#67](https://github.com/mihzuk/Galezarzal/issues/67), que incorpora datos demo y estados vacíos. Siguiente: actualizar sus ramas con `main`. Sin bloqueos.
- **Cristian Felipe Arango Gómez:** Johan aprobó y fusionó el PR #93 y el Issue #20 quedó en Done. Siguiente: empezar el #24. Sin bloqueos.

### Daily mar 2026-12-08

- **Juan Manuel Cardona Patiño:** actualizó sus ramas con `main` y resolvió un conflicto en `.gitignore`. Llevó la matriz de trazabilidad del #30 a 64 escenarios, corrigió la documentación y la indentación de los datos demo del #67, configuró Dependabot, insignias y releases del Issue [#73](https://github.com/mihzuk/Galezarzal/issues/73) y preparó el workflow de despliegue automático del Issue [#29](https://github.com/mihzuk/Galezarzal/issues/29). Johan fusionó los PR #92 (#30) y #91 (#28). Siguiente: esperar la revisión del #67, el #73 y el #29. Sin bloqueos.
- **Cristian Felipe Arango Gómez:** hizo el Issue [#24](https://github.com/mihzuk/Galezarzal/issues/24): demostración publicada con HTTPS y chequeo de salud (`salud.php`). Abrió el PR #99. Siguiente: esperar la revisión y definir dónde se publica. Sin bloqueos.

## Issues revisados

- Galezarzal: #20, #24, #26, #27, #28, #29, #30, #54, #56, #57, #64, #67 y #73.
- Ágora (como revisor): PR #68, #69, #161, #163, #164, #165, #166, #167, #168, #169, #170 y #171.

## Acuerdos y decisiones

1. La Sprint Review, la Retrospectiva y el Sprint Planning del Sprint 3 se hicieron en una sola reunión el 2026-12-03.
2. Cristian lleva las tarjetas de despliegue la primera semana y deja el #57, el #58 y el #64 para la segunda.
3. En el #57 se hace lo que Cristian recomiende sobre el contraste y el botón «Buscar».

## Impedimentos o riesgos

- Ninguno reportado en la semana.

## Qué sigue

| Acción | Responsable | Fecha límite |
| --- | --- | --- |
| Publicar la demostración del #24 | Cristian | 2026-12-15 |
| Hacer el #22, el #25 y el #58 | Cristian | 2026-12-15 |
| Cerrar el #67, el #73 y el #29 | Juan Manuel | 2026-12-15 |
| Avanzar las tarjetas de UI/UX | Divis | 2026-12-15 |
