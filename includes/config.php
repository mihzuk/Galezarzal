<?php
// ============================================================
//  GALEZARZAL — Configuración de Base de Datos
// ============================================================

// Errores (Issue #20): nunca se muestran en pantalla, sin importar el php.ini del
// servidor. El detalle va al registro (ver includes/errores.php y registrarError()).
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

// Solo HTTPS (Issue #22, RNF-10). Detrás del proxy del hosting, si la visita
// llegó por http:// se manda a https:// (301). En XAMPP no hay proxy ni
// X-Forwarded-Proto, así que localhost sigue funcionando por http.
require_once __DIR__ . '/sesion.php';
if (PHP_SAPI !== 'cli') {
    if (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'http') {
        header('Location: https://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
        exit;
    }
    if (conexionHttps()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

// Ajustes locales opcionales: se cargan PRIMERO. Lo que defina config.local.php
// (DB_HOST, DB_USER, DB_PASS, DB_NAME, APP_URL_OVERRIDE, correo...) gana sobre
// los valores por defecto de abajo. No se sube config.local.php a Git.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Valores por defecto (solo para desarrollo local con XAMPP).
// Prioridad: config.local.php > variable de entorno > valor por defecto.
// En un servidor publicado no uses root sin contraseña: defínelos en
// config.local.php o como variables de entorno (DB_HOST, DB_USER, DB_PASS, DB_NAME).
function _envODefecto(string $nombre, string $defecto): string {
    $valor = getenv($nombre);
    return $valor !== false ? $valor : $defecto;
}
if (!defined('DB_HOST'))    define('DB_HOST', _envODefecto('DB_HOST', 'localhost'));
if (!defined('DB_USER'))    define('DB_USER', _envODefecto('DB_USER', 'root'));
if (!defined('DB_PASS'))    define('DB_PASS', _envODefecto('DB_PASS', ''));
if (!defined('DB_NAME'))    define('DB_NAME', _envODefecto('DB_NAME', 'galezarzal'));
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');
if (!defined('APP_NAME'))   define('APP_NAME', 'Galezarzal');

// Configura la URL en una sola ubicación: variable de entorno APP_URL
// o constante APP_URL_OVERRIDE definida en config.local.php.
// El valor predeterminado conserva la instalación original de XAMPP.
$_appUrl = getenv('APP_URL') ?: (
    defined('APP_URL_OVERRIDE') ? APP_URL_OVERRIDE : 'http://localhost/galezarzal'
);
define('APP_URL', rtrim($_appUrl, '/'));
unset($_appUrl);

// Prefijo de rutas para enlaces, redirecciones y recursos estáticos.
define('BASE_PATH', rtrim(parse_url(APP_URL, PHP_URL_PATH) ?: '', '/'));

// Recuperación de contraseña. Por defecto (false) el enlace se envía por correo
// y NUNCA se muestra en pantalla. Solo en tu equipo, creando config.local.php,
// puede valer true: entonces no se envía correo y el enlace aparece en pantalla
// (solo si abres el sitio desde el mismo equipo) y en logs/recuperacion.log.
if (!defined('MOSTRAR_ENLACE_RECUPERACION')) {
    define('MOSTRAR_ENLACE_RECUPERACION', getenv('MOSTRAR_ENLACE_RECUPERACION') === 'true');
}

// Correo de los mensajes de contacto (RF-24). CORREO_EQUIPO: quién los recibe
// (uno o varios correos separados por coma). CORREO_REMITENTE (opcional): desde
// qué dirección sale, útil en hostings que exigen una del dominio. Se definen en
// includes/config.local.php o con variables de entorno del servidor; si
// CORREO_EQUIPO queda vacío, el mensaje se guarda igual y el aviso va a logs/errores.log.
if (!defined('CORREO_EQUIPO')) {
    define('CORREO_EQUIPO', getenv('CORREO_EQUIPO') ?: '');
}
if (!defined('CORREO_REMITENTE')) {
    define('CORREO_REMITENTE', getenv('CORREO_REMITENTE') ?: '');
}

// Carpeta del registro de errores (Issue #20). Orden:
//  1. LOG_DIR de config.local.php o variable de entorno LOG_DIR. Es lo recomendado
//     en producción: una carpeta FUERA de la carpeta pública del sitio.
//  2. /var/log/galezarzal, si existe y se puede escribir (Docker y servidores Linux).
//  3. logs/ dentro del proyecto (XAMPP). Aquí solo Apache la protege (.htaccess).
//     Si el servidor es Nginx, que ignora el .htaccess, se usa una carpeta temporal
//     fuera del sitio para no dejar el registro descargable; es un último recurso:
//     define LOG_DIR para que el registro sea permanente (docs/registros-y-errores.md).
if (!defined('LOG_DIR')) {
    $_logDir = getenv('LOG_DIR');
    if ($_logDir === false || $_logDir === '') {
        if (@is_dir('/var/log/galezarzal') && @is_writable('/var/log/galezarzal')) {
            $_logDir = '/var/log/galezarzal';
        } elseif (stripos($_SERVER['SERVER_SOFTWARE'] ?? '', 'nginx') !== false) {
            $_logDir = sys_get_temp_dir() . '/galezarzal-logs-' . substr(md5(__DIR__), 0, 8);
        } else {
            $_logDir = __DIR__ . '/../logs';
        }
    }
    define('LOG_DIR', rtrim($_logDir, '/\\'));
    unset($_logDir);
}
define('LOG_ARCHIVO', LOG_DIR . '/errores.log');

/**
 * Guarda un error técnico en el registro (LOG_DIR/errores.log).
 * El usuario nunca ve este detalle.
 */
function registrarError(string $mensaje): void {
    // Crear la carpeta si no existe (sin permisos para otros usuarios del servidor)
    if (!is_dir(LOG_DIR)) {
        @mkdir(LOG_DIR, 0750, true);
    }
    // Si la carpeta está dentro del proyecto, bloquear el acceso web (Apache 2.4).
    // Fuera del proyecto no hace falta y no se escribe nada ahí.
    $raiz = realpath(__DIR__ . '/..');
    $dir  = realpath(LOG_DIR);
    if ($raiz !== false && $dir !== false
        && strpos($dir . DIRECTORY_SEPARATOR, $raiz . DIRECTORY_SEPARATOR) === 0) {
        $ht = LOG_DIR . '/.htaccess';
        if (!file_exists($ht)) {
            @file_put_contents($ht, "Require all denied\n");
        }
    }
    // Una sola línea por error, con fecha y hora, y con un tope de largo
    $mensaje = str_replace(["\r", "\n"], ' ', $mensaje);
    if (strlen($mensaje) > 4000) {
        $mensaje = substr($mensaje, 0, 4000) . '…';
    }
    $linea = '[' . date('Y-m-d H:i:s') . '] ' . $mensaje . PHP_EOL;
    $nuevo = !is_file(LOG_ARCHIVO);
    // Si no se puede escribir el archivo, se usa el log de Apache/PHP
    if (@file_put_contents(LOG_ARCHIVO, $linea, FILE_APPEND | LOCK_EX) === false) {
        error_log($mensaje);
    } elseif ($nuevo) {
        @chmod(LOG_ARCHIVO, 0640);
    }
}

// Manejadores de errores: mensaje genérico a la persona, detalle al registro (Issue #20).
require_once __DIR__ . '/errores.php';

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // El detalle técnico va solo al log
            registrarError('Fallo de conexión a la BD: ' . $e->getMessage());
            // Al usuario se le muestra un mensaje genérico
            responderErrorInterno();
            exit(1);
        }
    }
    return $pdo;
}

// Modo mantenimiento (RF-22): al final, cuando getDB() y las funciones ya existen.
require_once __DIR__ . '/mantenimiento.php';
aplicarModoMantenimiento();
