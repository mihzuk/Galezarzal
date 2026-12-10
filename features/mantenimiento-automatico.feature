# language: es
# Issue #73 - RNF-07, RNF-03

Característica: Mantenimiento automático y versión final

  Escenario: Una dependencia queda desactualizada
    Dado que sale una versión nueva de la imagen de PHP que usa el Dockerfile
    Cuando corre la revisión semanal de Dependabot
    Entonces se abre un PR que actualiza la imagen y la CI lo prueba

  Escenario: Ver el estado desde el README
    Dado que la CI de main está en verde
    Cuando abro el README en GitHub
    Entonces veo la insignia de la CI en verde y la de la última release

  Escenario: Publicar la versión final
    Dado que terminó el Sprint 3
    Cuando se crea la release v2.0 sobre main
    Entonces sus notas listan los PR fusionados agrupados en historias, historias técnicas y bugs
