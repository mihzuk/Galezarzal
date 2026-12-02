-- ============================================================
--  GALEZARZAL — 02. Datos de referencia (obligatorios)
--
--  Lo mínimo que la aplicación necesita para funcionar: roles,
--  categorías, departamentos, ciudades, tipos de documento y los
--  valores iniciales de la configuración. NO hay usuarios, locales
--  ni productos. Los IDs son fijos porque el código los usa
--  (por ejemplo, el registro crea compradores con idRol = 1 y
--  tipo de documento 1).
--
--  Se puede ejecutar más de una vez: actualiza lo que ya existe
--  y no duplica filas. Requiere haber ejecutado 01_esquema.sql.
-- ============================================================

USE `galezarzal`;
SET NAMES utf8mb4;

INSERT INTO `rol` (`idRol`, `nomRol`, `describRol`) VALUES
(1, 'Comprador', 'Usuario que navega y contacta vendedores'),
(2, 'Vendedor', 'Usuario que gestiona un local y sus productos'),
(3, 'Administrador', 'Gestiona usuarios, locales y configuración de la plataforma')
ON DUPLICATE KEY UPDATE `nomRol` = VALUES(`nomRol`), `describRol` = VALUES(`describRol`);

INSERT INTO `tipodocumento` (`idTipDocu`, `nomTipDocu`, `describTipDocu`) VALUES
(1, 'CC', 'Cédula de Ciudadanía'),
(2, 'TI', 'Tarjeta de Identidad'),
(3, 'CE', 'Cédula de Extranjería'),
(4, 'PA', 'Pasaporte'),
(5, 'NIT', 'Número de Identificación Tributaria')
ON DUPLICATE KEY UPDATE `nomTipDocu` = VALUES(`nomTipDocu`), `describTipDocu` = VALUES(`describTipDocu`);

INSERT INTO `categoria` (`idcategoria`, `nomCategoria`, `describCategoria`, `infoCategoria`) VALUES
(1, 'Ropa Mujer', 'Prendas de vestir para mujer', 'Blusas, vestidos, pantalones, faldas'),
(2, 'Ropa Hombre', 'Prendas de vestir para hombre', 'Camisas, pantalones, chaquetas'),
(3, 'Ropa Niños', 'Prendas de vestir para niños y niñas', 'Conjuntos, uniformes, ropa casual'),
(4, 'Accesorios', 'Complementos de moda', 'Bolsos, cinturones, joyería, bisutería'),
(5, 'Calzado', 'Zapatos y sandalias para todas las edades', 'Zapatos, botas, sandalias, tenis'),
(6, 'Ropa Deportiva', 'Indumentaria para actividad física y deporte', 'Licras, pantalonetas, camisetas deportivas')
ON DUPLICATE KEY UPDATE `nomCategoria` = VALUES(`nomCategoria`), `describCategoria` = VALUES(`describCategoria`), `infoCategoria` = VALUES(`infoCategoria`);

INSERT INTO `departamento` (`idDepart`, `nomDepart`, `describDepart`) VALUES
(1, 'Valle del Cauca', 'Departamento del suroccidente colombiano'),
(2, 'Antioquia', 'Departamento del noroccidente colombiano'),
(3, 'Cundinamarca', 'Departamento del centro de Colombia'),
(4, 'Risaralda', 'Departamento del eje cafetero'),
(5, 'Quindío', 'Departamento del eje cafetero')
ON DUPLICATE KEY UPDATE `nomDepart` = VALUES(`nomDepart`), `describDepart` = VALUES(`describDepart`);

INSERT INTO `ciudad` (`idciud`, `nomCiudad`, `describCiu`, `idDepart`) VALUES
(1, 'Zarzal', 'Municipio del norte del Valle del Cauca', 1),
(2, 'Cali', 'Capital del Valle del Cauca', 1),
(3, 'Tuluá', 'Ciudad del centro del Valle del Cauca', 1),
(4, 'Cartago', 'Ciudad del norte del Valle del Cauca', 1),
(5, 'Buenaventura', 'Puerto principal del Pacífico colombiano', 1)
ON DUPLICATE KEY UPDATE `nomCiudad` = VALUES(`nomCiudad`), `describCiu` = VALUES(`describCiu`), `idDepart` = VALUES(`idDepart`);

-- Valores iniciales de la configuración (RF-22). Si el administrador ya los
-- cambió, volver a ejecutar este archivo NO los pisa.
INSERT INTO `configuracion` (`clave`, `valor`) VALUES
('nombre_sitio', 'GaleZarzal'),
('modo_mantenimiento', '0'),
('registro_abierto', '1'),
('aprobacion_manual', '0')
ON DUPLICATE KEY UPDATE `clave` = `clave`;
