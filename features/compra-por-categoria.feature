# language: es
# Issue #58 - RF-08
Característica: Compra por categoría
  Como comprador
  Quiero ver las categorías desde el inicio y entrar a la que me interesa con un toque
  Para llegar más rápido a la ropa que busco

  Escenario: Entrar a una categoría
    Dado que estoy en el inicio
    Cuando toco la tarjeta «Calzado»
    Entonces veo la lista de locales filtrada por Calzado con el filtro marcado

  Escenario: Categoría sin locales
    Dado que ningún local activo vende ropa de niños
    Cuando toco «Niños»
    Entonces veo un mensaje amable con un botón para ver todos los locales

  Escenario: Categorías en el celular
    Dado que abro el inicio en un celular de 390 px de ancho
    Cuando llego a «Compra por categoría»
    Entonces veo las seis tarjetas en dos columnas
