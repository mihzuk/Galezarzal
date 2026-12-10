-- ============================================================
-- GALEZARZAL - 03. Datos de demostración (SOLO DESARROLLO)
-- Issue #67 - Datos de demostración presentables
--
-- Datos ficticios para la Sprint Review.
-- Ejecutar únicamente sobre una base recién instalada,
-- después de 01_esquema.sql y 02_datos_referencia.sql.
-- Las cuentas demo tienen contraseñas inválidas.
-- ============================================================

USE `galezarzal`;
SET NAMES utf8mb4;

START TRANSACTION;

-- Usuarios vendedores de demostración
INSERT INTO usuario
(iduser, username, email, passwordHash, primerNombre,
 primerApellido, idTipDocu, idRol, estado)
VALUES
(1, 'demo_mujer', 'mujer@example.com', 'HASH_NO_VALIDO', 'Laura', 'Demo', 1, 2, 'activo'),
(2, 'demo_hombre', 'hombre@example.com', 'HASH_NO_VALIDO', 'Carlos', 'Demo', 1, 2, 'activo'),
(3, 'demo_ninos', 'ninos@example.com', 'HASH_NO_VALIDO', 'Andrea', 'Demo', 1, 2, 'activo'),
(4, 'demo_accesorios', 'accesorios@example.com', 'HASH_NO_VALIDO', 'Camila', 'Demo', 1, 2, 'activo'),
(5, 'demo_calzado', 'calzado@example.com', 'HASH_NO_VALIDO', 'Daniel', 'Demo', 1, 2, 'activo'),
(6, 'demo_deportes', 'deportes@example.com', 'HASH_NO_VALIDO', 'Felipe', 'Demo', 1, 2, 'activo');

-- Vendedores
INSERT INTO vendedor
(idVendedor, iduser, nomVendedor, estado)
VALUES
(1, 1, 'Laura Demo', 'activo'),
(2, 2, 'Carlos Demo', 'activo'),
(3, 3, 'Andrea Demo', 'activo'),
(4, 4, 'Camila Demo', 'activo'),
(5, 5, 'Daniel Demo', 'activo'),
(6, 6, 'Felipe Demo', 'activo');

