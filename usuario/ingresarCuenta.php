<?php
// ============================================================
//  GALEZARZAL — Iniciar sesión / Crear cuenta
// ============================================================
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/aut_verifica.php';
require_once __DIR__ . '/../includes/aut_visualizar_error.php';
require_once __DIR__ . '/../includes/validaciones.php';
require_once __DIR__ . '/../includes/configuracion.php';
require_once __DIR__ . '/../includes/sesion.php';

if (sesionActiva()) {
    header('Location: ' . BASE_PATH . '/index.php');
    exit;
}

$error   = '';
$exito   = '';
$tab     = $_GET['tab'] ?? 'login'; // 'login' | 'registro'
$enMantenimiento = configActiva('modo_mantenimiento');
$registroCerrado = $enMantenimiento || !configActiva('registro_abierto'); // en mantenimiento tampoco se crean cuentas

// ── POST: Iniciar sesión ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // sin trim: la contraseña puede llevar espacios

    if ($email === '' || $password === '') {
        $error = 'Completa todos los campos.';
    } else {
        $db = getDB();
        $st = $db->prepare(
            "SELECT u.*, r.nomRol
             FROM usuario u
             JOIN rol r ON r.idRol = u.idRol
             WHERE u.email = ? AND u.estado = 'activo'
             LIMIT 1"
        );
        $st->execute([$email]);
        $usuario = $st->fetch();

        if ($usuario && password_verify($password, $usuario['passwordHash'])
            && $enMantenimiento && $usuario['nomRol'] !== 'Administrador') {
            // Modo mantenimiento (RF-22): solo los administradores pueden entrar
            $error = 'El sitio está en mantenimiento. Por ahora solo pueden iniciar sesión los administradores.';
        } elseif ($usuario && password_verify($password, $usuario['passwordHash'])) {
            iniciarSesionSegura();
            session_regenerate_id(true); // nuevo id al iniciar sesión (anti session fixation)
            $_SESSION['iduser']   = $usuario['iduser'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['email']    = $usuario['email'];
            $_SESSION['nomRol']   = $usuario['nomRol'];
            $_SESSION['nombre']   = $usuario['primerNombre'];
            header('Location: ' . BASE_PATH . '/index.php');
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
    $tab = 'login';
}

// ── POST: Crear cuenta ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registro') {
    $primerNombre    = trim($_POST['primerNombre']    ?? '');
    $primerApellido  = trim($_POST['primerApellido']  ?? '');
    $username        = trim($_POST['username']        ?? '');
    $emailReg        = trim($_POST['email_reg']       ?? '');
    $celular         = trim($_POST['celular']         ?? '');
    $password        = $_POST['password_reg']         ?? '';
    $confirmPassword = $_POST['confirmPassword']      ?? '';

    // Validación en el servidor (largos, formatos y contraseña)
      $error = $registroCerrado
        ? 'El registro de nuevas cuentas está cerrado por ahora.'
        : validarDatosRegistro([
            'primerNombre'    => $primerNombre,
            'primerApellido'  => $primerApellido,
            'username'        => $username,
            'email'           => $emailReg,
            'celular'         => $celular,
            'password'        => $password,
            'confirmPassword' => $confirmPassword,
        ]);
    if ($error === '') {
        $db = getDB();
        $st = $db->prepare("SELECT COUNT(*) FROM usuario WHERE email=? OR username=?");
        $st->execute([$emailReg, $username]);
        if ($st->fetchColumn() > 0) {
            $error = 'El correo o nombre de usuario ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $db->prepare(
                "INSERT INTO usuario (username, email, passwordHash, primerNombre, primerApellido, celular, idTipDocu, idRol)
                 VALUES (?,?,?,?,?,?,1,1)"
            );
            // El celular se guarda normalizado (10 dígitos) o NULL si lo dejó vacío
            $ins->execute([$username, $emailReg, $hash, $primerNombre, $primerApellido,
                           normalizarCelular($celular) ?: null]);
            $exito = '¡Cuenta creada con éxito! Ahora puedes iniciar sesión.';
            $tab   = 'login';
        }
    }
    if ($error) $tab = 'registro';
}

$paginaActiva = '';
$tituloPagina = 'Iniciar sesión';
require_once __DIR__ . '/../includes/header.php';
?>

