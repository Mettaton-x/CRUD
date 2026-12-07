<?php
/**
 * usuarios/eliminar.php - DELETE: eliminar un usuario con confirmación (solo administrador).
 * Nadie puede eliminar su propia cuenta.
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT id_usuario, nombre, usuario, tipo_usuario FROM usuarios WHERE id_usuario = :id'
);
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    mensaje_flash('error', 'El usuario que intentas eliminar no existe.');
    redirigir('usuarios/index.php');
}

if ($id === (int) usuario_actual()['id_usuario']) {
    mensaje_flash('error', 'No puedes eliminar tu propia cuenta.');
    redirigir('usuarios/index.php');
}

if (es_envio_post()) {
    if (!csrf_verificar()) {
        mensaje_flash('error', 'La sesión del formulario caducó. No se eliminó nada.');
    } else {
        $del = $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = :id');
        $del->execute([':id' => $id]);
        mensaje_flash('exito', 'El usuario "' . $usuario['usuario'] . '" se eliminó de forma permanente.');
    }
    redirigir('usuarios/index.php');
}

$titulo      = 'Eliminar usuario';
$menu_activo = 'usuarios';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="tarjeta confirmacion">
      <h1>¿Eliminar al usuario <?= e($usuario['usuario']) ?>?</h1>
      <p>
        Se eliminará de forma permanente a <strong><?= e($usuario['nombre']) ?></strong>
        (<?= e(TIPOS_USUARIO[$usuario['tipo_usuario']] ?? $usuario['tipo_usuario']) ?>).
        Esta acción no se puede deshacer. Si solo quieres que no pueda entrar, mejor
        <a href="<?= e(url('usuarios/editar.php?id=' . $id)) ?>">márcalo como inactivo</a>.
      </p>

      <form action="<?= e(url('usuarios/eliminar.php')) ?>" method="post" class="acciones">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <button class="boton boton--peligro" type="submit">Sí, eliminar</button>
        <a class="boton" href="<?= e(url('usuarios/index.php')) ?>">Cancelar</a>
      </form>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
