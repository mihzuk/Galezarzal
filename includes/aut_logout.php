<?php
// ============================================================
//  GALEZARZAL — Cerrar sesión
// ============================================================
require_once __DIR__ . '/sesion.php';
iniciarSesionSegura();
$_SESSION = [];
session_destroy();
header('Location: /galezarzal/index.php');
exit;