# language: es
# Issue #12 - RF-18 (bloque Notificaciones)
Característica: Bandeja de notificaciones
  Como usuario registrado
  Quiero ver mis notificaciones, marcarlas como leídas y borrar las que no necesito
  Para saber qué es nuevo sin que se me acumulen avisos viejos

  # RF-18: consultar
  Escenario: Ver mis notificaciones
    Dado que tengo 3 notificaciones sin leer
    Cuando abro «Notificaciones»
    Entonces veo las 3, de la más nueva a la más vieja
    Y el título muestra el contador 3

  Escenario: No ver las notificaciones de otra persona
    Dado que otro usuario tiene una notificación
    Cuando abro mis «Notificaciones»
    Entonces esa notificación no aparece en mi lista

  Escenario: Abrir notificaciones sin sesión
    Dado que soy un visitante sin sesión
    Cuando abro la dirección de «Notificaciones»
    Entonces me lleva a la página para iniciar sesión

  # RF-18: marcar como leída
  Escenario: Marcar una notificación como leída
    Dado que tengo una notificación sin leer
    Cuando toco «✓» en ella
    Entonces queda como «Leída»
    Y el contador baja en uno

  Escenario: Marcar todas como leídas
    Dado que tengo varias notificaciones sin leer
    Cuando toco «Marcar todo leído»
    Entonces todas quedan como «Leída»
    Y el contador desaparece

  Escenario: No marcar la notificación de otra persona
    Dado que otro usuario tiene una notificación sin leer
    Cuando envío «marcar como leída» con el número de esa notificación
    Entonces la notificación del otro usuario sigue sin leer

  # RF-18: eliminar
  # Falla: issue de bug pendiente de abrir
  Escenario: Eliminar una notificación
    Dado que tengo una notificación leída
    Cuando toco «Eliminar» en ella
    Entonces deja de aparecer en mi lista
    Y no vuelve a aparecer al recargar la página
