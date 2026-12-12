# language: es
Característica: Correo de contacto del local
  Como vendedor de la Galería de Zarzal
  Quiero dejar un correo de contacto en mi local
  Para que los compradores tengan otra forma de escribirme además de WhatsApp

  # Referencia: Issue #111, RF-05 y RF-06

  Escenario: Registrar el correo de contacto
    Dado que estoy registrando mi local
    Cuando escribo «ventas@milocal.com» como correo de contacto y publico el local
    Entonces el correo aparece en la página de mi local

  Escenario: Correo de contacto no válido
    Dado que estoy registrando mi local
    Cuando escribo «ventas@» como correo de contacto
    Entonces veo un mensaje que pide un correo válido

  Escenario: Cambiar el correo desde la configuración
    Dado que ya tengo un local
    Cuando abro «Información del local», cambio el correo de contacto y guardo
    Entonces la página de mi local muestra el correo nuevo
