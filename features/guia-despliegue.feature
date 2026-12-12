# language: es
# Issue #25 - RNF-02 y RNF-07
Característica: Guía de despliegue
  Como mantenedor
  Quiero un paso a paso para publicar y actualizar el sitio
  Para que cualquiera del equipo pueda hacerlo y recuperarse de un fallo

  Escenario: Desplegar siguiendo la guía
    Dado que alguien del equipo nunca ha desplegado y tiene acceso al hosting
    Cuando sigue docs/despliegue.md
    Entonces el sitio queda funcionando sin ayuda adicional

  Escenario: Volver a la versión anterior
    Dado que una versión nueva falla
    Cuando sigue la sección de reversa de la guía
    Entonces el sitio vuelve a la versión anterior
    Y /salud.php responde con código 200

  Escenario: Ensayo de la reversa antes de la presentación
    Dado que la demostración está publicada con una versión nueva
    Cuando el equipo ensaya la reversa siguiendo la guía
    Entonces la guía registra la fecha del ensayo, quién lo hizo y cuántos minutos tardó
