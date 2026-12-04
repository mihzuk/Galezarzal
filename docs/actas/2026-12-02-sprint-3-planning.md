# Acta de Sprint Planning, Sprint 3

El profe revisa esta acta en cada Sprint Review. Tiene que dejar claro el Sprint Goal y todo el Sprint Backlog; lo que no esté acá no se considera comprometido.

| | |
|---|---|
| Sprint | 3 |
| Fecha y hora de la reunión | [AAAA-MM-DD], de [HH:MM] a [HH:MM] |
| Duración del sprint | del 2026-12-02 al 2026-12-15 |
| Lugar o medio | Meet |
| Scrum Master | Cristian Felipe Arango Gómez |
| Product Owner | Michael Calderón |
| Equipo de desarrollo | Cristian Felipe Arango Gómez (despliegue), Juan Manuel Cardona Patiño (DevOps) y Divis Smith Ramírez (UI/UX) |
| Ausentes y motivo | [nombres y motivo, o "Ninguno"] |

## Product Goal

Que los comerciantes de la Galería de Zarzal tengan el marketplace publicado en línea, con todo lo que el sitio ya muestra funcionando de verdad: las preferencias, la configuración, los favoritos de productos, las notificaciones y el contacto.

## Sprint Goal

Dejar el marketplace publicado en línea: con HTTPS, copias de seguridad, pruebas automáticas y CI, y con una experiencia visual y de compra clara en el celular. Esto importa porque, sin un sitio desplegado y legible, los comerciantes no pueden usarlo. Además, el sprint tiene una meta medible: llegar a mínimo el 85 % de todos los issues del proyecto completados (48 de los 56 que hay hoy).

## Sprint Backlog

## Sprint Backlog

| Issue | Tipo | Título | RF o RNF | Story points | Responsable | Gherkin listo |
|---|---|---|---|---|---|---|
| #28 | HT | Pruebas automáticas mínimas y CI | RNF-07 | 6 | Juan Manuel | Sí |
| #30 | HT | Definir cómo probamos cada escenario Gherkin | RNF-07 | 4 | Juan Manuel | Sí |
| #73 | HT | Dependabot, insignias en el README y release v2.0 | RNF-07 | 5 | Juan Manuel | Sí |
| #67 | HT | Datos de demostración presentables y listas vacías amables | RNF-01 | 5 | Juan Manuel | Sí |
| #29 | HT | Despliegue automático al fusionar en main | RNF-02, RNF-07 | 6 | Juan Manuel y Cristian | Sí |
| #24 | HT | Elegir dónde publicar los contenedores y publicar una demostración con HTTPS | RNF-02, RNF-10 | 7 | Cristian | Sí |
| #22 | RNF | El sitio se sirve solo por HTTPS | RNF-10 | 5 | Cristian | Sí |
| #25 | HT | Guía de despliegue en docs/ | RNF-07 | 4 | Cristian | Sí |
| #27 | HT | Copias de seguridad manuales de la base de datos y prueba de restauración | RNF-09 | 5 | Cristian | Sí |
| #26 | RNF | Copias de seguridad y recuperación de la base de datos | RNF-09 | 3 | Cristian | Sí |
| #20 | HT | Errores y registros seguros en producción | RNF-03 | 5 | Cristian | Sí |
| #57 | HU | Un inicio que muestre en segundos qué es Galezarzal | RF-01, RNF-01 | 6 | Cristian (semana 2) | Sí |
| #58 | HU | Comprar por categoría desde el inicio | RF-01, RF-08 | 5 | Cristian (semana 2) | Sí |
| #64 | HT | Textos de botones y mensajes consistentes y que inviten a actuar | RNF-01 | 4 | Cristian (semana 2) | Sí |
| #51 | Bug | En el celular desaparece el menú y no se puede llegar a Locales | RNF-01 | 5 | Divis | Sí |
| #53 | Bug | En «Buscar productos» el menú marca «Locales» | RNF-01 | 3 | Divis | Sí |
| #55 | Bug | Los enlaces a redes sociales del pie de página no llevan a ningún lado | RNF-01 | 3 | Divis | Sí |
| #56 | Bug | El menú tiene nombres confusos y muestra «Configuración» sin sesión | RNF-01 | 4 | Divis | Sí |
| #66 | HT | Identidad visual y sistema de diseño: logo, componentes, tipografía, íconos y microinteracciones | RNF-01 | 7 | Divis | Sí |
| #69 | HT | Letra más grande y legible en todo el sitio | RNF-12 | 4 | Divis | Sí |
| #65 | HT | Accesibilidad mínima: contraste, foco visible y etiquetas | RNF-12 | 5 | Divis | Sí |
| #52 | Bug | Las fotos de producto que no cargan se ven como imagen rota | RF-10 | 4 | Divis | Sí |
| #54 | Bug | El botón «Comprar» de la tarjeta de producto promete algo que no existe | RNF-01 | 3 | Divis | Sí |
| #60 | HU | Una sola tarjeta de producto, clara y atractiva, en todo el sitio | RF-01, RNF-01 | 6 | Divis | Sí |
| #68 | HT | Imágenes livianas que carguen rápido con datos móviles | RNF-04, RNF-01 | 5 | Divis | Sí |
| #59 | HU | Tarjetas de local con estado «Abierto ahora» y número de productos | RF-01, RF-09 | 5 | Divis | Sí |
| #61 | HU | Página del local con horario claro y WhatsApp con mensaje listo | RF-09 | 6 | Divis | Sí |
| #62 | HU | Página de producto con galería que funcione y botón de pedido siempre a mano | RF-01, RF-10 | 6 | Divis | Sí |
| #71 | HU | Mapa interactivo de la Galería de Zarzal | Nuevo (RF-25 en adelante) | 7 | Divis | Sí |
| #63 | HU | Vista previa con foto al compartir un producto o un local por WhatsApp | Nuevo (RF-25 en adelante) | 5 | Divis | Sí |

