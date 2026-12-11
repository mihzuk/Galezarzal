# language: es
# Issue #12 - RF-12 (bloque Catálogo)
Característica: Eliminar un producto del catálogo
  Como vendedor
  Quiero quitar de mi catálogo un producto que ya no vendo
  Para que los compradores no pregunten por él

  Escenario: Eliminar (desactivar) un producto
    Dado que soy el dueño de «Esencia Boutique» y tengo un producto disponible
    Cuando abro «Editar» de ese producto y toco «Eliminar»
    Entonces veo «Producto eliminado.»
    Y el producto queda inactivo y ya no aparece en la página del local

  Escenario: Eliminar un producto de otro local
    Dado que soy el dueño de «Esencia Boutique»
    Cuando intento eliminar un producto de «Distrito Masculino»
    Entonces veo «Sin permiso»
    Y el producto sigue disponible
