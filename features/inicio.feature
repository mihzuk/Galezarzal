# language: es
# Issue #57 - RF-01, RF-08, RNF-01
Característica: Inicio
  Como visitante que entra por primera vez
  Quiero entender en segundos qué ofrece Galezarzal y empezar a buscar desde el inicio
  Para no salirme del sitio antes de ver los productos

  Escenario: Buscar desde el inicio
    Dado que estoy en el inicio
    Cuando escribo «jean» en el buscador del encabezado y lo envío
    Entonces veo los resultados de la búsqueda de «jean»

  Escenario: Cifras reales
    Dado que hay 3 locales activos y 20 productos disponibles
    Cuando abro el inicio
    Entonces veo «3 locales · 20 productos»

  Escenario: Sitio sin locales todavía
    Dado que no hay locales activos
    Cuando abro el inicio
    Entonces no veo las cifras en cero y sí veo la invitación «¿Tienes un local? Publícalo aquí gratis en Galezarzal»
