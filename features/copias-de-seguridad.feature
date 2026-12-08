# language: es
# Issue #27 - RNF-09 (#26)
Característica: Copias de seguridad y restauración de la base de datos
  Como administrador de Galezarzal
  Quiero copias de seguridad de la base de datos y un procedimiento probado para restaurarlas
  Para no perder usuarios, locales y productos si algo falla

  Escenario: Hacer una copia de seguridad
    Dado que la base de datos tiene usuarios, locales y productos
    Cuando ejecuto "bash scripts/respaldo.sh"
    Entonces se crea un archivo de copia fuera del repositorio
    Y la copia solo se puede leer con mi usuario

  Escenario: Se conservan solo las últimas 4 copias
    Dado que ya existen 4 copias de seguridad
    Cuando hago una copia nueva
    Entonces quedan 4 copias
    Y la más antigua se borró

  Escenario: La copia no se guarda dentro del repositorio
    Cuando pido guardar la copia en una carpeta dentro del repositorio
    Entonces el script se niega y no crea ninguna copia

  Escenario: Probar la restauración en una base vacía
    Dado que existe una copia de seguridad
    Cuando ejecuto "bash scripts/restaurar.sh ARCHIVO --verificar"
    Entonces los usuarios, locales y productos restaurados coinciden con los de la copia
    Y la base real no se modifica
    Y la base temporal se borra

  Escenario: Una copia dañada no se acepta
    Dado que el archivo de la copia está incompleto
    Cuando intento restaurarlo
    Entonces veo un mensaje que dice que la copia está dañada o incompleta
    Y no se toca ninguna base

  Escenario: No se pisa una base con datos sin confirmación
    Dado que la base "galezarzal" ya tiene tablas
    Cuando restauro una copia sin usar "--reemplazar"
    Entonces el script se niega a restaurar
