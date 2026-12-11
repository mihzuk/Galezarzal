# language: es
# Issue #69 - #50, RNF-01
Característica: Legibilidad
  Como equipo
  Quiero una escala de tamaños de letra fija y más grande
  Para que el sitio se lea bien en el celular, como pidieron los usuarios

  Escenario: Tamaño mínimo
    Dado que el cambio está aplicado
    Cuando reviso los tamaños en style.css
    Entonces ningún texto mide menos de 13 px y solo las insignias usan ese tamaño

  Escenario: Sin zoom en el iPhone
    Dado que abro el login en un iPhone
    Cuando toco el campo de correo
    Entonces la página no se agranda sola

  Escenario: Zoom al 200 %
    Dado que pongo el zoom del navegador en 200 %
    Cuando recorro inicio, local y producto
    Entonces el contenido no se corta ni se monta

  Escenario: Encabezado del celular con un nombre de usuario largo
    Dado que inicié sesión con un nombre de usuario de 28 letras
    Cuando abro el sitio en un celular de 320 a 390 px de ancho
    Entonces el logo, mi nombre y las notificaciones no se montan
    Y si el nombre no cabe se recorta con «…»
