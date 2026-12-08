<?php
// ============================================================
//  GALEZARZAL — Errores seguros en producción (Issue #20, RNF-03)
//
//  Lo carga includes/config.php. Garantiza dos cosas, sin depender del
//  php.ini ni del servidor web:
//    1. La persona nunca ve rutas, consultas SQL ni trazas: ve un mensaje
//       genérico con código 500.
//    2. El detalle técnico queda en el registro (registrarError()).
// ============================================================

/** HTML del mensaje genérico. Es lo único que ve la persona ante un error. */
function paginaErrorGenerica(): string {
    return '<div style="padding:2rem;font-family:sans-serif;background:#1A1A2E;color:#E94560;text-align:center;">
                <h2>No pudimos cargar la página</h2>
                <p>Estamos teniendo problemas técnicos. Intenta de nuevo en unos minutos.</p>
            </div>';
}

/**
 * Descarta lo que la página ya había escrito (para no dejar HTML a medias),
 * responde 500 y muestra solo el mensaje genérico. En consola avisa en una línea.
 */
function responderErrorInterno(): void {
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Ocurrió un error inesperado. Revisa el registro: ' . LOG_ARCHIVO . PHP_EOL);
        return;
    }
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
    }
    echo paginaErrorGenerica();
}

/** Solo la ruta, sin la parte de la consulta (?token=...): puede traer datos personales. */
function rutaDeLaPeticion(): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $ruta = parse_url($uri, PHP_URL_PATH);
    return ($_SERVER['REQUEST_METHOD'] ?? 'CLI') . ' ' . ($ruta !== null && $ruta !== false ? $ruta : '');
}

function instalarManejadoresDeError(): void {
    // Excepciones sin atrapar (por ejemplo, un error de base de datos en una página).
    set_exception_handler(function (Throwable $e): void {
        registrarError(sprintf(
            '%s: %s en %s:%d [%s] Traza: %s',
            get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(),
            rutaDeLaPeticion(), $e->getTraceAsString()
        ));
        responderErrorInterno();
    });

    // Avisos y advertencias: al registro, nunca a la pantalla.
    set_error_handler(function (int $nivel, string $mensaje, string $archivo, int $linea): bool {
        if (!(error_reporting() & $nivel)) {
            return true; // silenciado a propósito con @
        }
        registrarError("PHP[$nivel] $mensaje en $archivo:$linea [" . rutaDeLaPeticion() . ']');
        return true;
    });

    // Errores fatales (memoria agotada, etc.): no pasan por los manejadores de arriba.
    register_shutdown_function(function (): void {
        $e = error_get_last();
        $fatales = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_RECOVERABLE_ERROR];
        if ($e !== null && in_array($e['type'], $fatales, true)) {
            registrarError("PHP fatal[{$e['type']}] {$e['message']} en {$e['file']}:{$e['line']} [" . rutaDeLaPeticion() . ']');
            responderErrorInterno();
        }
    });

    // Guarda la salida de la página hasta el final: si algo falla a la mitad,
    // se descarta en vez de enviar HTML cortado. En consola no se usa (los
    // scripts hacen preguntas y necesitan escribir de inmediato).
    if (PHP_SAPI !== 'cli' && ob_get_level() === 0) {
        ob_start();
    }
}

instalarManejadoresDeError();
