# language: es
# Issue #12 - RF-15 y RF-16 (bloque Favoritos)
Característica: Consultar y quitar favoritos
  Como usuario registrado
  Quiero ver juntos los locales y productos que guardé y poder quitarlos
  Para tener a mano solo lo que me interesa

  # RF-16: consultar la lista de favoritos
  Escenario: Ver mis locales y productos favoritos
    Dado que tengo la sesión iniciada
    Y guardé el local «Esencia Boutique» y el producto «Blusa casual»
    Cuando abro «Mis favoritos»
    Entonces veo «Esencia Boutique» en «Locales favoritos»
    Y veo «Blusa casual» en «Productos favoritos»

  Escenario: Lista de favoritos vacía
    Dado que tengo la sesión iniciada y no he guardado nada
    Cuando abro «Mis favoritos»
    Entonces veo «Toca «Guardar» en lo que te guste y lo encontrarás aquí.»
    Y un botón «Explorar locales»

  Escenario: Abrir favoritos sin sesión
    Dado que soy un visitante sin sesión
    Cuando abro la dirección de «Mis favoritos»
    Entonces me lleva a la página para iniciar sesión

  Escenario: Un producto desactivado sale de la lista
    Dado que tengo un producto en mis favoritos
    Cuando el vendedor o el administrador lo desactiva
    Entonces ese producto ya no aparece en «Mis favoritos»

  # RF-15: quitar elementos de la lista
  Escenario: Quitar un local de favoritos
    Dado que tengo «Esencia Boutique» en mis favoritos
    Cuando toco «Quitar» en su tarjeta y confirmo
    Entonces el local sale de «Mis favoritos»

  Escenario: Quitar un producto de favoritos
    Dado que tengo «Blusa casual» en mis favoritos
    Cuando toco el botón «Guardado» de su tarjeta
    Entonces el producto sale de «Mis favoritos»
    Y vuelvo a la misma lista

  Escenario: Quitar un favorito sin el token del formulario
    Dado que tengo un local en mis favoritos
    Cuando envío la acción «quitar» sin el token CSRF
    Entonces recibo un error 403
    Y el local sigue en mis favoritos

  Escenario: Nadie puede quitar los favoritos de otra persona
    Dado que una compradora tiene «Esencia Boutique» en sus favoritos
    Cuando otro usuario envía la acción «quitar» con ese local
    Entonces los favoritos de la compradora no cambian
