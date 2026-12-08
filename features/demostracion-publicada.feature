# language: es
# Issue #24 - RNF-02 y RNF-10
Característica: Demostración publicada
  Como equipo
  Quiero publicar una demostración de Galezarzal con HTTPS en un servidor gratuito
  Para mostrar el sitio funcionando en internet sin pagar hosting ni dominio, con el mismo entorno de Docker de desarrollo

  Escenario: Abrir la demostración desde internet
    Dado que la demostración está publicada en el servidor elegido
    Cuando entro a su dirección por HTTPS desde un celular con datos móviles
    Entonces carga el catálogo con el candado de HTTPS

  Escenario: Entrar por HTTP
    Dado que la demostración está publicada
    Cuando entro a la dirección con http://
    Entonces me redirige a https://

  Escenario: La demostración no usa datos reales
    Dado que la demostración está publicada
    Cuando reviso las cuentas, locales y productos de la base
    Entonces solo hay datos de demostración, sin correos ni contraseñas de personas reales

  Escenario: Los datos sobreviven a una nueva publicación
    Dado que la demostración tiene cuentas creadas
    Cuando se publica una versión nueva de la aplicación
    Entonces las cuentas siguen existiendo

  Escenario: Chequeo de salud
    Dado que la demostración está publicada
    Cuando pido /salud.php
    Entonces responde con código 200 e indica que la aplicación y la base de datos están bien

  Escenario: La base de datos no responde
    Dado que la base de datos de la demostración está caída
    Cuando pido /salud.php
    Entonces responde con código 503 sin mostrar detalles técnicos
    Y el monitoreo avisa al equipo por correo
