# language: es
# Issue #12 - RF-10 y RF-11 (bloque Catálogo y Búsqueda)
# La foto subida como archivo ya tiene sus escenarios en imagenes-livianas.feature (#68).
Característica: Agregar y modificar productos del catálogo
  Como vendedor con un local en la Galería
  Quiero publicar productos y corregir sus datos
  Para que los compradores vean mi catálogo al día

  Antecedentes:
    Dado que inicié sesión como la vendedora de «Esencia Boutique»

  # RF-10: agregar productos
  Escenario: Agregar un producto con todos sus datos
    Cuando abro «Agregar producto»
    Y escribo el nombre «Chaqueta de jean», la categoría «Ropa Mujer», el precio 89000, las tallas «S, M, L», la sección «Novedades», una descripción y el enlace de una foto
    Y toco «Guardar producto»
    Entonces vuelvo a «Mi local» y veo «Chaqueta de jean» en mi catálogo
    Y el producto queda «disponible»
    Y aparece en la página pública de «Esencia Boutique»

  Escenario: Ver la confirmación después de agregar un producto
    Cuando guardo un producto nuevo desde «Agregar producto»
    Entonces en «Mi local» veo «Producto «Chaqueta de jean» agregado correctamente.»

  Escenario: Precio en cero
    Cuando intento guardar un producto con precio 0
    Entonces veo «El precio debe ser mayor que 0.»
    Y el producto no se guarda

  Escenario: Nombre demasiado corto
    Cuando intento guardar un producto llamado «A»
    Entonces veo «Nombre del producto» debe tener al menos 2 caracteres
    Y el producto no se guarda

  Escenario: Enlace de foto que no empieza por http
    Cuando intento guardar un producto con la foto «ftp://x/y.jpg»
    Entonces veo «Cada foto debe ser un enlace válido que empiece por http:// o https://»
    Y el producto no se guarda

  Escenario: Categoría que no existe
    Cuando envío el formulario con una categoría que no está en la lista
    Entonces veo «Selecciona una categoría válida.»
    Y el producto no se guarda

  Escenario: Formulario sin el token
    Cuando envío el formulario de «Agregar producto» sin el token CSRF
    Entonces recibo un error 403
    Y el producto no se guarda

  Escenario: Agregar productos sin sesión
    Dado que soy un visitante sin sesión
    Cuando abro la dirección de «Agregar producto»
    Entonces me lleva a la página para iniciar sesión

  Escenario: Una compradora no puede agregar productos
    Dado que inicié sesión como compradora
    Cuando abro la dirección de «Agregar producto»
    Entonces vuelvo al inicio con acceso denegado

  # RF-11: modificar productos
  Escenario: Cambiar el nombre y el precio de un producto
    Dado que «Chaqueta de jean» está en mi catálogo con precio 89000
    Cuando la edito, cambio el nombre a «Chaqueta de jean clásica» y el precio a 79000 y guardo
    Entonces veo «Producto actualizado correctamente.»
    Y la página pública del producto muestra «Chaqueta de jean clásica» a $79.000

  Escenario: Guardar un precio que no es un número
    Dado que estoy editando «Chaqueta de jean clásica»
    Cuando escribo «abc» en el precio y guardo
    Entonces veo «El precio debe ser un número válido (ej: 45000).»
    Y el formulario conserva lo que escribí
    Y el producto no cambia

  Escenario: Otro vendedor no puede editar mi producto
    Dado que «Chaqueta de jean clásica» es de «Esencia Boutique»
    Cuando el vendedor de «Distrito Masculino» abre la edición de ese producto
    Entonces ve «No puedes editar este producto.»
    Y si envía cambios, el producto no cambia
