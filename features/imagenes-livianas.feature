# language: es
# Issue #68 - RNF-04 y RNF-01 (imágenes livianas)
Característica: Imágenes livianas
  Como equipo
  Necesito que las imágenes pesen poco y carguen solo cuando se van a ver
  Para que el sitio abra rápido en el celular con datos móviles

  Escenario: Subir una foto grande
    Dado que un vendedor sube una foto de 4000 px
    Cuando se guarda el producto
    Entonces la foto queda de 1200 px como máximo en su lado más largo
    Y queda guardada como JPEG con calidad 80

  Escenario: Lista larga
    Dado que un local tiene 30 productos
    Cuando abro su página en el celular
    Entonces solo se descargan las fotos que están en pantalla

  Escenario: La foto subida queda de primera al editar
    Dado que un producto ya tiene fotos
    Cuando el vendedor sube una foto nueva al editarlo
    Entonces la foto nueva queda como foto principal
    Y las fotos anteriores se conservan

  Escenario: Subir un archivo que no es una imagen
    Dado que un vendedor elige un archivo que no es JPG, PNG ni WebP
    Cuando guarda el producto
    Entonces ve «La foto debe ser una imagen JPG, PNG o WebP.»
    Y el producto no se guarda

  Escenario: Subir una foto de más de 8 MB
    Dado que un vendedor elige una foto de 9 MB
    Cuando guarda el producto
    Entonces ve «La foto pesa más de 8 MB. Elige una más liviana.»
    Y el producto no se guarda

  Escenario: Escribir la ruta de otro archivo del servidor como foto
    Dado que un vendedor edita un producto
    Cuando escribe «uploads/productos/../../includes/config.php» en el campo de fotos
    Entonces ve el aviso de que cada foto debe ser un enlace válido
    Y no se guarda esa ruta
