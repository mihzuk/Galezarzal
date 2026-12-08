# language: es
# Issue #20 - RNF-03, RNF-07
Característica: Errores y registros en producción

  Escenario: Error inesperado
    Dado que ocurre una excepción no controlada
    Cuando abro la página
    Entonces veo un mensaje genérico, sin rutas, consultas ni trazas
    Y el detalle queda en el registro de errores

  Escenario: Registro inaccesible desde la web
    Dado que el sitio corre en un servidor Nginx
    Cuando intento abrir /logs/errores.log desde el navegador
    Entonces no puedo descargar el archivo

  Escenario: Los avisos de PHP no se muestran
    Dado que una página genera una advertencia de PHP
    Cuando abro la página
    Entonces la página se ve normal, sin el texto de la advertencia
    Y la advertencia queda en el registro de errores

  Escenario: La página no queda a medias
    Dado que una página ya escribió parte de su contenido
    Cuando ocurre un error antes de terminar
    Entonces veo solo el mensaje genérico, con código 500

  Escenario: El registro no guarda datos de la consulta
    Dado que abro una dirección con datos en la consulta, como "?token=..."
    Cuando ocurre un error
    Entonces el registro anota la ruta de la página, sin esos datos
