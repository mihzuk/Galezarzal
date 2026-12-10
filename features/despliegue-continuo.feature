# language: es
# Issue #29 - RNF-02, RNF-07

Característica: Despliegue continuo

  Escenario: Fusionar con pruebas en verde
    Dado que un PR con las pruebas en verde se fusiona en main
    Cuando termina el workflow
    Entonces el sitio publicado tiene la versión nueva

  Escenario: Pruebas en rojo
    Dado que las pruebas fallan
    Cuando intento fusionar
    Entonces no se publica nada
