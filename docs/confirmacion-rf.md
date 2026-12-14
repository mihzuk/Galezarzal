# Confirmación de los requerimientos funcionales (#12)

Aquí se anota, por cada RF, si funciona en la aplicación en ejecución según sus escenarios Gherkin. Cada fallo tiene su Issue. El #12 se divide por bloques: cada quien agrega su bloque a esta tabla.

| RF | Qué pide | Escenarios | Resultado | Issue por fallo | Probado por | Fecha |
|---|---|---|---|---|---|---|
| RF-01 | Consultar locales y productos sin registro | `vitrina.feature` (4) e `inicio.feature` (3) | Funciona | — | Cristian | 2026-12-14 |
| RF-02 | Registro de usuarios | `autenticacion.feature` (2) | Funciona | — | Cristian | 2026-12-14 |
| RF-03 | Iniciar sesión con rol y permisos | `autenticacion.feature` (2) y `roles-permisos.feature` (4) | Funciona | — | Cristian | 2026-12-14 |
| RF-04 | Restablecer la contraseña por correo | `autenticacion.feature` (2) y `restablecer-contrasena.feature` (4) | Funciona | — | Cristian | 2026-12-14 |
| RF-05 | Crear un local | `locales.feature` (3) | Funciona, con un faltante: no se puede registrar el correo de contacto | #111 | Cristian | 2026-12-10 |
| RF-06 | Modificar el local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-07 | Desactivar un local | `locales.feature` (4) | Funciona, con un fallo: el dueño puede volver a publicar un local que el administrador desactivó o que está en revisión | #110 | Cristian | 2026-12-10 |
| RF-08 | Buscar locales por nombre, categoría o palabra clave | `buscar-locales.feature` (6) | Funciona, con un fallo: en el filtro por categoría sale un local aunque todos sus productos de esa categoría estén eliminados | Pendiente | Divis | 2026-12-13 |
| RF-09 | Detalle de un local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-10 | Agregar productos | `catalogo-agregar-modificar-producto.feature` (9) | Funciona, con un fallo: al guardar, «Mi local» no muestra el mensaje «Producto … agregado correctamente.» (tampoco el de «Producto eliminado.»: ninguna página de vendedor muestra los mensajes de `flash()`) | Pendiente | Divis | 2026-12-13 |
| RF-11 | Modificar productos | `catalogo-agregar-modificar-producto.feature` (3) | Funciona | — | Divis | 2026-12-13 |
| RF-12 | Eliminar un producto | `catalogo-eliminar-producto.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-13 | Cambiar el producto entre disponible y agotado | `catalogo-estado-producto.feature` (4) y `busqueda-productos.feature` (3) | Funciona | — | Divis | 2026-12-13 |
| RF-14 | Agregar locales y productos a favoritos | `favoritos-productos.feature` (2) | Funciona | — | Cristian | 2026-12-14 |
| RF-15 | Quitar favoritos | `favoritos-consultar-quitar.feature` (4) | Funciona | — | Divis | 2026-12-12 |
| RF-16 | Consultar favoritos | `favoritos-consultar-quitar.feature` (4) | Funciona | — | Divis | 2026-12-12 |
| RF-17 | Notificaciones de productos nuevos, respuestas y novedades | `notificaciones.feature` (2) | Los avisos de productos nuevos en locales favoritos funcionan; no hay avisos de respuestas a consultas ni de novedades de la plataforma | #135 | Cristian | 2026-12-14 |
| RF-18 | Consultar, marcar como leída y eliminar notificaciones | `notificaciones-bandeja.feature` (7) | Consultar y marcar como leída funcionan; falta eliminar | Pendiente | Divis | 2026-12-12 |
| RF-19 | Perfil, contraseña y preferencias | `perfil-cuenta.feature` (4) y `preferencias-usuario.feature` (4) | Funciona | — | Cristian | 2026-12-14 |
| RF-20 | Gestionar usuarios (activar, suspender, eliminar) | `administracion.feature` (8) | Activar y desactivar funcionan; faltan suspender y eliminar, y un usuario desactivado conserva la sesión que tenía abierta | Pendiente | Divis | 2026-12-12 |
| RF-21 | Moderar locales y productos (aprobar, reportar, desactivar) | `administracion.feature` (7) | Aprobar, rechazar, pausar y reactivar locales y desactivar productos funcionan; falta reportar. La aprobación de productos ya está anotada en RF-22 | Pendiente | Divis | 2026-12-12 |
| RF-22 | Configuración de la plataforma | `configuracion-plataforma.feature` (7) | Funciona | — | Cristian | 2026-12-14 |
| RF-23 | Ayuda con preguntas frecuentes y guías por rol | `ayuda.feature` (5) | Las preguntas frecuentes funcionan; no hay guías por rol (todos ven las mismas 8 preguntas) | Pendiente | Divis | 2026-12-12 |
| RF-24 | Formulario de contacto con correo al equipo | `correo-contacto.feature` (2) | El mensaje se guarda y aparece en el panel; con SMTP configurado el correo al equipo no sale, porque usa `mail()` | #134 | Cristian | 2026-12-14 |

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

## Cómo se probó (bloque Catálogo y Búsqueda)

- PHP 8.3 con su servidor integrado y MariaDB, con la base limpia de `database/01_esquema.sql`, `02_datos_referencia.sql`, `03_datos_demo.sql` y la migración de `database/migraciones/`.
- Cuentas: dos vendedores de los datos demo (`mujer@example.com` y `hombre@example.com`, con contraseña de prueba puesta solo en esa base local) y una compradora creada en esa base.
- Para los escenarios de local en revisión, local desactivado, productos eliminados y WhatsApp se cambió el dato directo en la tabla (`local.estado`, `producto.estado`, `local.urlWhatsapp`), porque los datos demo no traen esos casos.
- Cada escenario se recorrió con peticiones HTTP reales (inicio de sesión, token CSRF y formularios, sin subir archivo de foto), y se revisó el resultado en la página y en la base.
- 22 escenarios nuevos: 20 aprobados y 2 fallidos. También se repitieron los 3 de `busqueda-productos.feature` (#9) y los 3 pasan.
- Observaciones que no son fallos del RF, para refinamiento:
  - El buscador de «Locales» dice «Buscar locales, productos o categorías…», pero busca solo en el nombre y la descripción del local: «Tenis» no encuentra a «Paso Urbano». Los productos se buscan en «Productos».
  - Si al editar un producto llega un estado que no está en la lista (formulario manipulado), se guarda como «disponible» aunque estuviera agotado.

## Cómo se probó (bloque Vitrina, Cuentas y Configuración)

- PHP 8.3 con su servidor integrado y MariaDB, con la base limpia de `database/01_esquema.sql`, `02_datos_referencia.sql`, `03_datos_demo.sql` y la migración de `database/migraciones/`.
- Dos servidores con la misma base: uno con SMTP hacia un servidor de correo de prueba local (que guarda los mensajes sin enviarlos) y otro sin correo configurado, para los escenarios en que el correo no se puede enviar.
- Cuentas: un administrador creado con `scripts/crear-admin.php`, vendedores de los datos demo (con contraseña de prueba puesta solo en esa base local) y compradores nuevos registrados desde la página.
- Para el local desactivado, el sitio sin locales, la cuenta suspendida y el enlace vencido se cambió el dato directo en la tabla (`local.estado`, `usuario.estado`, `tokenrecuperacion.fechaExpira`).
- Cada escenario se recorrió con peticiones HTTP reales (inicio de sesión, token CSRF y formularios), y se revisó el resultado en la página, en la base y en los correos recibidos.
- 42 escenarios: 41 aprobados y 1 fallido (#134). El faltante de RF-17 (#135) no tiene escenario fallido porque los escenarios actuales solo cubren los productos nuevos.
