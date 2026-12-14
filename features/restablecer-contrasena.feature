# language: es
# Issue #12 - RF-04 (bloque Vitrina, Cuentas y Configuración)
Característica: Restablecer la contraseña con el enlace del correo
  Como usuario que olvidó su contraseña
  Quiero cambiarla con el enlace que me llega al correo
  Para volver a entrar a mi cuenta

  Escenario: Cambiar la contraseña con un enlace válido
    Dado que pedí recuperar la contraseña y recibí el enlace
    Cuando abro el enlace y escribo una contraseña nueva dos veces
    Entonces veo "Tu contraseña se cambió. Ya puedes iniciar sesión con la nueva."
    Y puedo iniciar sesión con la contraseña nueva

  Escenario: Usar un enlace que ya se usó
    Dado que ya cambié la contraseña con un enlace
    Cuando abro ese mismo enlace otra vez
    Entonces veo que el enlace ya se usó
    Y no puedo cambiar la contraseña con él

  Escenario: Usar un enlace vencido
    Dado que recibí un enlace hace más de 60 minutos
    Cuando lo abro
    Entonces veo que el enlace venció
    Y no puedo cambiar la contraseña con él

  Escenario: Pedir el enlace con un correo que no está registrado
    Dado que no existe una cuenta con el correo "nadie@example.com"
    Cuando pido recuperar la contraseña con ese correo
    Entonces veo el mismo mensaje que con un correo registrado
    Y no se envía ningún correo
