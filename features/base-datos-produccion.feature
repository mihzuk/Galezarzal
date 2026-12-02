# language: es
Característica: Base de datos de producción
  Como mantenedor
  Quiero separar el esquema, los datos de referencia y los datos de demostración, y crear el primer administrador sin editar la base a mano
  Para instalar una base de producción limpia, sin cuentas de prueba y con un usuario de base de datos de permisos mínimos

  # Referencia: Issue #17, RNF-08 y RNF-03

  Escenario: Instalar una base limpia
    Dado que tengo un servidor MySQL vacío
    Cuando ejecuto los scripts de esquema y de datos de referencia
    Entonces existen las tablas, los roles, las categorías, las ciudades y los tipos de documento
    Y no hay usuarios, locales ni productos de demostración

  Escenario: Crear el primer administrador
    Dado que la base está limpia
    Cuando sigo el procedimiento documentado para crear el administrador
    Entonces puedo iniciar sesión con rol de administrador sin ejecutar UPDATE a mano

  Escenario: La aplicación no necesita root
    Dado que la aplicación se conecta con un usuario con permisos solo de SELECT, INSERT, UPDATE y DELETE sobre la base galezarzal
    Cuando uso las pantallas principales
    Entonces todo funciona
