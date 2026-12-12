# language: es
# Issue #12 - RF-20 y RF-21 (bloque Administración)
Característica: Administración de usuarios y moderación
  Como administrador de la plataforma
  Quiero gestionar las cuentas y moderar locales y productos
  Para mantener el sitio ordenado y seguro

  Antecedentes:
    Dado que tengo sesión de administrador

  # RF-20: gestionar usuarios
  Escenario: Buscar un usuario
    Cuando en «Gestionar usuarios» busco «maria»
    Entonces veo a «mariaprueba» en la lista
    Y no veo usuarios cuyo nombre, usuario o correo no tengan «maria»

  Escenario: Desactivar un usuario
    Dado que «mariaprueba» está activo
    Cuando toco «Desactivar» en su fila
    Entonces su estado queda «inactivo»
    Y al intentar iniciar sesión ve «Correo o contraseña incorrectos.»

  Escenario: Activar un usuario
    Dado que «mariaprueba» está inactivo
    Cuando toco «Activar» en su fila
    Entonces su estado queda «activo»
    Y puede volver a iniciar sesión

  # Falla: issue de bug pendiente de abrir
  Escenario: Un usuario desactivado pierde la sesión que tenía abierta
    Dado que «mariaprueba» tiene la sesión iniciada en su celular
    Cuando la desactivo
    Entonces en su siguiente clic se cierra su sesión
    Y no puede seguir usando las páginas de usuario registrado

  # Falla: issue de bug pendiente de abrir
  Escenario: Suspender un usuario
    Dado que «mariaprueba» está activo
    Cuando toco «Suspender» en su fila
    Entonces su estado queda «suspendido»
    Y no puede iniciar sesión mientras siga suspendido

  # Falla: issue de bug pendiente de abrir
  Escenario: Eliminar un usuario
    Dado que «mariaprueba» está activo
    Cuando toco «Eliminar» en su fila y confirmo
    Entonces la cuenta deja de aparecer en la lista
    Y no puede volver a iniciar sesión

  Escenario: El administrador no se puede desactivar a sí mismo
    Cuando envío «inactivar» con mi propio usuario
    Entonces mi cuenta sigue activa

  Escenario: Un vendedor intenta gestionar usuarios
    Dado que en otra sesión estoy como vendedor
    Cuando abro «Gestionar usuarios» o envío una acción a esa página
    Entonces me devuelve al inicio con «acceso_denegado»
    Y ningún usuario cambia

  # RF-21: moderar locales
  Escenario: Aprobar un local en revisión
    Dado que «Pequeños Estilos» está en la pestaña «En revisión»
    Y todavía no aparece en «Locales»
    Cuando toco «✓ Aprobar»
    Entonces queda activo y aparece en «Locales»

  Escenario: Rechazar un local en revisión
    Dado que un local está en la pestaña «En revisión»
    Cuando toco «✗ Rechazar»
    Entonces queda inactivo y no se publica

  Escenario: Reactivar un local inactivo
    Dado que un local está en la pestaña «Inactivos»
    Cuando toco «Reactivar»
    Entonces vuelve a estar activo

  # Falla: issue de bug pendiente de abrir
  Escenario: Reportar un local o un producto
    Dado que un local o un producto incumple las reglas de la Galería
    Cuando lo reporto desde la moderación con un motivo
    Entonces queda marcado como reportado con ese motivo
    Y lo encuentro en una lista de reportados para revisarlo

  # RF-21: moderar productos
  Escenario: Desactivar un producto
    Dado que «Blusa casual» está disponible
    Cuando en «Moderar productos» toco «Eliminar» en su fila
    Entonces queda inactivo
    Y su página muestra el aviso de error

  Escenario: Volver a activar un producto
    Dado que un producto está inactivo
    Cuando en «Moderar productos» toco «Activar»
    Entonces queda disponible

  Escenario: Un vendedor intenta moderar productos
    Dado que en otra sesión estoy como vendedor
    Cuando envío la acción «eliminar» a «Moderar productos»
    Entonces me devuelve al inicio con «acceso_denegado»
    Y el producto sigue disponible
