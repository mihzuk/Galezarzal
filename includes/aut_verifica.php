<?php
// ============================================================
//  GALEZARZAL — Verificación de autenticación y roles
// ============================================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php'; // Protección CSRF (token en formularios POST)
require_once __DIR__ . '/sesion.php';
function sesionActiva(): bool {
    iniciarSesionSegura();
    return isset($_SESSION['iduser']);
}

function requiereLogin(string $redirigir = BASE_PATH . '/usuario/ingresarCuenta.php'): void {
    if (!sesionActiva()) {
        header('Location: ' . $redirigir);
        exit;
    }
}

function requiereRol(array $roles): void {
    requiereLogin();
    if (!in_array($_SESSION['nomRol'] ?? '', $roles, true)) {
        header('Location: ' . BASE_PATH . '/index.php?error=acceso_denegado');
        exit;
    }
}

function esAdmin(): bool {
    return sesionActiva() && ($_SESSION['nomRol'] ?? '') === 'Administrador';
}

function esVendedor(): bool {
    return sesionActiva() && ($_SESSION['nomRol'] ?? '') === 'Vendedor';
}

function usuarioActual(): array {
    iniciarSesionSegura();
    return $_SESSION ?? [];
}