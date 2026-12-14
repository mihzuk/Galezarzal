# language: es
# Issue #12 - RF-01 (bloque Vitrina, Cuentas y Configuración)
Característica: Vitrina sin registro
  Como visitante sin cuenta
  Quiero ver los locales y sus productos
  Para decidir qué comprar antes de registrarme

  Escenario: Ver los locales sin cuenta
    Dado que soy un visitante sin sesión
    Cuando abro «Locales»
    Entonces veo los locales activos, como «Esencia Boutique»
    Y no se me pide iniciar sesión

  Escenario: Ver los productos sin cuenta
    Dado que soy un visitante sin sesión
    Cuando abro «Productos»
    Entonces veo los productos disponibles, como «Blusa casual»

  Escenario: Ver el detalle de un producto sin cuenta
    Dado que soy un visitante sin sesión
    Cuando abro el producto «Blusa casual»
    Entonces veo su nombre, su precio y el local que lo vende

  Escenario: Un local desactivado no aparece en la vitrina
    Dado que el local «Zona Activa» está desactivado
    Cuando un visitante abre «Locales» o la dirección de ese local
    Entonces no ve «Zona Activa» en la lista
    Y la página del local no muestra su información
