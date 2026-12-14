# language: es
# Issue #12 - RF-03 (bloque Vitrina, Cuentas y Configuración)
Característica: Permisos según el rol
  Como plataforma
  Quiero que cada cuenta solo entre a lo que le permite su rol
  Para que nadie use funciones que no le corresponden

  Escenario: El vendedor entra a su local
    Dado que inicié sesión con una cuenta de Vendedor
    Cuando abro «Mi local»
    Entonces veo la página de mi local

  Escenario: El administrador entra al panel
    Dado que inicié sesión con una cuenta de Administrador
    Cuando abro «Gestionar usuarios»
    Entonces veo la lista de usuarios

  Escenario: Un comprador no entra al panel de administración
    Dado que inicié sesión con una cuenta de Comprador
    Cuando abro la dirección de «Gestionar usuarios»
    Entonces me lleva al inicio con el aviso de acceso denegado
    Y no veo la lista de usuarios

  Escenario: Una cuenta suspendida no inicia sesión
    Dado que mi cuenta está suspendida
    Cuando ingreso mi correo y mi contraseña correctos
    Entonces veo el mensaje "Correo o contraseña incorrectos."
    Y no se inicia sesión
