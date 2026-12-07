# language: es
# Issue #64 - RNF-01
Característica: Textos del sitio
  Como equipo
  Necesito que los textos de botones, títulos y mensajes hablen con el mismo tono
  Para que digan lo que hacen y animen a usar el sitio

  Escenario: Botones consistentes
    Dado que recorro el inicio, locales, local, producto, favoritos y login
    Cuando reviso los botones
    Entonces todos empiezan con mayúscula y describen la acción que hacen

  Escenario: Búsqueda sin resultados
    Dado que busco «zzz» en productos
    Cuando no hay resultados
    Entonces veo «No encontramos «zzz»» con un botón para ver las categorías

  Escenario: Guardar un local o un producto
    Dado que tengo la sesión iniciada y estoy viendo un local o un producto
    Cuando aún no lo he guardado
    Entonces el botón dice «♡ Guardar»
    Y después de pulsarlo dice «❤ Guardado»

  Escenario: Contactar al vendedor
    Dado que estoy viendo un local o un producto
    Cuando busco cómo hablar con el vendedor
    Entonces el botón dice «Escríbele por WhatsApp»

  Escenario: Lista de favoritos vacía
    Dado que tengo la sesión iniciada y no he guardado nada
    Cuando abro mis favoritos
    Entonces veo «Toca ♡ en lo que te guste y lo encontrarás aquí»
    Y veo el botón «Explorar locales»

  Escenario: Título de la pantalla de entrada
    Dado que no tengo la sesión iniciada
    Cuando abro la pestaña «Iniciar sesión»
    Entonces el título dice «Bienvenido de vuelta»
    Cuando abro la pestaña «Crear cuenta»
    Entonces el título dice «Únete gratis y guarda tus favoritos»
