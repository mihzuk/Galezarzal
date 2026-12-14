# Matriz de pruebas Gherkin

Historias relacionadas: #30, #28 y #37.

Todos los escenarios afectados deben comprobarse y documentarse en el PR.

| ID | Archivo Gherkin | Escenario | Clasificación | Cobertura automática |
|---|---|---|---|---|
| G-001 | autenticacion.feature | Registro exitoso | Automatizable | Parcial: PHPUnit testValidarDatosRegistro |
| G-002 | autenticacion.feature | Registro con correo ya usado | Automatizable | Sin cobertura directa identificada |
| G-003 | autenticacion.feature | Inicio de sesión exitoso | Automatizable | Sin cobertura directa identificada |
| G-004 | autenticacion.feature | Inicio de sesión con contraseña incorrecta | Automatizable | Sin cobertura directa identificada |
| G-005 | autenticacion.feature | Recuperar la contraseña con un correo registrado | Automatizable | Sin cobertura directa identificada |
| G-006 | autenticacion.feature | El servidor no puede enviar el correo | Automatizable | Sin cobertura directa identificada |
| G-007 | base-datos-produccion.feature | Instalar una base limpia | Automatizable | Sin cobertura directa identificada |
| G-008 | base-datos-produccion.feature | Crear el primer administrador | Automatizable | Sin cobertura directa identificada |
| G-009 | base-datos-produccion.feature | La aplicación no necesita root | Automatizable | Sin cobertura directa identificada |
| G-010 | busqueda-productos.feature | Buscar un producto disponible | Automatizable | Sin cobertura directa identificada |
| G-011 | busqueda-productos.feature | Un producto agotado no aparece | Automatizable | Sin cobertura directa identificada |
| G-012 | busqueda-productos.feature | Búsqueda sin resultados | Automatizable | Sin cobertura directa identificada |
| G-013 | compatibilidad-linux.feature | Entrar a un local en un servidor Linux | Automatizable | Parcial: humo verLocal.php |
| G-014 | compatibilidad-linux.feature | Consultas a la base sin lower_case_table_names | Automatizable | Sin cobertura directa identificada |
| G-015 | configuracion-plataforma.feature | Guardar la configuración | Automatizable | Sin cobertura directa identificada |
| G-016 | configuracion-plataforma.feature | Registro abierto desactivado | Automatizable | Sin cobertura directa identificada |
| G-017 | configuracion-plataforma.feature | Modo mantenimiento activado | Automatizable | Sin cobertura directa identificada |
| G-018 | configuracion-plataforma.feature | El administrador entra durante el mantenimiento | Automatizable | Sin cobertura directa identificada |
| G-019 | configuracion-plataforma.feature | Aprobación manual desactivada | Automatizable | Sin cobertura directa identificada |
| G-020 | configuracion-plataforma.feature | Aprobación manual activada | Automatizable | Sin cobertura directa identificada |
| G-021 | configuracion-plataforma.feature | Cambiar el nombre del sitio | Automatizable | Sin cobertura directa identificada |
| G-022 | correo-contacto.feature | Un usuario envía un mensaje de contacto | Automatizable | Sin cobertura directa identificada |
| G-023 | correo-contacto.feature | El servidor no puede enviar el correo | Automatizable | Sin cobertura directa identificada |
| G-024 | credenciales-bd.feature | Usar otras credenciales en el servidor | Automatizable | Sin cobertura directa identificada |
| G-025 | credenciales-bd.feature | Las credenciales son incorrectas | Automatizable | Sin cobertura directa identificada |
| G-026 | entorno-docker.feature | Inicialización automática del entorno Docker | Automatizable | Parcial: arranque Docker y pruebas de humo |
| G-027 | entorno-docker.feature | Persistencia de las cuentas de usuario | Automatizable | Sin cobertura directa identificada |
| G-028 | entorno-docker.feature | Protección de las credenciales de la base de datos | Automatizable | Sin cobertura directa identificada |
| G-029 | entorno-docker.feature | Compatibilidad con la instalación tradicional de XAMPP | Automatizable | Sin cobertura directa identificada |
| G-030 | favoritos-productos.feature | Marcar un producto como favorito | Automatizable | Sin cobertura directa identificada |
| G-031 | favoritos-productos.feature | Visitante sin sesión | Automatizable | Sin cobertura directa identificada |
| G-032 | notificaciones.feature | Producto nuevo en un local favorito | Automatizable | Sin cobertura directa identificada |
| G-033 | notificaciones.feature | Local que no es favorito | Automatizable | Sin cobertura directa identificada |
| G-034 | precio-producto.feature | Guardar un precio cerrado | Automatizable | Parcial: PHPUnit testValidarPrecio y testParsearPrecio |
| G-035 | precio-producto.feature | Precio no válido | Automatizable | Parcial: PHPUnit testValidarPrecio y testValidarDatosProducto |
| G-036 | preferencias-usuario.feature | Guardar preferencias de notificaciones | Automatizable | Sin cobertura directa identificada |
| G-037 | preferencias-usuario.feature | Guardar preferencias de privacidad | Automatizable | Sin cobertura directa identificada |
| G-038 | preferencias-usuario.feature | Conservar preferencias después de cerrar sesión | Automatizable | Sin cobertura directa identificada |
| G-039 | preferencias-usuario.feature | Acceder a preferencias sin iniciar sesión | Automatizable | Sin cobertura directa identificada |
| G-040 | rutas-configurables.feature | Instalada en una carpeta con otro nombre | Automatizable | Sin cobertura directa identificada |
| G-041 | rutas-configurables.feature | La dirección base se cambia en un solo lugar | Automatizable | Sin cobertura directa identificada |
| G-042 | sesiones-seguras.feature | Iniciar sesión renueva el identificador de sesión | Automatizable | Sin cobertura directa identificada |
| G-043 | sesiones-seguras.feature | Cookie de sesión por HTTPS | Automatizable | Sin cobertura directa identificada |
| G-044 | sesiones-seguras.feature | Trabajo en local sin HTTPS | Automatizable | Sin cobertura directa identificada |
| G-045 | copias-de-seguridad.feature | Hacer una copia de seguridad | Automatizable | Sin cobertura directa identificada |
| G-046 | copias-de-seguridad.feature | Se conservan solo las últimas 4 copias | Automatizable | Sin cobertura directa identificada |
| G-047 | copias-de-seguridad.feature | La copia no se guarda dentro del repositorio | Automatizable | Sin cobertura directa identificada |
| G-048 | copias-de-seguridad.feature | Probar la restauración en una base vacía | Automatizable | Sin cobertura directa identificada |
| G-049 | copias-de-seguridad.feature | Una copia dañada no se acepta | Automatizable | Sin cobertura directa identificada |
| G-050 | copias-de-seguridad.feature | No se pisa una base con datos sin confirmación | Automatizable | Sin cobertura directa identificada |
| G-051 | inicio.feature | Buscar desde el inicio | Automatizable | Sin cobertura directa identificada |
| G-052 | inicio.feature | Cifras reales | Automatizable | Sin cobertura directa identificada |
| G-053 | inicio.feature | Sitio sin locales todavía | Automatizable | Sin cobertura directa identificada |
| G-054 | textos-del-sitio.feature | Botones consistentes | Automatizable | Sin cobertura directa identificada |
| G-055 | textos-del-sitio.feature | Búsqueda sin resultados | Automatizable | Sin cobertura directa identificada |
| G-056 | textos-del-sitio.feature | Guardar un local o un producto | Automatizable | Sin cobertura directa identificada |
| G-057 | textos-del-sitio.feature | Contactar al vendedor | Automatizable | Sin cobertura directa identificada |
| G-058 | textos-del-sitio.feature | Lista de favoritos vacía | Automatizable | Sin cobertura directa identificada |
| G-059 | textos-del-sitio.feature | Título de la pantalla de entrada | Automatizable | Sin cobertura directa identificada |
| G-060 | errores-y-registros.feature | Error inesperado | Automatizable | Sin cobertura directa identificada |
| G-061 | errores-y-registros.feature | Registro inaccesible desde la web | Automatizable | Sin cobertura directa identificada |
| G-062 | errores-y-registros.feature | Los avisos de PHP no se muestran | Automatizable | Sin cobertura directa identificada |
| G-063 | errores-y-registros.feature | La página no queda a medias | Automatizable | Sin cobertura directa identificada |
| G-064 | errores-y-registros.feature | El registro no guarda datos de la consulta | Automatizable | Sin cobertura directa identificada |
| G-065 | mantenimiento-automatico.feature | Una dependencia queda desactualizada | Automatizable | Sin cobertura directa identificada |
| G-066 | mantenimiento-automatico.feature | Ver el estado desde el README | Automatizable | Sin cobertura directa identificada |
| G-067 | mantenimiento-automatico.feature | Publicar la versión final | Automatizable | Sin cobertura directa identificada |
| G-068 | datos-demo.feature | Instalación limpia con datos de demostración | Automatizable | Sin cobertura directa identificada |
| G-069 | datos-demo.feature | Comprador sin favoritos | Automatizable | Sin cobertura directa identificada |
| G-070 | datos-demo.feature | Usuario sin notificaciones | Automatizable | Sin cobertura directa identificada |
| G-071 | datos-demo.feature | Local ficticio sin WhatsApp | Automatizable | Sin cobertura directa identificada |
| G-072 | despliegue-continuo.feature | Fusionar con pruebas en verde | Automatizable | Sin cobertura directa identificada |
| G-073 | despliegue-continuo.feature | Pruebas en rojo | Automatizable | Sin cobertura directa identificada |
| G-074 | demostracion-publicada.feature | Abrir la demostración desde internet | Solo manual | Sin cobertura directa identificada |
| G-075 | demostracion-publicada.feature | Entrar por HTTP | Automatizable | Sin cobertura directa identificada |
| G-076 | demostracion-publicada.feature | La demostración no usa datos reales | Automatizable | Sin cobertura directa identificada |
| G-077 | demostracion-publicada.feature | Los datos sobreviven a una nueva publicación | Automatizable | Sin cobertura directa identificada |
| G-078 | demostracion-publicada.feature | Chequeo de salud | Automatizable | Sin cobertura directa identificada |
| G-079 | demostracion-publicada.feature | La base de datos no responde | Automatizable | Sin cobertura directa identificada |
| G-080 | locales.feature | Crear un local con sus datos | Automatizable | Sin cobertura directa identificada |
| G-081 | locales.feature | WhatsApp no válido al crear el local | Automatizable | Sin cobertura directa identificada |
| G-082 | locales.feature | Correo de contacto del local | Automatizable | Sin cobertura directa identificada |
| G-083 | locales.feature | Modificar la información del local | Automatizable | Sin cobertura directa identificada |
| G-084 | locales.feature | Dejar el nombre del local vacío | Automatizable | Sin cobertura directa identificada |
| G-085 | locales.feature | El administrador desactiva un local | Automatizable | Sin cobertura directa identificada |
| G-086 | locales.feature | El dueño oculta su local | Automatizable | Sin cobertura directa identificada |
| G-087 | locales.feature | Un vendedor intenta usar la moderación | Automatizable | Sin cobertura directa identificada |
| G-088 | locales.feature | El dueño no puede reactivar un local que desactivó el administrador | Automatizable | Sin cobertura directa identificada |
| G-089 | locales.feature | Ver el detalle de un local | Automatizable | Sin cobertura directa identificada |
| G-090 | locales.feature | Abrir un local que no existe | Automatizable | Sin cobertura directa identificada |
| G-091 | catalogo-eliminar-producto.feature | Eliminar (desactivar) un producto | Automatizable | Sin cobertura directa identificada |
| G-092 | catalogo-eliminar-producto.feature | Eliminar un producto de otro local | Automatizable | Sin cobertura directa identificada |
| G-093 | sistema-diseno.feature | Sin estilos sueltos | Automatizable | Parcial: ImagenesTest::testSinEstiloNoEscribeAtributoStyle |
| G-094 | sistema-diseno.feature | Misma estructura con la paleta «Coral y durazno» | Manual (comparación de capturas) | Sin cobertura directa identificada |
| G-095 | sistema-diseno.feature | Animaciones con «reducir movimiento» | Automatizable | Sin cobertura directa identificada |
| G-096 | sistema-diseno.feature | Latido al guardar en favoritos | Automatizable | Sin cobertura directa identificada |
| G-097 | sistema-diseno.feature | Cerrar un aviso | Automatizable | Sin cobertura directa identificada |
| G-098 | sistema-diseno.feature | Contraste de la paleta | Automatizable | Sin cobertura directa identificada |
| G-099 | guia-despliegue.feature | Desplegar siguiendo la guía | Manual (seguir la guía) | Sin cobertura directa identificada |
| G-100 | guia-despliegue.feature | Volver a la versión anterior | Manual (reversa en Render) | Sin cobertura directa identificada |
| G-101 | guia-despliegue.feature | Ensayo de la reversa antes de la presentación | Manual (registro en la guía) | Sin cobertura directa identificada |
| G-102 | correo-del-local.feature | Registrar el correo de contacto | Manual (asistente y página del local) | Parcial: ValidacionesTest::testCorreoDeContactoDelLocal |
| G-103 | correo-del-local.feature | Correo de contacto no válido | Automatizable | ValidacionesTest::testCorreoDeContactoDelLocal |
| G-104 | correo-del-local.feature | Cambiar el correo desde la configuración | Manual (Información del local) | Parcial: ValidacionesTest::testCorreoDeContactoDelLocal |
| G-105 | vitrina.feature | Ver los locales sin cuenta | Automatizable | Sin cobertura directa identificada |
| G-106 | vitrina.feature | Ver los productos sin cuenta | Automatizable | Sin cobertura directa identificada |
| G-107 | vitrina.feature | Ver el detalle de un producto sin cuenta | Automatizable | Sin cobertura directa identificada |
| G-108 | vitrina.feature | Un local desactivado no aparece en la vitrina | Automatizable | Sin cobertura directa identificada |
| G-109 | roles-permisos.feature | El vendedor entra a su local | Automatizable | Sin cobertura directa identificada |
| G-110 | roles-permisos.feature | El administrador entra al panel | Automatizable | Sin cobertura directa identificada |
| G-111 | roles-permisos.feature | Un comprador no entra al panel de administración | Automatizable | Sin cobertura directa identificada |
| G-112 | roles-permisos.feature | Una cuenta suspendida no inicia sesión | Automatizable | Sin cobertura directa identificada |
| G-113 | restablecer-contrasena.feature | Cambiar la contraseña con un enlace válido | Automatizable | Sin cobertura directa identificada |
| G-114 | restablecer-contrasena.feature | Usar un enlace que ya se usó | Automatizable | Sin cobertura directa identificada |
| G-115 | restablecer-contrasena.feature | Usar un enlace vencido | Automatizable | Sin cobertura directa identificada |
| G-116 | restablecer-contrasena.feature | Pedir el enlace con un correo que no está registrado | Automatizable | Sin cobertura directa identificada |
| G-117 | perfil-cuenta.feature | Modificar mi perfil | Automatizable | Sin cobertura directa identificada |
| G-118 | perfil-cuenta.feature | Perfil con un dato inválido | Automatizable | Sin cobertura directa identificada |
| G-119 | perfil-cuenta.feature | Cambiar mi contraseña | Automatizable | Sin cobertura directa identificada |
| G-120 | perfil-cuenta.feature | Contraseña actual incorrecta | Automatizable | Sin cobertura directa identificada |

Total de escenarios: 120

- Cobertura automatica parcial: 8.
- Sin cobertura directa identificada: 111.
- Cobertura automatica completa: 1.

## Interpretación de la cobertura

- Automatizable: tiene resultados objetivos que pueden comprobarse mediante código.
- Parcial: existe una prueba automática relacionada, pero no comprueba todo el escenario.
- Sin cobertura directa identificada: requiere comprobación manual hasta implementar una prueba específica.

La clasificación no significa que los escenarios hayan sido ejecutados o aprobados.

Las referencias a las pruebas automáticas corresponden a la implementación del issue #28, PR #91, integrado en main.

## Comprobaciones exclusivamente manuales

| Comprobación | Método |
|---|---|
| Legibilidad de textos | Inspección visual |
| Comprensión de mensajes | Evaluación del usuario |
| Facilidad de navegación | Recorrido manual |
| Apariencia responsive | Navegadores y dispositivos |
| Experiencia de uso | Interacción manual |

Estas comprobaciones complementan los escenarios funcionales y deben registrarse en el Pull Request según docs/pruebas.md.

## Mantenimiento

Actualizar esta matriz cuando se agreguen escenarios o pruebas automáticas.
No declarar cobertura completa sin verificar todos los criterios de aceptación.
