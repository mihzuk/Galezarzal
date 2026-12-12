# Confirmación de los requerimientos funcionales (#12)

Aquí se anota, por cada RF, si funciona en la aplicación en ejecución según sus escenarios Gherkin. Cada fallo tiene su Issue. El #12 se divide por bloques: cada quien agrega su bloque a esta tabla.

| RF | Qué pide | Escenarios | Resultado | Issue por fallo | Probado por | Fecha |
|---|---|---|---|---|---|---|
| RF-05 | Crear un local | `locales.feature` (3) | Funciona, con un faltante: no se puede registrar el correo de contacto | #111 | Cristian | 2026-12-10 |
| RF-06 | Modificar el local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-07 | Desactivar un local | `locales.feature` (4) | Funciona, con un fallo: el dueño puede volver a publicar un local que el administrador desactivó o que está en revisión | #110 | Cristian | 2026-12-10 |
| RF-09 | Detalle de un local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-12 | Eliminar un producto | `catalogo-eliminar-producto.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-15 | Quitar favoritos | `favoritos-consultar-quitar.feature` (4) | Funciona | — | Divis | 2026-12-12 |
| RF-16 | Consultar favoritos | `favoritos-consultar-quitar.feature` (4) | Funciona | — | Divis | 2026-12-12 |
| RF-18 | Consultar, marcar como leída y eliminar notificaciones | `notificaciones-bandeja.feature` (7) | Consultar y marcar como leída funcionan; falta eliminar | Pendiente | Divis | 2026-12-12 |
| RF-20 | Gestionar usuarios (activar, suspender, eliminar) | `administracion.feature` (8) | Activar y desactivar funcionan; faltan suspender y eliminar, y un usuario desactivado conserva la sesión que tenía abierta | Pendiente | Divis | 2026-12-12 |
| RF-21 | Moderar locales y productos (aprobar, reportar, desactivar) | `administracion.feature` (7) | Aprobar, rechazar, pausar y reactivar locales y desactivar productos funcionan; falta reportar. La aprobación de productos ya está anotada en RF-22 | Pendiente | Divis | 2026-12-12 |
| RF-23 | Ayuda con preguntas frecuentes y guías por rol | `ayuda.feature` (5) | Las preguntas frecuentes funcionan; no hay guías por rol (todos ven las mismas 8 preguntas) | Pendiente | Divis | 2026-12-12 |

## Cómo se probó (bloque Locales y Catálogo)

- PHP 8.3 con su servidor integrado y MariaDB, con la base limpia de `database/01_esquema.sql`, `02_datos_referencia.sql` y `03_datos_demo.sql`.
- Cuentas: un administrador creado con `scripts/crear-admin.php`, dos vendedores de los datos demo (`mujer@example.com` y `hombre@example.com`, con contraseña de prueba puesta solo en esa base local) y un usuario nuevo registrado desde la página.
- Cada escenario se recorrió con peticiones HTTP reales (inicio de sesión, token CSRF y formularios), y se revisó el resultado en la página y en la base.
- 13 escenarios: 11 aprobados y 2 fallidos (#110 y #111).

## Cómo se probó (bloque Favoritos, Notificaciones, Administración y Ayudas)

- PHP 8.3 con su servidor integrado y MariaDB, con la base limpia de `database/01_esquema.sql`, `02_datos_referencia.sql`, `03_datos_demo.sql` y la migración de `database/migraciones/`.
- Cuentas: un administrador creado con `scripts/crear-admin.php`, una vendedora de los datos demo (`mujer@example.com`, con contraseña de prueba puesta solo en esa base local) y una compradora nueva registrada desde la página.
- Las notificaciones de prueba se insertaron directo en la tabla `notificacion`, porque todavía ningún proceso las genera (RF-17).
- Cada escenario se recorrió con peticiones HTTP reales (inicio de sesión, token CSRF y formularios), y se revisó el resultado en la página y en la base.
- 35 escenarios: 27 aprobados y 8 fallidos.
