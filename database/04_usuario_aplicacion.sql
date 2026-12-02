-- ============================================================
--  GALEZARZAL — 04. Usuario de MySQL para la aplicación
--
--  La aplicación NO debe conectarse como root. Este script crea un
--  usuario que solo puede leer y escribir datos en la base
--  `galezarzal` (SELECT, INSERT, UPDATE y DELETE): no puede crear
--  ni borrar tablas, ni tocar otras bases, ni crear usuarios.
--
--  ANTES DE EJECUTARLO:
--    1. Cambia CAMBIAR_ESTA_CLAVE por una contraseña larga y propia.
--       No subas esa contraseña a Git.
--    2. Si la base está en otro servidor distinto al de PHP, cambia
--       'localhost' por el host desde el que se conecta la aplicación.
--    3. Ejecútalo con un usuario administrador de MySQL (root).
--
--  DESPUÉS: pon ese usuario y esa clave en la aplicación con
--  variables de entorno o en includes/config.local.php (ver README).
--  Requiere haber ejecutado 01_esquema.sql.
-- ============================================================

CREATE USER IF NOT EXISTS 'galezarzal_app'@'localhost' IDENTIFIED BY 'CAMBIAR_ESTA_CLAVE';

GRANT SELECT, INSERT, UPDATE, DELETE ON `galezarzal`.* TO 'galezarzal_app'@'localhost';

FLUSH PRIVILEGES;
