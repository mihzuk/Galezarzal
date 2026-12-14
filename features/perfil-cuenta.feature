# language: es
# Issue #12 - RF-19 (bloque Vitrina, Cuentas y Configuración)
Característica: Perfil y contraseña de la cuenta
  Como usuario registrado
  Quiero cambiar mis datos y mi contraseña
  Para mantener mi cuenta al día y segura

  Escenario: Modificar mi perfil
    Dado que inicié sesión
    Cuando cambio mi celular en «Configuración» y guardo
    Entonces veo "Perfil actualizado correctamente."
    Y el celular nuevo queda guardado

  Escenario: Perfil con un dato inválido
    Dado que inicié sesión
    Cuando dejo el nombre vacío en «Configuración» y guardo
    Entonces veo un mensaje que explica el error
    Y mis datos no cambian

  Escenario: Cambiar mi contraseña
    Dado que inicié sesión
    Cuando escribo mi contraseña actual y la nueva dos veces
    Entonces veo "Contraseña actualizada correctamente."
    Y puedo iniciar sesión con la contraseña nueva

  Escenario: Contraseña actual incorrecta
    Dado que inicié sesión
    Cuando escribo mal mi contraseña actual
    Entonces veo "La contraseña actual es incorrecta."
    Y mi contraseña no cambia
