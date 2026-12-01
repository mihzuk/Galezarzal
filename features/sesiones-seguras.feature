# language: es
Característica: Sesiones seguras
  Como desarrollador
  Necesito que la sesión se renueve al iniciar sesión y que su cookie sea segura
  Para evitar que alguien fije o robe una sesión una vez que el sitio esté publicado

  # Referencia: Issue #19, RNF-03 y RNF-10

  Escenario: Iniciar sesión renueva el identificador de sesión
    Dado que tengo un identificador de sesión antes de iniciar sesión
    Cuando inicio sesión con credenciales correctas
    Entonces mi identificador de sesión es distinto al anterior

  Escenario: Cookie de sesión por HTTPS
    Dado que entro al sitio por HTTPS
    Cuando se crea la cookie de sesión
    Entonces la cookie tiene las marcas HttpOnly, SameSite y Secure

  Escenario: Trabajo en local sin HTTPS
    Dado que trabajo en localhost sin HTTPS
    Cuando inicio sesión
    Entonces el inicio de sesión funciona