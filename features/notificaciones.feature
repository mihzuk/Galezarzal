# language: es
Característica: Notificaciones de la plataforma
  Como comprador
  Quiero recibir una notificación cuando un local favorito agrega un producto
  Para enterarme de las novedades sin revisar cada local

  # Referencia: Issue #33 y RF-17

  Escenario: Producto nuevo en un local favorito
    Dado que un comprador tiene un local en sus favoritos
    Cuando el vendedor de ese local agrega un producto
    Entonces el comprador recibe una notificación nueva y el contador la cuenta

  Escenario: Local que no es favorito
    Dado que un comprador no tiene un local en sus favoritos
    Cuando el vendedor de ese local agrega un producto
    Entonces el comprador no recibe ninguna notificación