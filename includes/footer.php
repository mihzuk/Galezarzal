<?php
// ============================================================
//  GALEZARZAL — Pie de página compartido
// ============================================================
require_once __DIR__ . '/configuracion.php';
?>
<footer>
  <?= htmlspecialchars(nombreSitio()) ?> — La moda de Zarzal, ahora digital
  <?php // Sin enlaces a redes: Galezarzal no tiene cuentas propias (decisión del PO, #55). ?>
</footer>
</body>
</html>