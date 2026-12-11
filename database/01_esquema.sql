-- ============================================================
--  GALEZARZAL — 01. Esquema de la base de datos (solo estructura)
--
--  No contiene datos. Es la única fuente de las tablas del
--  proyecto: aquí vive todo lo que antes estaba repartido entre
--  galezarzalBD.sql, mensajeContacto.sql, tokenRecuperacion.sql,
--  preferenciasUsuario.sql y configuracion.sql.
--
--  Orden de instalación (ver README, sección "Base de datos"):
--    01_esquema.sql            -> este archivo (crea la base y las tablas)
--    02_datos_referencia.sql   -> roles, categorías, ciudades, tipos de documento
--    03_datos_demo.sql         -> OPCIONAL, solo en desarrollo
--    04_usuario_aplicacion.sql -> usuario de MySQL con permisos mínimos
--
--  Es seguro ejecutarlo más de una vez: usa IF NOT EXISTS y no
--  borra nada. Si cambias una tabla que ya existe, no se modifica
--  sola: bórrala o recrea la base.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `galezarzal`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `galezarzal`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
--  Datos de referencia (los llena 02_datos_referencia.sql)
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `departamento` (
  `idDepart` int(11) NOT NULL AUTO_INCREMENT,
  `nomDepart` varchar(60) NOT NULL,
  `describDepart` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`idDepart`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ciudad` (
  `idciud` int(11) NOT NULL AUTO_INCREMENT,
  `nomCiudad` varchar(60) NOT NULL,
  `describCiu` varchar(150) DEFAULT NULL,
  `idDepart` int(11) NOT NULL,
  PRIMARY KEY (`idciud`),
  KEY `FK_Ciudad_Departamento` (`idDepart`),
  CONSTRAINT `FK_Ciudad_Departamento` FOREIGN KEY (`idDepart`) REFERENCES `departamento` (`idDepart`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `origenusuario` (
  `idOrigenUser` int(11) NOT NULL AUTO_INCREMENT,
  `idciud` int(11) NOT NULL,
  `idDepart` int(11) NOT NULL,
  PRIMARY KEY (`idOrigenUser`),
  KEY `FK_OrigenUsuario_Ciudad` (`idciud`),
  KEY `FK_OrigenUsuario_Departamento` (`idDepart`),
  CONSTRAINT `FK_OrigenUsuario_Ciudad` FOREIGN KEY (`idciud`) REFERENCES `ciudad` (`idciud`) ON UPDATE CASCADE,
  CONSTRAINT `FK_OrigenUsuario_Departamento` FOREIGN KEY (`idDepart`) REFERENCES `departamento` (`idDepart`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tipodocumento` (
  `idTipDocu` int(11) NOT NULL AUTO_INCREMENT,
  `nomTipDocu` varchar(30) NOT NULL,
  `describTipDocu` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idTipDocu`),
  UNIQUE KEY `nomTipDocu` (`nomTipDocu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rol` (
  `idRol` int(11) NOT NULL AUTO_INCREMENT,
  `nomRol` varchar(30) NOT NULL,
  `describRol` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idRol`),
  UNIQUE KEY `nomRol` (`nomRol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categoria` (
  `idcategoria` int(11) NOT NULL AUTO_INCREMENT,
  `nomCategoria` varchar(60) NOT NULL,
  `describCategoria` varchar(200) DEFAULT NULL,
  `infoCategoria` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`idcategoria`),
  UNIQUE KEY `nomCategoria` (`nomCategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Parámetros de la plataforma (RF-22). Los valores iniciales
-- los pone 02_datos_referencia.sql; el administrador los cambia
-- desde admin/configurarPlataforma.php.
CREATE TABLE IF NOT EXISTS `configuracion` (
  `clave` varchar(50) NOT NULL,
  `valor` varchar(255) NOT NULL,
  PRIMARY KEY (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Usuarios
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `usuario` (
  `iduser` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `primerNombre` varchar(50) NOT NULL,
  `segundoNombre` varchar(50) DEFAULT NULL,
  `primerApellido` varchar(50) NOT NULL,
  `segundoApellido` varchar(50) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `celular` varchar(15) DEFAULT NULL,
  `idTipDocu` int(11) NOT NULL,
  `idRol` int(11) NOT NULL DEFAULT 1,
  `idOrigenUser` int(11) DEFAULT NULL,
  `fechaRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('activo','inactivo','suspendido') NOT NULL DEFAULT 'activo',
  PRIMARY KEY (`iduser`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `FK_Usuario_TipoDocumento` (`idTipDocu`),
  KEY `FK_Usuario_Rol` (`idRol`),
  KEY `FK_Usuario_OrigenUsuario` (`idOrigenUser`),
  KEY `IDX_Usuario_email` (`email`),
  KEY `IDX_Usuario_estado` (`estado`),
  CONSTRAINT `FK_Usuario_OrigenUsuario` FOREIGN KEY (`idOrigenUser`) REFERENCES `origenusuario` (`idOrigenUser`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_Usuario_Rol` FOREIGN KEY (`idRol`) REFERENCES `rol` (`idRol`) ON UPDATE CASCADE,
  CONSTRAINT `FK_Usuario_TipoDocumento` FOREIGN KEY (`idTipDocu`) REFERENCES `tipodocumento` (`idTipDocu`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `preferencias_usuario` (
  `iduser` int(11) NOT NULL,
  `notif_productos` tinyint(1) NOT NULL DEFAULT 1,
  `notif_respuestas` tinyint(1) NOT NULL DEFAULT 1,
  `notif_novedades` tinyint(1) NOT NULL DEFAULT 1,
  `notif_correo` tinyint(1) NOT NULL DEFAULT 1,
  `priv_nombre_completo` tinyint(1) NOT NULL DEFAULT 1,
  `priv_resenas_visibles` tinyint(1) NOT NULL DEFAULT 1,
  `priv_visible_vendedores` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`iduser`),
  CONSTRAINT `FK_Preferencias_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tokenrecuperacion` (
  `idToken` int(11) NOT NULL AUTO_INCREMENT,
  `iduser` int(11) NOT NULL,
  `tokenHash` char(64) NOT NULL,
  `fechaCreacion` datetime NOT NULL DEFAULT current_timestamp(),
  `fechaExpira` datetime NOT NULL,
  `fechaUso` datetime DEFAULT NULL,
  PRIMARY KEY (`idToken`),
  UNIQUE KEY `UQ_Token_hash` (`tokenHash`),
  KEY `IDX_Token_iduser` (`iduser`),
  CONSTRAINT `FK_Token_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `mensajecontacto` (
  `idMensaje` int(11) NOT NULL AUTO_INCREMENT,
  `iduser` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `asunto` varchar(150) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `estado` enum('nuevo','leido') NOT NULL DEFAULT 'nuevo',
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idMensaje`),
  KEY `IDX_Mensaje_iduser` (`iduser`),
  KEY `IDX_Mensaje_estado` (`estado`),
  CONSTRAINT `FK_Mensaje_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notificacion` (
  `idNotificacion` int(11) NOT NULL AUTO_INCREMENT,
  `iduser` int(11) NOT NULL,
  `tipoNotific` varchar(30) NOT NULL,
  `mensaje` varchar(200) NOT NULL,
  `urlDestino` varchar(100) DEFAULT NULL,
  `estado` enum('no_leida','leida','eliminada') NOT NULL DEFAULT 'no_leida',
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idNotificacion`),
  KEY `IDX_Notif_iduser` (`iduser`),
  KEY `IDX_Notif_estado` (`estado`),
  CONSTRAINT `FK_Notificacion_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  Vendedores, locales y productos
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `vendedor` (
  `idVendedor` int(11) NOT NULL AUTO_INCREMENT,
  `iduser` int(11) NOT NULL,
  `nomVendedor` varchar(80) NOT NULL,
  `infoContacto` varchar(150) DEFAULT NULL,
  `estado` enum('activo','inactivo','suspendido') NOT NULL DEFAULT 'activo',
  PRIMARY KEY (`idVendedor`),
  UNIQUE KEY `iduser` (`iduser`),
  CONSTRAINT `FK_Vendedor_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `horario` (
  `idHorario` int(11) NOT NULL AUTO_INCREMENT,
  `horarioApertura` time NOT NULL,
  `horarioCierre` time NOT NULL,
  `descansoOpc` varchar(50) DEFAULT NULL,
  `diasDisponibles` varchar(100) NOT NULL,
  PRIMARY KEY (`idHorario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `local` (
  `idLocal` int(11) NOT NULL AUTO_INCREMENT,
  `nomLocal` varchar(100) NOT NULL,
  `describLocal` varchar(300) DEFAULT NULL,
  `infoContacto` varchar(200) DEFAULT NULL,
  `ubiLocal` varchar(150) DEFAULT NULL,
  `urlWhatsapp` varchar(20) NOT NULL,
  `estado` enum('activo','inactivo','pendiente','rechazado') NOT NULL DEFAULT 'pendiente',
  `fechaRegistro` datetime NOT NULL DEFAULT current_timestamp(),
  `idHorario` int(11) DEFAULT NULL,
  `idVendedor` int(11) NOT NULL,
  PRIMARY KEY (`idLocal`),
  KEY `FK_Local_Horario` (`idHorario`),
  KEY `IDX_Local_estado` (`estado`),
  KEY `IDX_Local_idVendedor` (`idVendedor`),
  CONSTRAINT `FK_Local_Horario` FOREIGN KEY (`idHorario`) REFERENCES `horario` (`idHorario`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_Local_Vendedor` FOREIGN KEY (`idVendedor`) REFERENCES `vendedor` (`idVendedor`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `producto` (
  `idProducto` int(11) NOT NULL AUTO_INCREMENT,
  `nomProducto` varchar(80) NOT NULL,
  `describProducto` varchar(200) DEFAULT NULL,
  `fotosUrl` text DEFAULT NULL,
  `idcategoria` int(11) NOT NULL,
  `idLocal` int(11) NOT NULL,
  `tipoProducto` varchar(50) DEFAULT NULL,
  `talla` varchar(30) DEFAULT NULL,
  `estado` enum('disponible','agotado','inactivo') NOT NULL DEFAULT 'disponible',
  `precio` decimal(10,2) NOT NULL CHECK (`precio` >= 0),
  `seccion` varchar(50) DEFAULT NULL,
  `fechaPublicacion` datetime DEFAULT NULL, -- con menos de 7 días la tarjeta dice «Nuevo» (#60)
  PRIMARY KEY (`idProducto`),
  KEY `IDX_Producto_idLocal` (`idLocal`),
  KEY `IDX_Producto_idcateg` (`idcategoria`),
  KEY `IDX_Producto_estado` (`estado`),
  CONSTRAINT `FK_Producto_Categoria` FOREIGN KEY (`idcategoria`) REFERENCES `categoria` (`idcategoria`) ON UPDATE CASCADE,
  CONSTRAINT `FK_Producto_Local` FOREIGN KEY (`idLocal`) REFERENCES `local` (`idLocal`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `favorito` (
  `idFavorito` int(11) NOT NULL AUTO_INCREMENT,
  `iduser` int(11) NOT NULL,
  `idLocal` int(11) DEFAULT NULL,
  `idProducto` int(11) DEFAULT NULL,
  `fechaAgregado` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idFavorito`),
  KEY `FK_Favorito_Local` (`idLocal`),
  KEY `FK_Favorito_Producto` (`idProducto`),
  KEY `IDX_Favorito_iduser` (`iduser`),
  CONSTRAINT `FK_Favorito_Local` FOREIGN KEY (`idLocal`) REFERENCES `local` (`idLocal`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_Favorito_Producto` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_Favorito_Usuario` FOREIGN KEY (`iduser`) REFERENCES `usuario` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
