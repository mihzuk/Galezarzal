-- ============================================================
-- GALEZARZAL - 03. Datos de demostración (SOLO DESARROLLO)
-- Issue #67 - Datos de demostración presentables
--
-- Datos ficticios para la Sprint Review.
-- Ejecutar únicamente sobre una base recién instalada,
-- después de 01_esquema.sql y 02_datos_referencia.sql.
-- Las cuentas demo tienen contraseñas inválidas. En Render,
-- deploy/render/iniciar.sh les pone la clave de DEMO_PASSWORD.
-- Las fechas se calculan con NOW(): siempre son recientes.
-- ============================================================

USE `galezarzal`;
SET NAMES utf8mb4;

START TRANSACTION;

-- Usuarios vendedores de demostración
INSERT INTO usuario
(iduser, username, email, passwordHash, primerNombre,
 primerApellido, idTipDocu, idRol, estado)
VALUES
(1, 'demo_mujer', 'mujer@example.com', 'HASH_NO_VALIDO', 'Laura', 'Gómez', 1, 2, 'activo'),
(2, 'demo_hombre', 'hombre@example.com', 'HASH_NO_VALIDO', 'Carlos', 'Rincón', 1, 2, 'activo'),
(3, 'demo_ninos', 'ninos@example.com', 'HASH_NO_VALIDO', 'Andrea', 'Vélez', 1, 2, 'activo'),
(4, 'demo_accesorios', 'accesorios@example.com', 'HASH_NO_VALIDO', 'Camila', 'Torres', 1, 2, 'activo'),
(5, 'demo_calzado', 'calzado@example.com', 'HASH_NO_VALIDO', 'Daniel', 'Ospina', 1, 2, 'activo'),
(6, 'demo_deportes', 'deportes@example.com', 'HASH_NO_VALIDO', 'Felipe', 'Mejía', 1, 2, 'activo'),
(7, 'demo_navidad', 'navidad@example.com', 'HASH_NO_VALIDO', 'Marta', 'Lozano', 1, 2, 'activo'),
-- Comprador de prueba: tiene favoritos y notificaciones de ejemplo
(8, 'demo_comprador', 'comprador@example.com', 'HASH_NO_VALIDO', 'Sofia', 'Castaño', 1, 1, 'activo');

-- Vendedores
INSERT INTO vendedor
(idVendedor, iduser, nomVendedor, estado)
VALUES
(1, 1, 'Laura Gómez', 'activo'),
(2, 2, 'Carlos Rincón', 'activo'),
(3, 3, 'Andrea Vélez', 'activo'),
(4, 4, 'Camila Torres', 'activo'),
(5, 5, 'Daniel Ospina', 'activo'),
(6, 6, 'Felipe Mejía', 'activo'),
(7, 7, 'Marta Lozano', 'activo');

