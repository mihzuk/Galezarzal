# language: es
Característica: Tarjetas de producto y de local
  Como comprador
  Quiero que cada producto y cada local se vean con la misma tarjeta en todo el sitio
  Para comparar de un vistazo y decidir sin abrirlos uno por uno

  # Referencia: Issues #60 (RF-09, RF-13, RF-14) y #59 (RF-05, RF-06, RF-08)

  Escenario: Producto nuevo
    Dado que un producto se publicó hace 2 días
    Cuando lo veo en el catálogo del local o en la búsqueda
    Entonces su tarjeta muestra la insignia «Nuevo», la foto, el precio y las tallas

  Escenario: Misma tarjeta en todas partes
    Dado que el mismo producto aparece en el local, en la búsqueda y en mis favoritos
    Cuando lo veo en cada página
    Entonces la tarjeta se ve igual en las tres

  Escenario: Producto agotado en el catálogo del local
    Dado que un producto está agotado
    Cuando veo el catálogo del local
    Entonces su tarjeta muestra «Agotado» y la foto en gris

  Escenario: Guardar un producto desde su tarjeta
    Dado que inicié sesión
    Cuando toco «Guardar» en la tarjeta de un producto de la búsqueda
    Entonces vuelvo a la misma búsqueda y la tarjeta dice «Guardado»

  Escenario: Local abierto
    Dado que un local atiende de lunes a sábado de 8:00 a. m. a 6:00 p. m.
    Y es martes a las 10:00 a. m.
    Cuando veo su tarjeta
    Entonces veo la insignia «Abierto ahora»

  Escenario: Local cerrado
    Dado que es domingo y el local no atiende los domingos
    Cuando veo su tarjeta
    Entonces veo la insignia «Cerrado»

  Escenario: Imagen del local
    Dado que «el niche store» es de la categoría Ropa Deportiva
    Cuando veo su tarjeta
    Entonces veo la letra «E» sobre el color de Ropa Deportiva

  Escenario: Local sin productos
    Dado que un local activo todavía no tiene productos disponibles
    Cuando veo su tarjeta
    Entonces veo «Pronto con productos» en lugar de «0 productos»
