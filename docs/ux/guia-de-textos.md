# Guía de textos del sitio

Esta guía sale del Issue #64 (RNF-01). Sirve para que botones, títulos y mensajes hablen igual en todo Galezarzal. Antes de escribir un texto nuevo, revisa aquí.

## Reglas

1. **Verbos de acción.** Un botón dice lo que hace: «Explorar locales», «Guardar», «Escríbele por WhatsApp». Nada de «Ir» o «Aquí».
2. **Mayúscula solo al inicio.** «Publicar mi local», no «PUBLICAR MI LOCAL» ni «Publicar Mi Local». Los nombres propios (Galezarzal, WhatsApp, Zarzal) conservan su mayúscula.
3. **Tuteo en todo el sitio.** «Inicia sesión», «Prueba con otra palabra». Nunca «Ingrese» ni «Usted».
4. **Cada lista vacía explica qué pasó y ofrece un botón.** Dos partes: una frase que dice por qué no hay nada y un botón que lleva al siguiente paso.
5. **Búsquedas sin resultados:** repite lo que escribió la persona entre comillas angulares («así»), sugiere otra palabra y ofrece un botón.

## Textos acordados

| Dónde | Antes | Ahora |
|---|---|---|
| Inicio, botón principal | buscar locales | Explorar locales |
| Inicio, lista vacía | Aún no hay locales registrados | Todavía no hay locales publicados. ¡Sé el primero! + «Publica tu local gratis» |
| Inicio, sección | Locales recomendados | Locales destacados |
| Local y producto, tarjeta | Comprar | Ver detalle |
| Local, producto y favoritos | 💬 WhatsApp / 💬 Comprar por WhatsApp | 💬 Escríbele por WhatsApp |
| Local y producto, favorito | ♡ Agregar a favoritos / ❤ Eliminar de favoritos / ❤ Quitar de favoritos | ♡ Guardar / ❤ Guardado |
| Búsqueda de productos sin resultados | No se encontraron productos. | No encontramos «X». Prueba con otra palabra o mira las categorías. + «Ver categorías» |
| Locales sin resultados | No se encontraron locales con esos criterios. | No encontramos locales con esos criterios. Prueba con otra palabra o quita el filtro. + «Ver todos los locales» |
| Favoritos vacíos | Aún no tienes favoritos guardados | Toca ♡ en lo que te guste y lo encontrarás aquí. + «Explorar locales» |
| Local sin productos | Este local aún no tiene productos disponibles | Igual, más «Vuelve pronto o mira otros locales» + «Ver otros locales» |
| Mi local sin productos | Aún no tienes productos + «Agrega el primero» | Aún no tienes productos en tu catálogo. Agrega el primero para que los compradores te encuentren. + «Agrega tu primer producto» |
| Entrar | Bienvenido a Galezarzal | Bienvenido de vuelta (iniciar sesión) / Únete gratis y guarda tus favoritos (crear cuenta) |
| Asistente de local, último paso | PUBLICAR MI LOCAL | Publicar mi local |

El botón de favorito lleva `aria-pressed` y un `title` («Guardar en favoritos» / «Quitar de favoritos»), porque «Guardado» describe el estado y no la acción que hará al pulsarlo.

## Pendiente de decidir con el PO

El enlace secundario del inicio dice «¿Tienes un local? Publícalo aquí gratis en Galezarzal» (Issue #57, texto cambiado en el #140), mientras que la tabla del #64 propone «Publica tu local gratis». Hoy el enlace del inicio usa el texto del #140 y el botón de la lista vacía usa el del #64. Hay que elegir uno y dejarlo igual en los dos sitios.