-- Horarios comerciales ficticios
INSERT INTO horario
(idHorario, horarioApertura, horarioCierre, descansoOpc, diasDisponibles)
VALUES
(1, '08:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(2, '09:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(3, '08:00:00', '17:30:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(4, '09:00:00', '18:30:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(5, '08:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(6, '08:00:00', '19:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB');

-- Locales ficticios: uno por categoría
INSERT INTO local
(idLocal, nomLocal, describLocal, infoContacto,
 ubiLocal, urlWhatsapp, estado, idHorario, idVendedor)
VALUES
(1, 'Esencia Boutique',
 'Moda femenina con prendas cómodas y versátiles para cada ocasión.',
 'Local ficticio de demostración', 'Local demo 01', '', 'activo', 1, 1),

(2, 'Distrito Masculino',
 'Ropa casual y urbana para hombre, con estilos modernos para el día a día.',
 'Local ficticio de demostración', 'Local demo 02', '', 'activo', 2, 2),

(3, 'Pequeños Estilos',
 'Prendas infantiles cómodas y coloridas para jugar y compartir en familia.',
 'Local ficticio de demostración', 'Local demo 03', '', 'activo', 3, 3),

(4, 'Detalles del Valle',
 'Bolsos y accesorios para complementar tu estilo personal.',
 'Local ficticio de demostración', 'Local demo 04', '', 'activo', 4, 4),

(5, 'Paso Urbano',
 'Calzado cómodo y moderno para diferentes actividades y ocasiones.',
 'Local ficticio de demostración', 'Local demo 05', '', 'activo', 5, 5),

(6, 'Zona Activa',
 'Ropa deportiva diseñada para entrenar con comodidad y libertad de movimiento.',
 'Local ficticio de demostración', 'Local demo 06', '', 'activo', 6, 6);

-- Productos de demostración
-- Las fotografías se incorporarán en el siguiente paso.

INSERT INTO producto
(idProducto, nomProducto, describProducto, fotosUrl,
 idcategoria, idLocal, tipoProducto, talla, estado, precio, seccion)
VALUES

-- Ropa Mujer
(1, 'Blusa casual', 'Blusa ligera para combinar con prendas casuales.', '["assets/img/demo/blusa.jpg"]', 1, 1, 'Blusa', 'S, M, L', 'disponible', 45000, 'Destacados'),
(2, 'Vestido floral', 'Vestido fresco con estampado floral.', '["assets/img/demo/vestido.jpg"]', 1, 1, 'Vestido', 'S, M, L', 'disponible', 85000, 'Novedades'),
(3, 'Jean femenino', 'Pantalón denim de estilo casual.', '["assets/img/demo/jean-mujer.jpg"]', 1, 1, 'Pantalón', '6, 8, 10, 12', 'disponible', 95000, 'Destacados'),
(4, 'Falda casual', 'Falda cómoda para diferentes ocasiones.', '["assets/img/demo/falda.jpg"]', 1, 1, 'Falda', 'S, M, L', 'disponible', 55000, 'Novedades'),

-- Ropa Hombre
(5, 'Camiseta básica', 'Camiseta de algodón para uso diario.', '["assets/img/demo/camiseta.jpg"]', 2, 2, 'Camiseta', 'S, M, L, XL', 'disponible', 35000, 'Destacados'),
(6, 'Camisa casual', 'Camisa de estilo moderno y versátil.', '["assets/img/demo/camisa.jpg"]', 2, 2, 'Camisa', 'M, L, XL', 'disponible', 75000, 'Novedades'),
(7, 'Jean masculino', 'Pantalón denim de corte clásico.', '["assets/img/demo/jean-hombre.jpg"]', 2, 2, 'Pantalón', '28, 30, 32, 34', 'disponible', 110000, 'Destacados'),
(8, 'Buzo tipo polo', 'Buzo casual con cuello tipo polo.', '["assets/img/demo/polo.jpg"]', 2, 2, 'Buzo', 'S, M, L, XL', 'disponible', 85000, 'Novedades'),

-- Ropa Niños
(9, 'Conjunto infantil', 'Conjunto cómodo para actividades diarias.', '["assets/img/demo/conjunto-infantil.jpg"]', 3, 3, 'Conjunto', '4, 6, 8, 10', 'disponible', 65000, 'Destacados'),
(10, 'Camiseta infantil', 'Camiseta ligera y colorida.', '["assets/img/demo/camiseta-infantil.jpg"]', 3, 3, 'Camiseta', '4, 6, 8, 10', 'disponible', 28000, 'Novedades'),
(11, 'Pantalón infantil', 'Pantalón cómodo para jugar y caminar.', '["assets/img/demo/pantalon-infantil.jpg"]', 3, 3, 'Pantalón', '4, 6, 8, 10', 'disponible', 48000, 'Destacados'),

-- Accesorios
(12, 'Bolso casual', 'Bolso práctico para llevar objetos personales.', '["assets/img/demo/bolso.jpg"]', 4, 4, 'Bolso', 'Única', 'disponible', 65000, 'Destacados'),
(13, 'Gafas de sol', 'Accesorio de estilo casual.', '["assets/img/demo/gafas.jpg"]', 4, 4, 'Gafas', 'Única', 'disponible', 35000, 'Novedades'),
(14, 'Reloj casual', 'Reloj de diseño sencillo y moderno.', '["assets/img/demo/reloj.jpg"]', 4, 4, 'Reloj', 'Única', 'disponible', 79000, 'Destacados'),

-- Calzado
(15, 'Tenis urbanos', 'Calzado casual para caminar diariamente.', '["assets/img/demo/tenis.jpg"]', 5, 5, 'Tenis', '36 a 43', 'disponible', 125000, 'Destacados'),
(16, 'Sandalias casuales', 'Sandalias cómodas para días cálidos.', '["assets/img/demo/sandalias.jpg"]', 5, 5, 'Sandalias', '35 a 40', 'disponible', 55000, 'Novedades'),
(17, 'Botas casuales', 'Botas de estilo urbano.', '["assets/img/demo/botas.jpg"]', 5, 5, 'Botas', '37 a 43', 'disponible', 145000, 'Destacados'),

-- Ropa Deportiva
(18, 'Camiseta deportiva', 'Prenda ligera para actividades físicas.', '["assets/img/demo/camiseta-deportiva.jpg"]', 6, 6, 'Camiseta', 'S, M, L, XL', 'disponible', 42000, 'Destacados'),
(19, 'Pantaloneta deportiva', 'Pantaloneta cómoda para entrenamientos.', '["assets/img/demo/pantaloneta.jpg"]', 6, 6, 'Pantaloneta', 'S, M, L, XL', 'disponible', 38000, 'Novedades'),
(20, 'Licra deportiva', 'Prenda ajustable para ejercicio y entrenamiento.', '["assets/img/demo/licra.jpg"]', 6, 6, 'Licra', 'S, M, L', 'disponible', 59000, 'Destacados');

COMMIT;
