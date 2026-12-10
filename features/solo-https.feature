# language: es
# Issue #22 - RNF-10
Característica: El sitio se sirve solo por HTTPS
  Como usuario que inicia sesión y cambia su contraseña
  Quiero que el sitio publicado solo funcione por HTTPS
  Para que nadie lea mi sesión ni mis datos en el camino

  Escenario: Entrar por http en el sitio publicado
    Dado que el sitio está publicado detrás del proxy del hosting
    Cuando entro por «http://» a cualquier página
    Entonces me redirige con 301 a la misma página por «https://»

  Escenario: Cookie y cabecera por HTTPS
    Dado que entro al sitio publicado por «https://»
    Cuando se crea la cookie de sesión
    Entonces la cookie tiene las marcas HttpOnly, SameSite y Secure
    Y la respuesta trae la cabecera Strict-Transport-Security

  Escenario: Trabajo en local sin HTTPS
    Dado que trabajo en XAMPP por «http://localhost»
    Cuando abro el inicio
    Entonces la página carga sin redirigir
