# Issue #9 - RF-13
Característica: Búsqueda de productos
  Como comprador
  Quiero buscar productos por nombre y no ver los agotados
  Para encontrar productos que puedo comprar

  Escenario: Buscar un producto disponible
    Dado que existe un producto disponible llamado "Chaqueta de cuero"
    Cuando busco "chaqueta"
    Entonces veo "Chaqueta de cuero" en los resultados

  Escenario: Un producto agotado no aparece
    Dado que el producto "Chaqueta de cuero" está agotado
    Cuando busco "chaqueta"
    Entonces no veo "Chaqueta de cuero" en los resultados

  Escenario: Búsqueda sin resultados
    Dado que no hay productos disponibles que coincidan con "sombrero"
    Cuando busco "sombrero"
    Entonces veo el mensaje "No encontramos «sombrero»"
    Y veo un botón para ver las categorías

  Escenario: Buscar en plural
    Dado que existe un producto disponible llamado "Vestido floral"
    Cuando busco "vestidos"
    Entonces veo "Vestido floral" en los resultados

  Escenario: Abrir el enlace de un producto cuyo local no está activo
    Dado que el local del producto "Gorra" está pendiente de aprobación
    Cuando abro el enlace directo del producto
    Entonces veo el mensaje "Producto no encontrado"
