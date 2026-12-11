# language: es
# Issue #66 - RNF-07, RNF-06
Característica: Sistema de diseño
  Como equipo de desarrollo
  Quiero una identidad visual propia y estilos en clases reutilizables
  Para que el sitio se reconozca a primera vista y el diseño se cambie en un solo lugar

  Escenario: Sin estilos sueltos
    Dado que el cambio está aplicado
    Cuando busco «style="» en las páginas públicas
    Entonces no hay estilos de presentación escritos en el HTML

  Escenario: Misma apariencia
    Dado que comparo las capturas de antes y después
    Cuando reviso inicio, locales, local, producto y login
    Entonces la paleta y la estructura de las páginas se mantienen
    Y cambian el logo, la letra de los títulos, los íconos y aparece el motivo gráfico de los toldos

  Escenario: Animaciones con «reducir movimiento»
    Dado que tengo activado «reducir movimiento» en mi sistema
    Cuando guardo un producto en favoritos
    Entonces el corazón se llena sin animación

  Escenario: Latido al guardar en favoritos
    Dado que no tengo activado «reducir movimiento»
    Cuando guardo un producto en favoritos
    Entonces el corazón se llena con un latido de menos de 300 ms

  Escenario: Cerrar un aviso
    Dado que veo un aviso de error
    Cuando toco el botón «Cerrar aviso»
    Entonces el aviso desaparece
