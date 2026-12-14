# language: es
# Issue #12 - RF-13 (bloque Catálogo y Búsqueda)
# Complementa busqueda-productos.feature (#9): aquí está el cambio de estado que hace el vendedor.
Característica: Producto disponible o agotado
  Como vendedor
  Quiero marcar un producto como agotado y volver a ponerlo disponible
  Para que nadie lo encuentre en la búsqueda mientras no lo tengo

  Antecedentes:
    Dado que inicié sesión como la vendedora de «Esencia Boutique»
    Y «Chaqueta de jean clásica» está disponible y aparece al buscar «chaqueta»

  Escenario: Marcar un producto como agotado
    Cuando edito el producto, elijo el estado «Agotado» y guardo
    Entonces al buscar «chaqueta» en «Productos» no aparece y veo «No encontramos «chaqueta»»

  Escenario: El producto agotado se sigue viendo en su local, marcado
    Dado que «Chaqueta de jean clásica» está agotado
    Y «Esencia Boutique» tiene número de WhatsApp
    Cuando abro su página
    Entonces veo la etiqueta «AGOTADO»
    Y no está el botón «Pedir por WhatsApp»
    Y en la página del local aparece al final de la lista

  Escenario: Volver a poner el producto disponible
    Dado que «Chaqueta de jean clásica» está agotado
    Cuando edito el producto, elijo el estado «Disponible» y guardo
    Entonces vuelve a aparecer al buscar «chaqueta»

  Escenario: Otro vendedor no puede cambiar el estado
    Cuando el vendedor de «Distrito Masculino» intenta marcar mi producto como agotado
    Entonces el producto sigue «disponible»
