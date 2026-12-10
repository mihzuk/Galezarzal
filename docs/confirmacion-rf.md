# Confirmación de los requerimientos funcionales (#12)

Aquí se anota, por cada RF, si funciona en la aplicación en ejecución según sus escenarios Gherkin. Cada fallo tiene su Issue. El #12 se divide por bloques: cada quien agrega su bloque a esta tabla.

| RF | Qué pide | Escenarios | Resultado | Issue por fallo | Probado por | Fecha |
|---|---|---|---|---|---|---|
| RF-05 | Crear un local | `locales.feature` (3) | Funciona, con un faltante: no se puede registrar el correo de contacto | #111 | Cristian | 2026-12-10 |
| RF-06 | Modificar el local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-07 | Desactivar un local | `locales.feature` (4) | Funciona, con un fallo: el dueño puede volver a publicar un local que el administrador desactivó o que está en revisión | #110 | Cristian | 2026-12-10 |
| RF-09 | Detalle de un local | `locales.feature` (2) | Funciona | — | Cristian | 2026-12-10 |
| RF-12 | Eliminar un producto | `catalogo-eliminar-producto.feature` (2) | Funciona | — | Cristian | 2026-12-10 |

## Cómo se probó (bloque Locales y Catálogo)

- PHP 8.3 con su servidor integrado y MariaDB, con la base limpia de `database/01_esquema.sql`, `02_datos_referencia.sql` y `03_datos_demo.sql`.
- Cuentas: un administrador creado con `scripts/crear-admin.php`, dos vendedores de los datos demo (`mujer@example.com` y `hombre@example.com`, con contraseña de prueba puesta solo en esa base local) y un usuario nuevo registrado desde la página.
- Cada escenario se recorrió con peticiones HTTP reales (inicio de sesión, token CSRF y formularios), y se revisó el resultado en la página y en la base.
- 13 escenarios: 11 aprobados y 2 fallidos (#110 y #111).
