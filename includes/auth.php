<?php
/**
 * auth.php
 * Sesiones, inicio/cierre de sesión y control de acceso por tipo de usuario.
 */

// Cookie de sesión más segura y sesión iniciada una sola vez.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Devuelve los datos del usuario con sesión activa, o null si no hay.
 * Se consulta la base de datos en cada petición para que un cambio de
 * permisos o una baja del usuario surta efecto de inmediato.
 */
function usuario_actual(): ?array
{
    static $usuario = false;

    if ($usuario !== false) {
        return $usuario;
    }

    $usuario = null;
    if (!empty($_SESSION['id_usuario'])) {
        $stmt = conectar()->prepare(
            'SELECT id_usuario, nombre, usuario, tipo_usuario
               FROM usuarios
              WHERE id_usuario = :id AND estado = 1'
        );
        $stmt->execute([':id' => $_SESSION['id_usuario']]);
        $fila = $stmt->fetch();

        if ($fila) {
            $usuario = $fila;
        } else {
            unset($_SESSION['id_usuario']);
        }
    }

    return $usuario;
}

function es_admin(): bool
{
    $u = usuario_actual();
    return $u !== null && $u['tipo_usuario'] === 'administrador';
}

/** Cualquier página interna exige haber iniciado sesión. */
function requerir_login(): void
{
    if (usuario_actual() === null) {
        redirigir('login.php');
    }
}

/** Las páginas que crean, modifican o eliminan exigen ser administrador. */
function requerir_admin(): void
{
    requerir_login();
    if (!es_admin()) {
        mensaje_flash('error', 'No tienes permiso para realizar esta acción.');
        redirigir('index.php');
    }
}

function iniciar_sesion(int $id_usuario): void
{
    session_regenerate_id(true);       // evita fijación de sesión
    unset($_SESSION['csrf']);
    $_SESSION['id_usuario'] = $id_usuario;
}

function cerrar_sesion(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
