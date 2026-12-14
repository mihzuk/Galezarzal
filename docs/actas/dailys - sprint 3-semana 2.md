# Acta de Daily, Sprint 3 (Semana 2)

| | |
| --- | --- |
| Ceremonia | Daily (acta semanal, una fila por día) |
| Fecha y hora | Semana del 2026-12-09 al 2026-12-14, todos los días de trabajo a las 9:00 p. m. (15 minutos) |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Sprint Goal | Dejar el marketplace publicado en línea: con HTTPS, copias de seguridad, pruebas automáticas y CI, y con una experiencia visual y de compra clara en el celular. Meta medible: mínimo el 85 % de los issues del proyecto completados (48 de 56). |
| Asistentes | Cristian Felipe Arango Gómez, Divis Smith Ramírez y Juan Manuel Cardona Patiño |
| Ausentes y motivo | Ninguno |

## Temas que vimos

| Día | Asistentes | Qué hizo cada uno | Qué sigue | Impedimentos |
| --- | --- | --- | --- | --- |
| mié 2026-12-09 | Cristian | Cristian revisó como Code Owner en Ágora y fusionó los PR #176, #177 y #178 (Dependabot), #181, #182, #183, #184, #180 y #185. | Publicar la demostración del #24 en Render. | Ninguno. |
| jue 2026-12-10 | Cristian, Divis y Juan Manuel | El equipo estuvo en una asesoría con el profesor Galeano. Juan Manuel corrigió la publicación en GHCR y el despliegue en Render del #29, y Carlos fusionó el PR #98. Cristian pasó el #24 a Render y se fusionó el PR #99. Fusionó el PR #107 (Render gratis con MariaDB dentro del contenedor), cambió la imagen del servicio a `:render` y activó el Health Check: la demo quedó funcionando. Se fusionaron sus PR del #22, #58, #26 y #12, e hizo la identidad visual y la paleta «Coral y durazno» del #66 (PR #123). Divis corrigió el #53, #55, #52, #51 y #65, hizo el #62, #61, #69, #63, #71, #60 y #59 y la carga diferida de fotos del #68. En Ágora Cristian fusionó 21 PR. | Cristian: guía de despliegue (#25). Divis: subir fotos reducidas (#68). Pasarle a Juan el Deploy Hook. | Ninguno: se resolvió la base de datos con MariaDB dentro del contenedor. |
| vie 2026-12-11 | Cristian y Divis | Cristian hizo la guía de despliegue y reversa con el ensayo registrado (#25). Se fusionó el PR #127 de Divis (una sola tarjeta de producto y de local, #60 y #59). | Cristian: actualizar la matriz de pruebas. Divis: Gherkin del #12 y fotos del #68. | Ninguno. |
| sáb 2026-12-12 | Cristian y Divis | Cristian actualizó la matriz de pruebas a 101 escenarios y se fusionó el PR #128 (#25). Divis escribió el Gherkin de RF-08, 10, 11, 13, 15, 16, 18, 20, 21 y 23 (#12) e hizo la subida de fotos reducidas a 1200 px (#68); se fusionaron los PR #129 y #130. | Cristian: Gherkin de los RF que faltan (#12). | Ninguno. |
| lun 2026-12-14 | Cristian | Cristian escribió el Gherkin de RF-01 a 04, 14, 17, 19, 22 y 24 (#12). | Abrir el PR del #12 y cerrar el sprint. | Ninguno. |

Si un día no hubo Daily, se deja la fila con "No hubo Daily" y el motivo abajo en detalles de la daily.

## Detalles de la Daily

### Daily mié 2026-12-09

- **Cristian Felipe Arango Gómez:** en Ágora fusionó las actualizaciones de Dependabot (PR #176, #177 y #178), además de los PR #181 (pruebas del registro), #182 (pruebas de eventos), #183 (CI obligatorio), #184 (suscribirse a un foro), #180 (validar eventos) y #185 (mis guardados). Siguiente: publicar la demostración del #24. Sin bloqueos.

### Daily jue 2026-12-10

- **Equipo:** hoy estuvimos en una asesoría con el profesor Galeano.
- **Juan Manuel Cardona Patiño:** corrigió la publicación de la imagen en GHCR y el despliegue en Render del Issue [#29](https://github.com/mihzuk/Galezarzal/issues/29). Carlos fusionó el PR #98 y el #29 quedó en Done. Se fusionaron sus PR #96 (#67) y #97 (#73). Siguiente: recibir el Deploy Hook de Cristian. Sin bloqueos.
- **Cristian Felipe Arango Gómez:** pasó la demostración del Issue [#24](https://github.com/mihzuk/Galezarzal/issues/24) a Render, en lugar de Oracle y Caddy, y se fusionó el PR #99. Creó en Render el Web Service `galezarzal` en el plan Free y agregó `APP_URL` y `MOSTRAR_ENLACE_RECUPERACION=false`. En vez de una MySQL externa, aprobó y fusionó el PR #107, que mete MariaDB dentro del contenedor y carga los datos de demostración al arrancar. Cambió la imagen del servicio a `ghcr.io/mihzuk/galezarzal-marketplace:render` y puso el Health Check en `/galezarzal/salud.php`, que responde `{"app":"ok","db":"ok"}`. La app quedó funcionando en `https://galezarzal.onrender.com/galezarzal/`. Se fusionaron sus PR #108 ([#22](https://github.com/mihzuk/Galezarzal/issues/22), solo HTTPS), #109 ([#58](https://github.com/mihzuk/Galezarzal/issues/58), compra por categoría), #112 ([#26](https://github.com/mihzuk/Galezarzal/issues/26), prueba de restauración) y #113 ([#12](https://github.com/mihzuk/Galezarzal/issues/12), Gherkin de RF-05, 06, 07, 09 y 12). Hizo el Issue [#66](https://github.com/mihzuk/Galezarzal/issues/66): identidad visual, sistema de diseño y la paleta «Coral y durazno» (PR #123, fusionado). En Ágora fusionó los PR #187, #188, #189, #190, #186, #195, #196, #200, #197, #198, #199, #203, #204, #205, #208, #206, #209, #211, #201, #212 y #202; en el #202 primero pidió cambios y lo aprobó cuando Johan lo corrigió. Siguiente: guía de despliegue (#25). Sin bloqueos.
- **Divis Smith Ramírez:** corrigió el menú en «Buscar productos» ([#53](https://github.com/mihzuk/Galezarzal/issues/53)), quitó los enlaces sin destino del pie ([#55](https://github.com/mihzuk/Galezarzal/issues/55)), puso imagen de respaldo para fotos que no cargan ([#52](https://github.com/mihzuk/Galezarzal/issues/52)), agregó la barra de navegación fija abajo en el celular ([#51](https://github.com/mihzuk/Galezarzal/issues/51)) y corrigió contraste, foco y etiquetas ([#65](https://github.com/mihzuk/Galezarzal/issues/65)). Hizo la galería del producto ([#62](https://github.com/mihzuk/Galezarzal/issues/62)), la página del local con «Abierto ahora» y WhatsApp con mensaje listo ([#61](https://github.com/mihzuk/Galezarzal/issues/61)), la escala de letra más grande ([#69](https://github.com/mihzuk/Galezarzal/issues/69)), la vista previa al compartir ([#63](https://github.com/mihzuk/Galezarzal/issues/63)), el plano interactivo de la Galería ([#71](https://github.com/mihzuk/Galezarzal/issues/71)), una sola tarjeta de producto y de local ([#60](https://github.com/mihzuk/Galezarzal/issues/60) y [#59](https://github.com/mihzuk/Galezarzal/issues/59)) y la carga diferida de fotos ([#68](https://github.com/mihzuk/Galezarzal/issues/68)). Se fusionaron los PR #115 a #122 y #124 a #126. Siguiente: subir fotos reducidas (#68). Sin bloqueos.

### Daily vie 2026-12-11

- **Cristian Felipe Arango Gómez:** hizo el Issue [#25](https://github.com/mihzuk/Galezarzal/issues/25): guía de despliegue en `docs/` con los pasos para publicar y actualizar, la reversa y el ensayo registrado. Aclaró que el Deploy Hook funciona aunque Render muestre el aviso de Auto-Deploy. Siguiente: actualizar la matriz de pruebas. Sin bloqueos.
- **Divis Smith Ramírez:** se fusionó el PR #127 (una sola tarjeta de producto y de local, #60 y #59). Siguiente: Gherkin del #12 y subida de fotos del #68. Sin bloqueos.

### Daily sáb 2026-12-12

- **Cristian Felipe Arango Gómez:** actualizó los totales de la matriz de pruebas a 101 escenarios y se fusionó el PR #128 del #25. Siguiente: Gherkin de los RF que le faltan del #12. Sin bloqueos.
- **Divis Smith Ramírez:** escribió el Gherkin de favoritos (RF-15 y RF-16), notificaciones (RF-18), gestión de usuarios y moderación (RF-20 y RF-21), ayuda (RF-23), buscar locales y productos (RF-08, 10, 11 y 13) del [#12](https://github.com/mihzuk/Galezarzal/issues/12), y dejó RF-18, 20, 21 y 23 como parciales. En el [#68](https://github.com/mihzuk/Galezarzal/issues/68) hizo que la foto del producto se suba desde el celular y se guarde reducida a 1200 px y calidad 80, con validación, pruebas, volumen en Docker y sin ejecutar PHP en la carpeta de fotos. Se fusionaron los PR #129 y #130. Sin bloqueos.

### Daily lun 2026-12-14

- **Cristian Felipe Arango Gómez:** escribió el Gherkin de la vitrina, cuentas, notificaciones, configuración y contacto: RF-01 a 04, 14, 17, 19, 22 y 24 ([#12](https://github.com/mihzuk/Galezarzal/issues/12)). Siguiente: abrir el PR del #12. Sin bloqueos.

## Issues revisados

- Galezarzal: #12, #22, #24, #25, #26, #29, #51, #52, #53, #55, #58, #59, #60, #61, #62, #63, #65, #66, #67, #68, #69, #71 y #73.
- Ágora (como revisor): PR #176 a #178, #180 a #190, #195 a #206, #208, #209, #211 y #212.

## Acuerdos y decisiones

1. La demostración se publica en Render con el plan Free y MariaDB dentro del contenedor, que carga los datos de demostración en cada arranque.
2. El Deploy Hook se le pasa a Juan por privado o se guarda como secreto `RENDER_DEPLOY_HOOK` en GitHub, nunca en el chat ni en el repositorio.
3. El Health Check queda en `/galezarzal/salud.php`.

## Impedimentos o riesgos

- En el plan Free el servicio se apaga si nadie entra por un rato; la primera visita después tarda cerca de un minuto y la base vuelve a los datos de demostración.
- Sin el secreto `RENDER_DEPLOY_HOOK` en GitHub, lo que se fusiona en `main` no se publica solo en Render.

## Qué sigue

| Acción | Responsable | Fecha límite |
| --- | --- | --- |
| Abrir el PR del #12 con el Gherkin de RF-01 a 04, 14, 17, 19, 22 y 24 | Cristian | 2026-12-14 |
| Guardar el Deploy Hook como secreto `RENDER_DEPLOY_HOOK` en GitHub | Juan Manuel | 2026-12-15 |
| Preparar la Sprint Review y la Retrospectiva del Sprint 3 | Cristian | 2026-12-15 |
