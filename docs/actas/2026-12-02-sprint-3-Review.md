# Acta de Sprint Review, Sprint 3

Acá comparamos lo que nos comprometimos a hacer en el acta de Sprint Planning con lo que realmente se entregó.

| | |
|---|---|
| **Sprint** | 3 (se revisa lo entregado en el Sprint 2) |
| **Fecha y hora** | 2026-12-03, de 22:00 a 23:00 (reunión conjunta: Sprint Review, Retrospectiva y Sprint Planning del Sprint 3) |
| **Scrum Master y Product Owner** | Cristian Felipe Arango Gómez (Scrum Master), Michael Calderón (Product Owner) |
| **Asistentes** | Cristian Felipe Arango Gómez, Divis Smith Ramírez, Juan Manuel Cardona Patiño y Michael Calderón. Faltó: Ninguno. |

## Sprint Goal

Dejar el marketplace listo para publicarse: que los locales se puedan moderar y aprobar, que los productos se creen con precios normales en COP, que las notificaciones se generen, que la configuración de la plataforma se aplique y que los mensajes de contacto lleguen por correo.

**¿Se cumplió?** En parte. Se entregaron 12 de los 13 issues comprometidos. Los productos se crean con precios normales (#32), las notificaciones se generan (#33), la configuración de la plataforma se aplica (#41) y los mensajes de contacto llegan por correo (#35). Además se dejó la base para publicar: credenciales fuera del código (#18), sesiones más seguras (#19), base de datos lista para producción (#17), compatibilidad con Linux (#16) y entorno con Docker (#43). Lo único que falta es la moderación de locales (#31): el PR se entregó, pero sigue a la espera de la aceptación del PO.

## Sprint Backlog: comprometido contra entregado

| Issue | Título | Estado final | Cumple el DoD | Observaciones |
|---|---|---|---|---|
| #31 | Moderar locales: los pendientes no aparecen ni se aprueban | En revisión (pendiente del PO) | No | PR abierto sin respuesta del PO. Se solapa con el #41 en `admin/moderarLocales.php` y eso se notó después de abrir el PR. [PR #__] |
| #32 | El formulario rechaza precios como 45000 | Done | Sí | El PR esperó la revisión de un Code Owner desde el 2026-11-27. [PR #__] |
| #18 | Credenciales de la BD fuera del código | Done | Sí | El PR esperó revisión desde el 2026-11-27 y se demoró en fusionarse; eso bloqueó el #43. [PR #__] |
| #33 | Las notificaciones nunca se generan | Done | Sí | [PR #__] |
| #19 | Sesiones más seguras | Done | Sí | [PR #__] |
| #41 | Aplicar modo mantenimiento, aprobación manual y nombre del sitio | Done | Sí | Con este issue terminó la épica #3. [PR #__] |
| #17 | Base de datos lista para producción | Done | Sí | [PR #__] |
| #16 | Que funcione en servidores Linux | Done | Sí | [PR #__] |
| #11 | Configurar el correo para recuperar la contraseña | Done | Sí | [PR #__] |
| #35 | Enviar por correo los mensajes de contacto | Done | Sí | [PR #__] |
| #43 | Entorno de desarrollo con Docker | Done | Sí | Estuvo bloqueado desde el 2026-11-26 porque dependía del #18, y se terminó dentro del sprint. [PR #__] |
| #9 | Buscar productos y ocultar los agotados | Done | Sí | [PR #__] |
| #10 | Rutas que no dependan de la carpeta de instalación | Done | Sí | [PR #__] |

**Story points comprometidos:** 70
**Story points terminados** (esta es la velocidad que se usa para la capacidad del próximo Planning): 66

## Avance hacia el Product Goal

Con este sprint ya funcionan las notificaciones (#33), la configuración de la plataforma aplicada de verdad (#41) y el contacto por correo (#35), y las épicas #3 y #4 se cerraron el 2026-11-23. Falta aprobar la moderación de locales (#31) y publicar el sitio en línea (épica #5: HTTPS, despliegue automático y copias de seguridad), que es lo que sigue en el Sprint 3.

## Demostración

[Enlace al release o al PR]. Pasos propuestos a partir de los títulos de los issues; confírmalos o cámbialos:

- **Precios (#32):** crear un producto con precio 45000 y comprobar que se guarda.
- **Notificaciones (#33):** hacer una acción que genere una notificación y verla en la lista.
- **Configuración (#41):** como administrador, activar el modo mantenimiento y comprobar que el sitio lo muestra.
- **Contacto (#35):** enviar un mensaje desde Ayuda y comprobar que llega por correo.
- **Recuperar contraseña (#11):** pedir el restablecimiento y comprobar que llega el correo.
- **Búsqueda (#9):** buscar un producto y comprobar que no salen los agotados.

## Retroalimentación

Qué mejorar para el próximo sprint:

- Que el PO responda a tiempo los PR que le tocan (el #31 quedó abierto sin respuesta).
- Revisar los PR a tiempo, abrirlos antes del último día del sprint y traer `main` antes de abrirlos (detalle en el acta de Retrospectiva).

Compromisos:

- Los compromisos del equipo para el Sprint 3 están en el acta de Retrospectiva de esta misma reunión.

## Cambios al Product Backlog después de la review

El #31 se queda en el Product Backlog hasta que el PO lo acepte. Los issues del Sprint 3 (#12, #20 al #30 y #51 al #73) pasan al Sprint Backlog del nuevo sprint.

## Cambios de diseño en el sprint

- [x] Hubo cambios de diseño y los diagramas y la documentación quedaron actualizados: [PR #__ y qué cambió].
- [ ] No hubo cambios de diseño.