-- Horarios comerciales ficticios
INSERT INTO horario
(idHorario, horarioApertura, horarioCierre, descansoOpc, diasDisponibles)
VALUES
(1, '08:00:00', '18:00:00', '12:30 pm - 1:30 pm', 'LUN,MAR,MIE,JUE,VIE,SAB'),
(2, '09:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(3, '08:00:00', '17:30:00', '12:00 m - 1:00 pm', 'LUN,MAR,MIE,JUE,VIE,SAB'),
(4, '09:00:00', '18:30:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(5, '08:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB,DOM'),
(6, '08:00:00', '19:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB'),
(7, '08:00:00', '18:00:00', NULL, 'LUN,MAR,MIE,JUE,VIE,SAB');

-- Locales ficticios: uno por categoría y uno «En revisión»,
-- para mostrar cómo lo aprueba el administrador.
-- El número de la ubicación es el puesto en el mapa de la Galería.
INSERT INTO local
(idLocal, nomLocal, describLocal, infoContacto,
 ubiLocal, urlWhatsapp, estado, fechaRegistro, idHorario, idVendedor)
VALUES
(1, 'Esencia Boutique',
 'Moda femenina para el trabajo, el paseo y las fiestas. Blusas, vestidos, faldas y jeans en tallas de la 6 a la 12. Te ayudamos a armar la pinta completa y te separamos la prenda mientras pasas a medírtela.',
 'esencia.boutique@example.com', 'Local 4, pasillo norte', '', 'activo', NOW() - INTERVAL 10 DAY, 1, 1),

(2, 'Distrito Masculino',
 'Ropa casual y urbana para hombre: camisetas, camisas, polos y jeans de corte clásico. Precios por unidad y descuento desde tres prendas. Pregunta por tu talla antes de venir.',
 'distrito.masculino@example.com', 'Local 12, pasillo norte', '', 'activo', NOW() - INTERVAL 20 DAY, 2, 2),

(3, 'Pequeños Estilos',
 'Ropa infantil cómoda y colorida para niños de 4 a 10 años. Telas suaves que aguantan el juego y el lavado. Tenemos conjuntos listos para regalar.',
 'pequenos.estilos@example.com', 'Local 23, pasillo central', '', 'activo', NOW() - INTERVAL 30 DAY, 3, 3),

(4, 'Detalles del Valle',
 'Bolsos, gafas y relojes para completar tu estilo o dar un buen regalo. Empacamos para regalo sin costo y te mostramos más modelos por WhatsApp.',
 'detalles.del.valle@example.com', 'Local 36, pasillo central', '', 'activo', NOW() - INTERVAL 40 DAY, 4, 4),

(5, 'Paso Urbano',
 'Calzado para caminar, trabajar y salir: tenis, sandalias y botas en tallas de la 35 a la 43. Abrimos también los domingos. Ven y mídete los dos pies antes de llevarlos.',
 'paso.urbano@example.com', 'Local 47, pasillo sur', '', 'activo', NOW() - INTERVAL 50 DAY, 5, 5),

(6, 'Zona Activa',
 'Ropa deportiva para gimnasio, fútbol y ciclismo. Prendas livianas que secan rápido y no estorban al moverte. Hacemos pedidos para equipos y grupos.',
 'zona.activa@example.com', 'Local 58, pasillo sur', '', 'activo', NOW() - INTERVAL 60 DAY, 6, 6),

(7, 'Rincón Navideño',
 'Local de temporada con ropa y accesorios para estrenar y regalar en diciembre.',
 'rincon.navideno@example.com', 'Local 30, pasillo central', '', 'pendiente', NOW() - INTERVAL 1 DAY, 7, 7);

-- Productos de demostración
-- Las fotografías están en assets/img/demo/.

INSERT INTO producto
(idProducto, nomProducto, describProducto, fotosUrl,
 idcategoria, idLocal, tipoProducto, talla, estado, precio, seccion, fechaPublicacion)
VALUES

-- Ropa Mujer
(1, 'Blusa casual', 'Blusa blanca con bordado azul y manga tres cuartos. Ligera, va bien con jean o falda.', '["assets/img/demo/blusa.jpg"]', 1, 1, 'Blusa', 'S, M, L', 'disponible', 45000, 'Destacados', NOW() - INTERVAL 30 DAY),
(2, 'Vestido floral', 'Vestido fresco con estampado floral sobre fondo oscuro, ideal para paseos y reuniones.', '["assets/img/demo/vestido.jpg"]', 1, 1, 'Vestido', 'S, M, L', 'disponible', 85000, 'Novedades', NOW() - INTERVAL 2 DAY),
(3, 'Jean femenino', 'Jean azul de corte ajustado. Combina con blusa para el trabajo o con camiseta para el fin de semana.', '["assets/img/demo/jean-mujer.jpg"]', 1, 1, 'Pantalón', '6, 8, 10, 12', 'disponible', 95000, 'Destacados', NOW() - INTERVAL 25 DAY),
(4, 'Falda casual', 'Falda de jean a la rodilla. Sirve para la oficina o para salir en la tarde.', '["assets/img/demo/falda.jpg"]', 1, 1, 'Falda', 'S, M, L', 'disponible', 55000, 'Novedades', NOW() - INTERVAL 20 DAY),

-- Ropa Hombre
(5, 'Camiseta básica', 'Camiseta blanca de algodón y cuello redondo, suave y fresca para el uso diario.', '["assets/img/demo/camiseta.jpg"]', 2, 2, 'Camiseta', 'S, M, L, XL', 'disponible', 35000, 'Destacados', NOW() - INTERVAL 30 DAY),
(6, 'Camisa casual', 'Camisa estampada de manga corta, fresca para clima cálido y salidas de fin de semana.', '["assets/img/demo/camisa.jpg"]', 2, 2, 'Camisa', 'M, L, XL', 'disponible', 75000, 'Novedades', NOW() - INTERVAL 3 DAY),
(7, 'Jean masculino', 'Jean azul claro de corte ancho con parches, para un estilo urbano.', '["assets/img/demo/jean-hombre.jpg"]', 2, 2, 'Pantalón', '28, 30, 32, 34', 'disponible', 110000, 'Destacados', NOW() - INTERVAL 22 DAY),
(8, 'Buzo tipo polo', 'Camiseta de manga corta con cuello tipo polo. Se ve bien con jean o pantalón.', '["assets/img/demo/polo.jpg"]', 2, 2, 'Buzo', 'S, M, L, XL', 'disponible', 85000, 'Novedades', NOW() - INTERVAL 15 DAY),

-- Ropa Niños
(9, 'Conjunto infantil', 'Conjunto infantil con chaleco, cómodo para el parque, un paseo o un cumpleaños.', '["assets/img/demo/conjunto-infantil.jpg"]', 3, 3, 'Conjunto', '4, 6, 8, 10', 'disponible', 65000, 'Destacados', NOW() - INTERVAL 1 DAY),
(10, 'Camiseta infantil', 'Camiseta estampada y colorida. Ligera y cómoda para jugar.', '["assets/img/demo/camiseta-infantil.jpg"]', 3, 3, 'Camiseta', '4, 6, 8, 10', 'disponible', 28000, 'Novedades', NOW() - INTERVAL 28 DAY),
(11, 'Pantalón infantil', 'Pantalón color café claro, cómodo para jugar, correr y caminar.', '["assets/img/demo/pantalon-infantil.jpg"]', 3, 3, 'Pantalón', '4, 6, 8, 10', 'disponible', 48000, 'Destacados', NOW() - INTERVAL 20 DAY),

-- Accesorios
(12, 'Bolso casual', 'Bolso de mano color miel con asas y bolsillo al frente. Cabe lo del día a día.', '["assets/img/demo/bolso.jpg"]', 4, 4, 'Bolso', 'Única', 'disponible', 65000, 'Destacados', NOW() - INTERVAL 4 DAY),
(13, 'Gafas de sol', 'Gafas oscuras de estilo casual para los días de sol. Fáciles de combinar.', '["assets/img/demo/gafas.jpg"]', 4, 4, 'Gafas', 'Única', 'disponible', 35000, 'Novedades', NOW() - INTERVAL 26 DAY),
(14, 'Reloj casual', 'Reloj de pulso metálico con tablero oscuro. Buena opción para regalar.', '["assets/img/demo/reloj.jpg"]', 4, 4, 'Reloj', 'Única', 'disponible', 79000, 'Destacados', NOW() - INTERVAL 18 DAY),

-- Calzado
(15, 'Tenis urbanos', 'Tenis blancos con negro para caminar todo el día con comodidad.', '["assets/img/demo/tenis.jpg"]', 5, 5, 'Tenis', '36 a 43', 'disponible', 125000, 'Destacados', NOW() - INTERVAL 1 DAY),
(16, 'Sandalias casuales', 'Sandalias de tira ancha, frescas para los días de calor.', '["assets/img/demo/sandalias.jpg"]', 5, 5, 'Sandalias', '35 a 40', 'agotado', 55000, 'Novedades', NOW() - INTERVAL 30 DAY),
(17, 'Botas casuales', 'Botas negras a la altura del tobillo, para el trabajo o para salir.', '["assets/img/demo/botas.jpg"]', 5, 5, 'Botas', '37 a 43', 'disponible', 145000, 'Destacados', NOW() - INTERVAL 12 DAY),

-- Ropa Deportiva
(18, 'Camiseta deportiva', 'Camiseta ligera que seca rápido. Para gimnasio, fútbol o ciclismo.', '["assets/img/demo/camiseta-deportiva.jpg"]', 6, 6, 'Camiseta', 'S, M, L, XL', 'disponible', 42000, 'Destacados', NOW() - INTERVAL 27 DAY),
(19, 'Pantaloneta deportiva', 'Pantaloneta fresca con cintura ajustable para entrenar con libertad.', '["assets/img/demo/pantaloneta.jpg"]', 6, 6, 'Pantaloneta', 'S, M, L, XL', 'disponible', 38000, 'Novedades', NOW() - INTERVAL 16 DAY),
(20, 'Licra deportiva', 'Licra ajustada de tela elástica que acompaña el movimiento en cada ejercicio.', '["assets/img/demo/licra.jpg"]', 6, 6, 'Licra', 'S, M, L', 'disponible', 59000, 'Destacados', NOW() - INTERVAL 2 DAY),

-- Rincón Navideño: se ven cuando el administrador aprueba el local
(21, 'Conjunto infantil para estrenar', 'Conjunto infantil con chaleco para estrenar en Navidad.', '["assets/img/demo/conjunto-infantil.jpg"]', 3, 7, 'Conjunto', '4, 6, 8, 10', 'disponible', 69000, 'Novedades', NOW() - INTERVAL 1 DAY),
(22, 'Vestido para Nochebuena', 'Vestido fresco para las reuniones de diciembre.', '["assets/img/demo/vestido.jpg"]', 1, 7, 'Vestido', 'S, M, L', 'disponible', 92000, 'Destacados', NOW() - INTERVAL 1 DAY),
(23, 'Reloj para regalar', 'Reloj de pulso metálico, listo para regalar.', '["assets/img/demo/reloj.jpg"]', 4, 7, 'Reloj', 'Única', 'disponible', 85000, 'Ofertas', NOW() - INTERVAL 1 DAY);

-- Favoritos del comprador de prueba
INSERT INTO favorito (iduser, idLocal, idProducto) VALUES
(8, 1, NULL), (8, 5, NULL),
(8, NULL, 2), (8, NULL, 15), (8, NULL, 12);

-- Notificaciones del comprador de prueba
INSERT INTO notificacion (iduser, tipoNotific, mensaje, urlDestino, estado, fecha) VALUES
(8, 'producto_nuevo', 'Nuevo producto «Tenis urbanos» en un local que tienes en favoritos.', '/galezarzal/catalogo/catalogo.php?id=15', 'no_leida', NOW() - INTERVAL 1 DAY),
(8, 'producto_nuevo', 'Nuevo producto «Vestido floral» en un local que tienes en favoritos.', '/galezarzal/catalogo/catalogo.php?id=2', 'no_leida', NOW() - INTERVAL 2 DAY),
(8, 'producto_nuevo', 'Nuevo producto «Falda casual» en un local que tienes en favoritos.', '/galezarzal/catalogo/catalogo.php?id=4', 'leida', NOW() - INTERVAL 20 DAY);

-- Mensajes de contacto para el panel de administración
INSERT INTO mensajecontacto (iduser, nombre, email, asunto, mensaje, estado, fecha) VALUES
(7, 'Marta Lozano', 'navidad@example.com', 'Aprobación de mi local', 'Buenas tardes. Ya registré mi local «Rincón Navideño» y quedó en revisión. ¿Me ayudan a aprobarlo para la temporada? Gracias.', 'nuevo', NOW() - INTERVAL 1 DAY),
(8, 'Sofia Castaño', 'comprador@example.com', 'Horario de los domingos', 'Hola. ¿Qué locales de la Galería abren los domingos? Quiero ir con mi familia.', 'nuevo', NOW() - INTERVAL 2 DAY),
(NULL, 'Julián Parra', 'julian@example.com', 'Sugerencia', 'Me gustó el mapa de la Galería, me sirvió para encontrar el puesto.', 'leido', NOW() - INTERVAL 6 DAY);

COMMIT;
