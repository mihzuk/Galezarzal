<?php
// ============================================================
//  GALEZARZAL — Chequeo de salud (Issue #24, RNF-02)
//
//  Responde en JSON si la aplicación y la base de datos están bien:
//    200  {"app":"ok","db":"ok"}
//    503  {"app":"ok","db":"error"}   (la base no responde)
//
//  Lo piden el monitor de disponibilidad (cada 5 minutos), el
//  "health check" de Docker y las pruebas de humo de la CI.
//  Nunca muestra versiones, rutas ni mensajes de error: el detalle
//  técnico va solo al registro del servidor (error_log).
//
//  A propósito NO carga includes/config.php:
//   - Si la base está caída, getDB() corta con un 500 genérico y este
//     chequeo no podría responder 503.
//   - El modo mantenimiento (RF-22) consulta la base antes de que
//     la página corra; el monitor debe poder medir la base igual.
//  Por eso lee las credenciales con las MISMAS reglas que config.php:
//  includes/config.local.php, luego variables de entorno, luego los
//  valores por defecto de desarrollo. Si cambias una regla allá, cámbiala aquí.
// ============================================================

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

/** Responde en JSON y termina. HEAD recibe solo los encabezados. */
function responderSalud(int $codigo, string $db): void {
    http_response_code($codigo);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo json_encode(['app' => 'ok', 'db' => $db]);
    }
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($metodo !== 'GET' && $metodo !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

try {
    // Ajustes locales opcionales (los mismos que lee includes/config.php)
    $local = __DIR__ . '/includes/config.local.php';
    if (is_file($local)) {
        require $local;
    }

    $valor = static function (string $nombre, string $defecto): string {
        if (defined($nombre)) {
            return (string)constant($nombre);
        }
        $env = getenv($nombre);
        return $env !== false ? $env : $defecto;
    };

    $dsn = 'mysql:host=' . $valor('DB_HOST', 'localhost')
         . ';dbname=' . $valor('DB_NAME', 'galezarzal')
         . ';charset=' . $valor('DB_CHARSET', 'utf8mb4');

    $pdo = new PDO($dsn, $valor('DB_USER', 'root'), $valor('DB_PASS', ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 3, // no dejar colgado al monitor si la base no contesta
    ]);

    // Consulta mínima: confirma que la base acepta y responde consultas
    if ((int)$pdo->query('SELECT 1')->fetchColumn() !== 1) {
        throw new RuntimeException('SELECT 1 no devolvió 1');
    }
} catch (Throwable $e) {
    error_log('salud.php: la base de datos no responde: ' . $e->getMessage());
    responderSalud(503, 'error');
}

responderSalud(200, 'ok');
