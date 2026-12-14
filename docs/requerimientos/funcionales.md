# Requerimientos funcionales (línea base)

Vienen del documento funcional de Desarrollo de Software I (metodología ICONIX), sección 2.2 (`docs/legacy/Documento_Funcional_ICONIX.pdf`). Los requerimientos nuevos siguen la numeración desde el RF-25 y entran como Issue con la plantilla.

En la columna Estado anotamos si el requerimiento ya está hecho en `main`: "Sí" cuando la operación principal existe en el código y "Parcial" cuando falta algo, con la explicación.

| ID | Módulo | Descripción | Estado |
|---|---|---|---|
| RF-01 | Vitrina | El sistema debe permitir a cualquier visitante consultar el catálogo de locales y productos sin necesidad de registro. | Sí |
| RF-02 | Autenticación | El sistema debe permitir el registro de nuevos usuarios con nombre de usuario, correo electrónico y contraseña. | Sí |
| RF-03 | Autenticación | El sistema debe autenticar usuarios mediante correo electrónico y contraseña, asignando rol y permisos según el tipo de cuenta (visitante, comprador, vendedor, administrador). | Sí. La cuenta de administrador de una instalación nueva se crea con `scripts/crear-admin.php` (#17) |
| RF-04 | Autenticación | El sistema debe permitir restablecer la contraseña mediante un correo de recuperación enviado al email registrado. | Sí: token de un solo uso que vence a los 60 min; el envío es por SMTP (`includes/smtp.php`) con los datos de una cuenta de correo en `config.local.php` o en variables de entorno, o por `mail()` si el servidor lo tiene configurado. Si el correo no se puede enviar se avisa y el enlace no se muestra en pantalla |. Si el envío falla, solo un correo registrado ve el aviso de error (decisión del Issue #11, por confirmar con el PO)|
| RF-05 | Locales | El sistema debe permitir al vendedor crear un local con nombre, categoría, descripción, número de local en la galería, teléfono/WhatsApp, correo de contacto y horario de atención. | Sí |
| RF-06 | Locales | El sistema debe permitir al vendedor modificar la información de su local en cualquier momento. | Sí |
| RF-07 | Locales | El sistema debe permitir al administrador o dueño desactivar (eliminar lógicamente) un local de la plataforma. | Sí |
| RF-08 | Locales | El sistema debe permitir buscar locales por nombre, categoría o palabra clave. | Sí |
| RF-09 | Locales | El sistema debe permitir ver el detalle de un local con su información completa, horarios y catálogo de productos. | Sí |
| RF-10 | Catálogo | El sistema debe permitir al vendedor agregar productos a su catálogo con nombre, categoría, precio, tallas disponibles, descripción, foto y sección. | Sí: la foto se puede subir como archivo (se guarda reducida a 1200 px, #68) o como enlace |
| RF-11 | Catálogo | El sistema debe permitir al vendedor modificar los datos de un producto existente. | Sí |
| RF-12 | Catálogo | El sistema debe permitir al vendedor eliminar (desactivar) un producto de su catálogo. | Sí |
| RF-13 | Catálogo | El sistema debe permitir al vendedor cambiar el estado de un producto entre "disponible" y "agotado". Cuando un producto está agotado, debe ocultarse automáticamente de los resultados de búsqueda activos. | Sí: permite cambiar el estado del producto y la búsqueda por nombre muestra únicamente productos disponibles; los agotados no aparecen en los resultados |
| RF-14 | Favoritos | El sistema debe permitir al usuario registrado agregar locales o productos a su lista de favoritos. | Sí: se pueden marcar locales y productos; sin sesión pide iniciar sesión |
| RF-15 | Favoritos | El sistema debe permitir al usuario registrado eliminar elementos de su lista de favoritos. | Sí |
| RF-16 | Favoritos | El sistema debe permitir al usuario registrado consultar su lista de favoritos. | Sí |
| RF-17 | Notificaciones | El sistema debe enviar notificaciones a los usuarios sobre nuevos productos en locales favoritos, respuestas a consultas y novedades de la plataforma. | Parcial: se avisan los productos nuevos en locales favoritos (#33); faltan los avisos de respuestas a consultas y de novedades de la plataforma (#135) |
| RF-18 | Notificaciones | El sistema debe permitir al usuario registrado consultar, marcar como leída y eliminar notificaciones. | Parcial: se pueden consultar y marcar como leídas, pero no eliminar |
| RF-19 | Configuración | El sistema debe permitir al usuario registrado modificar su perfil, cambiar su contraseña, configurar preferencias de notificaciones y ajustar opciones de privacidad. | Sí: las preferencias se guardan en la base de datos y se mantienen después de cerrar sesión |
| RF-20 | Administración | El sistema debe permitir al administrador gestionar usuarios (activar, suspender, eliminar). | Parcial: se puede activar y desactivar; faltan suspender y eliminar y cerrar la sesión abierta del usuario desactivado |
| RF-21 | Administración | El sistema debe permitir al administrador moderar locales y productos (aprobar, reportar, desactivar). | Parcial: se aprueban, rechazan, pausan y reactivan locales y se desactivan productos; falta reportar. La aprobación de productos está en RF-22 |
| RF-22 | Administración | El sistema debe permitir al administrador configurar parámetros generales de la plataforma como registro abierto, modo mantenimiento y aprobación manual de locales o productos. | Sí: la pantalla guarda nombre, modo mantenimiento, registro abierto y aprobación manual en la tabla `configuracion` (`admin/configurarPlataforma.php`). El registro abierto o cerrado se aplica en el registro de cuentas (Issue #7). El modo mantenimiento (`includes/mantenimiento.php`), la aprobación manual de locales (`local/crearLocal.php`) y el nombre del sitio (encabezado, título, pie y correo de recuperación) se aplican desde el Issue #41. Falta la aprobación manual de productos: no tienen estado "pendiente" y requiere cambiar la base de datos |
| RF-23 | Ayudas | El sistema debe ofrecer una sección de ayuda con preguntas frecuentes y guías de uso diferenciadas por rol. | Parcial: hay preguntas frecuentes, pero todos los roles ven las mismas y no hay guías de uso por rol |
| RF-24 | Ayudas | El sistema debe permitir a cualquier usuario enviar un formulario de contacto/PQR que genere un correo al equipo de Galezarzal. | Parcial (#35): el mensaje se guarda en la BD, el administrador lo lista (`admin/mensajesContacto.php`) y `includes/correo.php` lo manda por correo al equipo (`CORREO_EQUIPO`). Si el servidor no puede enviarlo, el mensaje se guarda igual y el error queda en `logs/errores.log`. El correo sale con `mail()` y no usa el SMTP configurado (#134) |

El estado lo sacamos leyendo el código (buscamos las consultas y los formularios de cada requerimiento), no corriendo la aplicación. Cuando escribamos el Gherkin de cada uno lo vamos a confirmar probando.
