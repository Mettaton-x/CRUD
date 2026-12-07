<?php
/**
 * ordenes/eliminar.php - DELETE: eliminar una orden CANCELADA (solo administrador).
 *
 * Para evitar borrados accidentales:
 *   1. El enlace "Eliminar" solo abre una página de confirmación (no borra nada).
 *   2. El borrado se hace únicamente con un formulario POST con token CSRF.
 *   3. Solo se pueden borrar órdenes con estado "cancelado"; el servidor lo
 *      vuelve a comprobar aunque alguien escriba la URL a mano.
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT s.id_servicio, s.tipo_servicio, s.estado, s.costo_total,
            c.nombre AS cliente, v.modelo, v.anio_modelo
       FROM servicios s
       JOIN vehiculos v ON v.id_vehiculo = s.id_vehiculo
       JOIN clientes  c ON c.id_cliente  = v.id_cliente
      WHERE s.id_servicio = :id'
);
$stmt->execute([':id' => $id]);
$orden = $stmt->fetch();

if (!$orden) {
    mensaje_flash('error', 'La orden que intentas eliminar no existe.');
    redirigir('ordenes/index.php');
}

if ($orden['estado'] !== 'cancelado') {
    mensaje_flash('error', 'Solo se pueden eliminar órdenes con estado Cancelado. '
        . 'Cambia primero el estado de la orden ' . folio($id) . '.');
    redirigir('ordenes/index.php');
}

if (es_envio_post()) {
    if (!csrf_verificar()) {
        mensaje_flash('error', 'La sesión del formulario caducó. No se eliminó nada.');
    } else {
        $del = $pdo->prepare('DELETE FROM servicios WHERE id_servicio = :id AND estado = :estado');
        $del->execute([':id' => $id, ':estado' => 'cancelado']);
        mensaje_flash('exito', 'La orden ' . folio($id) . ' se eliminó de forma permanente.');
    }
    redirigir('ordenes/index.php');
}

$titulo      = 'Eliminar orden ' . folio($id);
$menu_activo = 'ordenes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="tarjeta confirmacion">
      <h1>¿Eliminar la orden <?= e(folio($id)) ?>?</h1>
      <p>
        Se eliminará de forma permanente la orden de <strong><?= e($orden['cliente']) ?></strong>
        (<?= e($orden['modelo'] . ' ' . $orden['anio_modelo']) ?> · <?= e($orden['tipo_servicio']) ?> ·
        <?= e(ESTADOS[$orden['estado']]) ?>). Esta acción no se puede deshacer.
      </p>

      <form action="<?= e(url('ordenes/eliminar.php')) ?>" method="post" class="acciones">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <button class="boton boton--peligro" type="submit">Sí, eliminar</button>
        <a class="boton" href="<?= e(url('ordenes/index.php')) ?>">Cancelar</a>
      </form>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
