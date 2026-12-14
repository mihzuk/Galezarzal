# language: es
# Issue #12 - RF-08 (bloque Catálogo y Búsqueda)
Característica: Buscar locales
  Como visitante de la Galería
  Quiero buscar locales por nombre, categoría o palabra clave
  Para encontrar rápido dónde comprar lo que necesito

  Escenario: Buscar un local por su nombre
    Dado que el local «Esencia Boutique» está activo
    Cuando escribo «Esencia» en el buscador de «Locales»
    Entonces veo «Esencia Boutique» en los resultados
    Y no veo «Distrito Masculino»

  Escenario: Buscar un local por una palabra de su descripción
    Dado que la descripción de «Zona Activa» dice «Ropa deportiva diseñada para entrenar…»
    Cuando escribo «deportiva» en el buscador de «Locales»
    Entonces veo «Zona Activa» en los resultados
    Y no veo «Esencia Boutique»

  Escenario: Filtrar locales por categoría
    Dado que «Paso Urbano» tiene productos de la categoría «Calzado»
    Cuando toco el filtro «Calzado»
    Entonces veo «Paso Urbano» en los resultados
    Y no veo locales sin productos de calzado, como «Esencia Boutique»

  Escenario: Búsqueda sin resultados
    Dado que ningún local coincide con «zzzqqq»
    Cuando escribo «zzzqqq» en el buscador de «Locales»
    Entonces veo «No encontramos locales con esos criterios. Prueba con otra palabra o quita el filtro.»
    Y un botón «Ver todos los locales»

  Escenario: Un local en revisión o desactivado no aparece
    Dado que el local «Zona Activa» está pendiente de aprobación o desactivado
    Cuando escribo «Zona» en el buscador de «Locales»
    Entonces no veo «Zona Activa» en los resultados

  Escenario: Un local sin productos visibles en la categoría no sale en ese filtro
    Dado que todos los productos de calzado de «Paso Urbano» fueron eliminados
    Cuando toco el filtro «Calzado»
    Entonces no veo «Paso Urbano» en los resultados
