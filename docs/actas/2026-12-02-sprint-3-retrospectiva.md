# Acta de Retrospectiva, Sprint 3

Se hace después de la Sprint Review y antes del siguiente Planning, en máximo 1 hora y 30 minutos. Es sobre cómo trabajamos (personas, interacciones, herramientas y DoD), no sobre el producto.

| | |
|---|---|
| Sprint | 3 (se analiza cómo trabajamos en el Sprint 2) |
| Fecha y hora | 2026-12-03, de 22:00 a 23:00 (reunión conjunta: Sprint Review, Retrospectiva y Sprint Planning del Sprint 3) |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Asistentes | Cristian Felipe Arango Gómez, Divis Smith Ramírez, Juan Manuel Cardona Patiño y Michael Calderón |
| Ausentes y motivo | Ninguno |

## Compromisos de la retro anterior

| Compromiso | ¿Se cumplió? | Comentario |
|---|---|---|
| Apegarse totalmente a Scrum | En parte | Se cumplieron los eventos del sprint, pero hubo PR abiertos tarde y revisiones acumuladas al final. |
| Preguntar antes de mandar el pull request | En parte | Se cumplió en varios PR, pero el #31 se solapó con el #41 y se notó después de abrir el PR. |

## Qué salió bien

- Se cerraron 12 de los 13 issues del sprint y todos los PR se entregaron y se aceptaron. El #31 queda solo a la espera del PO.
- Los PR de Cristian se revisaron y se fusionaron rápido: el #77 en 44 minutos y el #45, el #48 y el #78 en menos de un día.
- Las épicas #3 y #4 se cerraron el 2026-11-23 porque sus historias quedaron completas.
- Se llegó a lo difícil del final (#17, #18, #43 y #19) y se terminó dentro del sprint.

## Qué hay que mejorar

- Una dependencia no se vio al planear: el #43 (Docker) dependía del #18 (credenciales fuera del código). El #18 se demoró en fusionarse y el #43 estuvo bloqueado desde el 2026-11-26.
- Los PR de Divis (#32 y #18) esperaron la revisión de un Code Owner desde el 2026-11-27. El PR #84 de Cristian se abrió el 2026-11-30, último día con datos, sin ninguna revisión. Varios PR se abrieron tarde y la revisión se acumuló al final del sprint.
- El #31 se solapa con el #41 (`admin/moderarLocales.php`) y se notó después de abrir el PR. Quedó abierto sin respuesta del PO.
- Hubo conflictos con `main` al fusionar (el PR #47 de Galezarzal y el #51 de Ágora, en `README.md` y `funcionales.md`).

## Compromisos para el próximo sprint

Pocos y concretos. El que sea más importante puede entrar como Issue en el Sprint Backlog del próximo sprint.

| Compromiso | Responsable | Cómo sabremos que se cumplió |
|---|---|---|
| Revisar cada PR en las 24 horas siguientes a abrirse | Cristian y Juan Manuel | Ningún PR pasa de un día sin una revisión formal en GitHub |
| En el Planning, anotar en cada issue de cuál otro depende y ordenarlos por esa dependencia | Cristian (Scrum Master) | Cada issue del Sprint Backlog dice "Depende de #" o "Sin dependencias" |
| Antes de abrir el PR, traer `main` a la rama y resolver los conflictos, sobre todo en `README.md` y `funcionales.md` | Cada autor del PR | Ningún PR se abre con conflictos |
| Abrir los PR antes del último día del sprint | Todos | Ningún PR del sprint se abre en el último día |

## ¿Hay que cambiar el DoD o el DoR?

Sí. Se agrega al DoR que el issue indique sus dependencias, y al DoD que el PR no tenga conflictos con `main`. Se hará en un PR aparte, que se abrirá como issue en el Sprint Backlog del Sprint 3.