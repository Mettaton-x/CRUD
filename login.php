<?php
/**
 * login.php - Control de acceso con usuario y contraseña.
 */
require_once __DIR__ . '/includes/inicio.php';

// Quien ya inició sesión no necesita ver el formulario.
if (usuario_actual() !== null) {
    redirigir('index.php');
}

// Hash de relleno: se compara aunque el usuario no exista para que
// la respuesta tarde lo mismo y no revele qué usuarios existen.
const HASH_RELLENO = '$2y$10$hG6xWn7.fQvBmc1pqljYb.k524bVR/SSMdyyI.07WxBiERFqRlYqm';

$error   = '';
$usuario = '';

if (es_envio_post()) {
    $usuario  = post('usuario');
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_verificar()) {
        $error = 'La sesión del formulario caducó. Intenta de nuevo.';
    } elseif ($usuario === '' || $password === '') {
        $error = 'Escribe tu usuario y tu contraseña.';
    } else {
        $pdo  = conectar();
        $stmt = $pdo->prepare(
            'SELECT id_usuario, password FROM usuarios WHERE usuario = :usuario AND estado = 1'
        );
        $stmt->execute([':usuario' => $usuario]);
        $fila = $stmt->fetch();

        $hash = $fila ? $fila['password'] : HASH_RELLENO;
        if (password_verify($password, $hash) && $fila) {
            iniciar_sesion((int) $fila['id_usuario']);
            redirigir('index.php');
        }
        $error = 'Usuario o contraseña incorrectos.';
    }
}

$titulo   = 'Iniciar sesión';
$sin_menu = true;
require __DIR__ . '/includes/encabezado.php';
?>

    <section class="tarjeta acceso">
      <h1>Iniciar sesión</h1>
      <p class="principal__descripcion">Ingresa tus credenciales para continuar.</p>

      <?php if ($error !== ''): ?>
        <div class="mensaje mensaje--error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form class="formulario" action="<?= e(url('login.php')) ?>" method="post">
        <?= csrf_campo() ?>
        <div class="campo">
          <label for="usuario">Usuario</label>
          <input type="text" id="usuario" name="usuario" maxlength="25"
                 value="<?= e($usuario) ?>" placeholder="Escribe tu usuario"
                 autocomplete="username" required autofocus>
        </div>
        <div class="campo">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" maxlength="72"
                 autocomplete="current-password" required>
        </div>
        <div class="campo">
          <button class="boton boton--principal" type="submit">Ingresar</button>
        </div>
      </form>

      <p class="ayuda">Acceso solo para personal autorizado del taller.</p>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
