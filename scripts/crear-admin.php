<?php
// ============================================================
//  GALEZARZAL — Crear el primer administrador (Issue #17)
//
//  Se ejecuta por consola, UNA vez, justo después de instalar la
//  base limpia (database/01 y 02). Crea la cuenta con rol de
//  Administrador sin tocar la base a mano:
//
//    php scripts/crear-admin.php
//
//  Pide correo, usuario, nombres y contraseña. Para usarlo sin
//  preguntas (Docker, despliegues automáticos) pasa los datos por
//  variables de entorno:
//
//    ADMIN_EMAIL, ADMIN_USERNAME, ADMIN_NOMBRE, ADMIN_APELLIDO,
//    ADMIN_PASSWORD
//
//  Si ya existe un administrador activo, se niega a crear otro
//  (para que nadie lo use como puerta trasera). Para crear uno
//  adicional a propósito, agrega --otro.
//
//  Solo funciona por consola: si alguien lo abre desde el
//  navegador, no hace nada. Usa la misma conexión de la aplicación
//  (includes/config.php), así que sirve con el usuario de permisos
//  mínimos: solo necesita SELECT e INSERT.
// ============================================================

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/validaciones.php';

function salir(string $mensaje, int $codigo = 1): void {
    fwrite($codigo === 0 ? STDOUT : STDERR, $mensaje . PHP_EOL);
    exit($codigo);
}

/** Pregunta un dato por consola. Con $oculto no muestra lo que se escribe. */
function preguntar(string $texto, bool $oculto = false): string {
    echo $texto . ': ';
    if ($oculto) {
        if (stripos(PHP_OS, 'WIN') === 0) {
            // Windows: PowerShell lee la clave sin mostrarla en pantalla
            $cmd = 'powershell -NoProfile -Command "$s = Read-Host -AsSecureString; '
                 . '[Runtime.InteropServices.Marshal]::PtrToStringAuto('
                 . '[Runtime.InteropServices.Marshal]::SecureStringToBSTR($s))"';
            $linea = shell_exec($cmd);
            echo PHP_EOL;
            if (is_string($linea)) return rtrim($linea, "\r\n");
        } else {
            shell_exec('stty -echo 2>/dev/null');
            $linea = fgets(STDIN);
            shell_exec('stty echo 2>/dev/null');
            echo PHP_EOL;
            return $linea === false ? '' : rtrim($linea, "\r\n");
        }
    }
    $linea = fgets(STDIN);
    return $linea === false ? '' : rtrim($linea, "\r\n");
}

/** Toma el dato de la variable de entorno; si no existe, lo pregunta. */
function dato(string $variable, string $pregunta, bool $oculto = false): string {
    $valor = getenv($variable);
    return ($valor !== false && $valor !== '') ? $valor : preguntar($pregunta, $oculto);
}

$permitirOtro = in_array('--otro', $argv ?? [], true);

try {
    $db = getDB();

    // 1. La base debe tener los datos de referencia (rol y tipo de documento)
    $st = $db->prepare('SELECT idRol FROM rol WHERE nomRol = ?');
    $st->execute(['Administrador']);
    $idRol = $st->fetchColumn();
    $idTipDocu = $db->query('SELECT MIN(idTipDocu) FROM tipodocumento')->fetchColumn();
    if (!$idRol || !$idTipDocu) {
        salir('Faltan los datos de referencia. Ejecuta database/02_datos_referencia.sql y vuelve a intentarlo.');
    }

    // 2. No crear un segundo administrador por accidente
    $st = $db->prepare("SELECT COUNT(*) FROM usuario WHERE idRol = ? AND estado = 'activo'");
    $st->execute([$idRol]);
    if ((int)$st->fetchColumn() > 0 && !$permitirOtro) {
        salir('Ya existe un administrador. Para crear otro a propósito, ejecuta el script con --otro.');
    }

    // 3. Datos de la cuenta
    echo 'Crear administrador de ' . APP_NAME . PHP_EOL;
    $email    = trim(dato('ADMIN_EMAIL', 'Correo electrónico'));
    $username = trim(dato('ADMIN_USERNAME', 'Usuario (letras, números, punto y guion bajo)'));
    $nombre   = trim(dato('ADMIN_NOMBRE', 'Nombre'));
    $apellido = trim(dato('ADMIN_APELLIDO', 'Apellido'));
    $password = dato('ADMIN_PASSWORD', 'Contraseña (mínimo 6 caracteres)', true);
    if (getenv('ADMIN_PASSWORD') === false || getenv('ADMIN_PASSWORD') === '') {
        $confirmar = preguntar('Repite la contraseña', true);
    } else {
        $confirmar = $password;
    }

    // 4. Las mismas validaciones que el registro normal
    $error = primerError([
        validarEmail($email),
        validarUsuario($username),
        validarNombrePersona($nombre, 'Nombre'),
        validarNombrePersona($apellido, 'Apellido'),
        validarPassword($password, $confirmar),
    ]);
    if ($error !== '') salir('No se creó el administrador: ' . $error);

    $st = $db->prepare('SELECT COUNT(*) FROM usuario WHERE email = ? OR username = ?');
    $st->execute([$email, $username]);
    if ((int)$st->fetchColumn() > 0) {
        salir('No se creó el administrador: el correo o el usuario ya está registrado.');
    }

    // 5. Crear la cuenta (contraseña con password_hash, nunca en texto plano)
    $ins = $db->prepare(
        'INSERT INTO usuario (username, email, passwordHash, primerNombre, primerApellido, idTipDocu, idRol)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $ins->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT),
                   $nombre, $apellido, $idTipDocu, $idRol]);

    salir('Listo: el administrador "' . $username . '" ya puede iniciar sesión en '
        . rtrim(APP_URL, '/') . '/usuario/ingresarCuenta.php', 0);
} catch (PDOException $e) {
    registrarError('crear-admin: ' . $e->getMessage());
    salir('No se pudo crear el administrador (error de base de datos). Revisa logs/errores.log.');
}
