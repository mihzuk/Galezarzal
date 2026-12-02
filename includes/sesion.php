<?php
// ============================================================
//  GALEZARZAL — Arranque seguro de la sesión (Issue #19)
//  Todas las páginas abren la sesión con esta función, así la cookie
//  siempre lleva HttpOnly y SameSite, y Secure cuando se entra por HTTPS.
//  En localhost sin HTTPS no se pone Secure, para que el login funcione.
// ============================================================

/** ¿La petición llegó por HTTPS? (también detrás de un proxy que lo indique) */
function conexionHttps(): bool {
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') return true;
    if (($_SERVER['SERVER_PORT'] ?? '') === '443') return true;
    return strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

/** Abre la sesión (una sola vez) con la cookie configurada de forma segura. */
function iniciarSesionSegura(): void {
    if (session_status() !== PHP_SESSION_NONE) return;
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => conexionHttps(),
    ]);
    session_start();
}