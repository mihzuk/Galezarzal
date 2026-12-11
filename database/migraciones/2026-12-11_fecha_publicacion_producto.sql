-- ============================================================
--  Fecha de publicación de cada producto (#60)
--  Para bases creadas antes de este cambio. Se puede correr
--  varias veces: si la columna ya existe no hace nada.
--  Los productos que ya estaban quedan sin fecha (no salen como
--  «Nuevo»); los que se publiquen desde ahora guardan la fecha.
-- ============================================================
USE galezarzal;

ALTER TABLE `producto`
  ADD COLUMN IF NOT EXISTS `fechaPublicacion` datetime DEFAULT NULL AFTER `seccion`;
