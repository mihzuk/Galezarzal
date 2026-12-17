# language: es
# Issue #12 - RF-05, RF-06, RF-07 y RF-09 (bloque Locales)
Característica: Locales
  Como vendedor de la Galería
  Quiero registrar mi local, mantener sus datos y que los compradores lo vean completo
  Para que me encuentren y me escriban

  # RF-05: crear un local
  Escenario: Crear un local con sus datos
    Dado que tengo sesión iniciada y todavía no tengo un local
    Cuando completo «Registrar mi local» con nombre, categoría, descripción, número de local, WhatsApp, un producto y el horario
    Y toco «Publicar mi local»
    Entonces mi local queda guardado con esos datos y su horario
    Y, si la aprobación manual está desactivada, queda publicado

  Escenario: WhatsApp no válido al crear el local
    Dado que estoy en el paso 1 de «Registrar mi local»
    Cuando escribo «abc» como teléfono o WhatsApp y toco «Siguiente»
    Entonces sigo en el paso 1 con el mensaje «El teléfono debe ser un celular colombiano de 10 dígitos que empiece por 3»
    Y no se crea ningún local

  # Falla: #111
  Escenario: Correo de contacto del local
    Dado que estoy en el paso 1 de «Registrar mi local»
    Cuando busco dónde escribir el correo de contacto
    Entonces encuentro un campo «Correo de contacto» que se guarda con el local

  # RF-06: modificar el local
  Escenario: Modificar la información del local
    Dado que soy el dueño de «Esencia Boutique»
    Cuando en «Información del local» cambio el nombre a «Esencia Boutique Zarzal» y guardo
    Entonces veo «Información actualizada.»
    Y la página pública del local muestra el nombre nuevo

  Escenario: Dejar el nombre del local vacío
    Dado que soy el dueño de un local
    Cuando en «Información del local» borro el nombre y guardo
    Entonces veo «El campo «Nombre del local» es obligatorio.»
    Y el nombre anterior no cambia

  # RF-07: desactivar un local
  Escenario: El administrador desactiva un local
    Dado que soy administrador
    Cuando en «Moderar locales» inactivo «Distrito Masculino»
    Entonces el local ya no aparece en «Locales»
    Y su página dice «Local no encontrado»

  Escenario: El dueño oculta su local
    Dado que soy el dueño de un local publicado
    Cuando en «Visibilidad» desmarco «Estado del local» y guardo
    Entonces mi local queda inactivo y deja de verse en el sitio

  Escenario: Un vendedor intenta usar la moderación
    Dado que tengo sesión de vendedor
    Cuando envío la acción «inactivar» a «Moderar locales»
    Entonces recibo un error 403
    Y el local sigue activo

  # Issue #110
  Escenario: El dueño no puede reactivar un local que desactivó el administrador
    Dado que el administrador desactivó mi local
    Cuando abro «Visibilidad»
    Entonces veo que solo un administrador puede volver a activarlo
    Y no puedo publicarlo

  # Issue #110
  Escenario: El dueño no puede publicar un local en revisión
    Dado que mi local está «En revisión» por la aprobación manual
    Cuando abro «Visibilidad»
    Entonces veo que mi local está en revisión
    Y no puedo publicarlo

  # RF-09: detalle del local
  Escenario: Ver el detalle de un local
    Dado que «Distrito Masculino» está publicado y tiene productos disponibles
    Cuando abro su página
    Entonces veo su nombre, su ubicación, su horario y sus productos disponibles

  Escenario: Abrir un local que no existe
    Cuando abro «local/verLocal.php?id=9999»
    Entonces veo «Local no encontrado»