Total de story points comprometidos: 157 (Juan Manuel 26, Cristian 44, Divis 82, y 5 del #12 de todos)

Capacidad estimada del equipo: 160 story points

Cómo se calculó la capacidad (quiénes están disponibles y qué se terminó en el sprint anterior): equipo de tres personas durante 14 días. En el Sprint 2 se comprometieron 70 puntos y se terminaron 66 (quedó pendiente el #31). Para este sprint el equipo fija la capacidad en 160 puntos, para cubrir los 157 que hacen falta para llegar al 85 % de los issues completados. [Motivo del aumento frente al Sprint 2: por ejemplo, más horas disponibles por persona.]

Cuántas tarjetas: 32 (Juan Manuel 5, Cristian 9, Divis 17 con el #31, y el #12 de todos). El #43 (Docker) ya está cerrado y no entra.

Cuenta para el 85 %: hoy hay 56 issues y 17 cerrados, contando los del Sprint 2 (#17, #18, #19 y #43). Para llegar al 85 % hay que cerrar 48 (85,7 %), o sea, al menos 31 de las 32 tarjetas.

### Por qué se priorizó así

- **Despliegue (#24, #22, #25, #27, #26, #20, #29, #28):** sin sitio publicado por HTTPS, con copias y despliegue automático, el Product Goal no se cumple. El #24 va primero porque de él dependen el #22 y el #25.
- **Calidad y cierre (#30, #12, #73):** definir cómo se prueba cada escenario y completar el Gherkin ordena lo que ya existe. El release v2.0 (#73) va de último.
- **Menú, pie y estilos (#51, #53, #55, #56, #66, #69, #65):** son lo primero que ve el comerciante y varios bloquean llegar a Locales desde el celular.
- **Tarjetas, páginas y mapa (#52, #54, #60, #68, #59, #61, #62, #71, #63):** completan la experiencia de compra una vez arreglado lo básico.
- **#31:** sigue abierto del Sprint 2; solo falta la confirmación del PO.

## Daily de este sprint

Horario y asistentes de la Daily: 9:00 p. m., con asistencia de todo el equipo de desarrollo (Cristian Felipe Arango Gómez, Divis Smith Ramírez y Juan Manuel Cardona Patiño).

Todas las historias cumplen el DoR (`docs/DoR.md`): [sí / no]. Si alguna no lo cumple, decir cuál y por qué entra igual: [completar].

## Criterio de terminado

Aplica `docs/DoD.md`. Excepciones acordadas, si las hay: [Ninguna, o indicar cuáles].

## Dependencias, riesgos e impedimentos

- Solo se puede dejar sin terminar 1 de las 32 tarjetas para quedar en el 85 %. Si se cierran también las épicas y los RNF abiertos cuando sus historias estén hechas (#5, #34, #37, #49, #21, #23 y #50), el margen sube.
- El #29 (despliegue automático) depende del #28 (CI), y lo hacen Juan Manuel y Cristian juntos.
- El #22 (HTTPS) y el #25 (guía de despliegue) dependen del #24 (dónde se publica). El #26 (RNF-09) se cumple con el #27 (copias manuales y prueba de restauración).
- El #73 (release v2.0) debe ir de último, cuando lo demás esté fusionado.
- Los issues #57, #58 y #64 de Cristian tocan el inicio, las categorías y los textos, igual que el #51 al #56 y el #60 de Divis. Pueden chocar y conviene fijar el orden.
- El #12 (Gherkin de todos) toca `features/` y puede dar conflictos con casi todos los PR.
- Los PR se acumulan en la revisión (solo revisan Cristian y Juan Manuel). Con 32 tarjetas hay que abrirlos antes del último día.
- El #31 no tiene PR propio y falta la confirmación del PO.
- Responsabilidad horaria: cada integrante cumple los horarios acordados (Daily y entregas del sprint).
- Cuenta el 85 % sobre 56 issues. Si se crean issues nuevos durante el sprint, sube el número que hay que cerrar.

## Acuerdos de la reunión

1. La meta del sprint es llegar a mínimo el 85 % de los issues completados (48 de 56), así que hay que terminar al menos 31 de las 32 tarjetas.
2. Juan Manuel toma las 5 tarjetas de DevOps (#28, #30, #73, #67 y #29), Cristian las de despliegue (#24, #22, #25, #27, #26 y #20) y Divis las de UI/UX (16 tarjetas) más el #31. El #12 es de todos.
3. Cristian deja para la segunda semana el #57, el #58 y el #64.
4. El #43 (Docker) ya está cerrado y no entra en el sprint.
5. El #31 entra con 4 puntos, pendiente de la confirmación del PO.
6. [Se mantiene el acuerdo del Sprint 2: la Daily es a las 9:00 p. m. y asiste todo el equipo.]

## Cambios al Sprint Backlog durante el sprint

Esto se llena después de la reunión y sin borrar lo anterior: fecha, qué cambió, quién lo aprobó y por qué.

| Fecha | Cambio (agregar, quitar o modificar) | Issue | Aprobado por | Motivo |
|---|---|---|---|---|
| | | | | |