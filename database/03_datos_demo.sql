-- ============================================================
--  GALEZARZAL — 03. Datos de demostración (SOLO DESARROLLO)
--
--  NO ejecutar en producción. Crea un usuario, un vendedor, un
--  local y dos productos de ejemplo para que el sitio no se vea
--  vacío mientras se desarrolla.
--
--  El usuario demo@example.com tiene una contraseña inválida a
--  propósito: nadie puede iniciar sesión con él.
--
--  Úsalo solo sobre una base recién instalada (sin usuarios): los
--  IDs son fijos y chocarían con cuentas que ya existan. Requiere
--  01_esquema.sql y 02_datos_referencia.sql.
-- ============================================================

USE `galezarzal`;
SET NAMES utf8mb4;

INSERT INTO `usuario` (`iduser`, `username`, `email`, `passwordHash`, `primerNombre`, `segundoNombre`, `primerApellido`, `segundoApellido`, `direccion`, `celular`, `idTipDocu`, `idRol`, `idOrigenUser`, `fechaRegistro`, `estado`) VALUES
(1, 'josdav57', 'demo@example.com', 'HASH_DE_EJEMPLO_NO_VALIDO', 'ma', NULL, 'shbja', NULL, '', '+57 3000000000', 1, 2, NULL, '2026-06-17 03:46:31', 'activo');

INSERT INTO `vendedor` (`idVendedor`, `iduser`, `nomVendedor`, `infoContacto`, `estado`) VALUES
(1, 1, 'ma', NULL, 'activo');

INSERT INTO `horario` (`idHorario`, `horarioApertura`, `horarioCierre`, `descansoOpc`, `diasDisponibles`) VALUES
(1, '08:00:00', '18:00:00', '', 'LUN,MAR,MIE,JUE,VIE,SAB');

INSERT INTO `local` (`idLocal`, `nomLocal`, `describLocal`, `infoContacto`, `ubiLocal`, `urlWhatsapp`, `estado`, `fechaRegistro`, `idHorario`, `idVendedor`) VALUES
(1, 'el niche store', 'adcsdxc', NULL, 'Local 5', '+57 3000000001', 'activo', '2026-06-17 03:47:19', 1, 1);

INSERT INTO `producto` (`idProducto`, `nomProducto`, `describProducto`, `fotosUrl`, `idcategoria`, `idLocal`, `tipoProducto`, `talla`, `estado`, `precio`, `seccion`) VALUES
(1, 'nike air univalle', '', '[\"https:\\/\\/gustostore.com.co\\/producto\\/nike-air-force-one-supreme-2\\/\"]', 6, 1, NULL, '44', 'disponible', 160000.00, 'Destacados'),
(2, 'bolso', 'bolso', NULL, 5, 1, NULL, '44', 'inactivo', 70000.00, 'Remates');

INSERT INTO `favorito` (`idFavorito`, `iduser`, `idLocal`, `idProducto`, `fechaAgregado`) VALUES
(1, 1, 1, NULL, '2026-06-17 05:13:21');
