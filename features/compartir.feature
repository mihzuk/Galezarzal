# language: es
# Issue #63 - RF-09, RNF-01
Característica: Compartir
  Como comprador o vendedor
  Quiero que al compartir el enlace de un producto o de un local aparezcan su foto, nombre y precio
  Para recomendarlo por WhatsApp y que a la otra persona le den ganas de abrirlo

  Escenario: Compartir un producto
    Dado que el sitio está publicado con HTTPS
    Cuando pego el enlace de un producto en un chat de WhatsApp
    Entonces aparece la vista previa con la foto, el nombre y el precio del producto

  Escenario: Producto sin foto
    Dado que un producto no tiene foto
    Cuando comparto su enlace
    Entonces la vista previa usa la imagen general de Galezarzal
