<?php
require_once __DIR__ . '/config.php';
// ============================================================
//  GALEZARZAL — Cerrar sesión
// ============================================================
require_once __DIR__ . '/sesion.php';
iniciarSesionSegura();
$_SESSION = [];
session_destroy();
header('Location: ' . BASE_PATH . '/index.php');
exit;