<section style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:2rem;">
  <div style="width:100%;max-width:480px;">

    <!-- Hero auth -->
    <div style="background:var(--oscuro);color:var(--blanco);border-radius:var(--radio) var(--radio) 0 0;padding:1.75rem 2rem;text-align:center;">
      <?php if ($tab === 'login'): ?>
        <h1 style="font-size:1.5rem;">Bienvenido <span style="color:var(--rojo-texto);">de vuelta</span></h1>
      <?php else: ?>
        <h1 style="font-size:1.5rem;">Únete gratis y <span style="color:var(--rojo-texto);">guarda tus favoritos</span></h1>
      <?php endif; ?>
      <p style="color:#aaa;font-size:.88rem;margin-top:.3rem;">La vitrina digital de la moda local de Zarzal</p>
    </div>

    <!-- Tabs -->
    <div style="display:flex;background:var(--crema);border-bottom:2px solid #ddd;">
      <a href="?tab=login"
         style="flex:1;text-align:center;padding:.75rem;font-weight:600;font-size:.95rem;
                <?= $tab==='login' ? 'background:var(--blanco);border-bottom:3px solid var(--rojo);color:var(--rojo-texto);' : 'color:#888;' ?>">
        Iniciar sesión
      </a>
      <a href="?tab=registro"
         style="flex:1;text-align:center;padding:.75rem;font-weight:600;font-size:.95rem;
                <?= $tab==='registro' ? 'background:var(--blanco);border-bottom:3px solid var(--rojo);color:var(--rojo-texto);' : 'color:#888;' ?>">
        Crear cuenta
      </a>
    </div>

    <div style="background:var(--blanco);border-radius:0 0 var(--radio) var(--radio);padding:2rem;box-shadow:var(--sombra);">

      <?php if ($error): ?>
        <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($exito): ?>
        <div class="alerta alerta-exito"><?= htmlspecialchars($exito) ?></div>
      <?php endif; ?>
      <?php $flash = getFlash(); if ($flash): ?>
        <div class="alerta alerta-<?= $flash['tipo'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
      <?php endif; ?>

      <?php if ($tab === 'login'): ?>
      <!-- LOGIN -->
      <form method="POST">
        <input type="hidden" name="accion" value="login">
        <div class="form-group">
          <label for="campo-email">Correo electrónico</label>
          <input id="campo-email" type="email" name="email" placeholder="tucorreo@correo.com" maxlength="100" required>
        </div>
        <div class="form-group">
          <label for="campo-password">Contraseña</label>
          <input id="campo-password" type="password" name="password" placeholder="········" maxlength="72" required>
        </div>
        <button type="submit" class="btn-primary w-full" style="margin-top:.5rem;">Iniciar sesión</button>
        <p style="text-align:center;margin-top:.75rem;font-size:.85rem;">
          <a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/usuario/olvidoContrasena.php" style="color:var(--rojo-texto);">¿Olvidaste tu contraseña? Restablecer</a>
        </p>
      </form>

     <?php else: ?>
      <!-- REGISTRO inline -->
      <?php if ($registroCerrado): ?>
        <div class="alerta alerta-info">El registro de nuevas cuentas está cerrado por ahora. Inténtalo más adelante.</div>
      <?php else: ?>
      <p style="font-size:.88rem;color:var(--gris-texto);margin-bottom:1.25rem;">
        Regístrate como comprador para guardar favoritos y contactar vendedores.
      </p>
      <form method="POST">
        <input type="hidden" name="accion" value="registro">
        <div class="form-row">
          <div class="form-group">
            <label for="campo-primerNombre">Nombres *</label>
            <input id="campo-primerNombre" type="text" name="primerNombre" placeholder="María" required minlength="2" maxlength="50"
                   value="<?= htmlspecialchars($_POST['primerNombre'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label for="campo-primerApellido">Apellidos *</label>
            <input id="campo-primerApellido" type="text" name="primerApellido" placeholder="Ospina" required minlength="2" maxlength="50"
                   value="<?= htmlspecialchars($_POST['primerApellido'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label for="campo-username">Usuario *</label>
          <input id="campo-username" type="text" name="username" placeholder="mariaospina" required minlength="3" maxlength="30"
                 pattern="[A-Za-z0-9._]+" title="Letras, números, punto y guion bajo. Sin espacios."
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="campo-email_reg">Correo electrónico *</label>
          <input id="campo-email_reg" type="email" name="email_reg" placeholder="tu@correo.com" required maxlength="100"
                 value="<?= htmlspecialchars($_POST['email_reg'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="campo-celular">Teléfono</label>
          <input id="campo-celular" type="tel" name="celular" placeholder="+57 300 123 4567" maxlength="20"
                 pattern="(\+?57[\s\-]?)?3\d{2}[\s\-]?\d{3}[\s\-]?\d{4}"
                 title="Celular colombiano de 10 dígitos que empiece por 3. Ej: 300 123 4567"
                 value="<?= htmlspecialchars($_POST['celular'] ?? '') ?>">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="campo-password_reg">Contraseña *</label>
            <input id="campo-password_reg" type="password" name="password_reg" placeholder="········" required minlength="6" maxlength="72">
          </div>
          <div class="form-group">
            <label for="campo-confirmPassword">Confirmar contraseña *</label>
            <input id="campo-confirmPassword" type="password" name="confirmPassword" placeholder="········" required minlength="6" maxlength="72">
          </div>
        </div>
        <button type="submit" class="btn-primary w-full">Crear mi cuenta</button>
      </form>
      <?php endif; ?>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>