# language: es
# Issue #71 - RF-08, RF-09, RNF-01
Característica: Mapa de la Galería
  Como comprador que conoce la Galería de Zarzal
  Quiero ver un plano de la Galería con los locales numerados y tocar uno para ver su catálogo
  Para encontrar los locales como los encuentro en persona y saber cuáles están abiertos ahora

  Escenario: Abrir un local desde el mapa
    Dado que «el niche store» está activo y su ubicación es «Local 5»
    Cuando abro el mapa y toco el puesto 5
    Entonces veo la tarjeta de «el niche store» con su categoría y el botón «Ver catálogo»
    Y al tocar «Ver catálogo» llego a la página del local

  Escenario: Ver solo los locales abiertos
    Dado que es martes a las 10:00 a. m.
    Y el local del puesto 5 atiende de lunes a sábado de 8:00 a. m. a 6:00 p. m.
    Cuando activo «Solo abiertos ahora»
    Entonces el puesto 5 se ve en verde y los locales cerrados se ven atenuados

  Escenario: Puesto sin local en Galezarzal
    Dado que el puesto 12 no tiene ningún local activo
    Cuando toco el puesto 12
    Entonces no se abre ninguna tarjeta y el puesto se ve en gris

  Escenario: Usar el mapa sin ratón
    Dado que navego con el teclado
    Cuando paso por los puestos con Tab y pulso Enter en uno con local
    Entonces se abre su tarjeta, igual que al tocarlo
