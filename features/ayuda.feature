# language: es
# Issue #12 - RF-23 (bloque Ayudas)
Característica: Sección de ayuda
  Como persona que usa Galezarzal
  Quiero encontrar respuestas y guías pensadas para lo que yo hago en el sitio
  Para resolver mis dudas sin tener que escribirle al equipo

  # RF-23: preguntas frecuentes
  Escenario: Ver las preguntas frecuentes sin sesión
    Dado que soy un visitante sin sesión
    Cuando abro «Ayuda»
    Entonces veo la lista de preguntas frecuentes
    Y al tocar una pregunta se despliega su respuesta

  Escenario: La respuesta sobre publicar un local sigue la configuración
    Dado que la aprobación manual de locales está activada
    Cuando abro «¿Cómo publico mi local?»
    Entonces la respuesta dice que el local quedará en revisión hasta que un administrador lo apruebe

  # RF-23: guías diferenciadas por rol
  # Falla: issue de bug pendiente de abrir
  Escenario: Guía para el vendedor
    Dado que tengo sesión de vendedor
    Cuando abro «Ayuda»
    Entonces veo una guía de uso para vendedores (registrar el local, agregar productos, horarios y visibilidad)

  # Falla: issue de bug pendiente de abrir
  Escenario: Guía para el comprador
    Dado que tengo sesión de comprador
    Cuando abro «Ayuda»
    Entonces veo una guía de uso para compradores (buscar, guardar favoritos y escribir por WhatsApp)
    Y no veo la guía del vendedor como si fuera para mí

  # Falla: issue de bug pendiente de abrir
  Escenario: Guía para el administrador
    Dado que tengo sesión de administrador
    Cuando abro «Ayuda»
    Entonces veo una guía de uso para administradores (moderar, gestionar usuarios y configurar la plataforma)
