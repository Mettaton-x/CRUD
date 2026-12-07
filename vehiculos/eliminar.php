<?php
/**
 * vehiculos/eliminar.php - DELETE: eliminar un vehículo con confirmación (solo administrador).
 * Un vehículo con órdenes de servicio no se puede eliminar (la llave foránea lo impide).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT v.id_vehiculo, v.modelo, v.anio_modelo, v.matricula, c.nombre AS propietario,
            (SELECT COUNT(*) FROM servicios s WHERE s.id_vehiculo = v.id_vehiculo) AS ordenes
       FROM vehiculos v
       JOIN clientes c ON c.id_cliente = v.id_cliente
      WHERE v.id_vehiculo = :id'
);
$stmt->execute([':id' => $id]);
$vehiculo = $stmt->fetch();

if (!$vehiculo) {
    mensaje_flash('error', 'El vehículo que intentas eliminar no existe.');
    redirigir('vehiculos/index.php');
}

if ((int) $vehiculo['ordenes'] > 0) {
    mensaje_flash('error', 'No se puede eliminar el vehículo ' . $vehiculo['matricula'] . ' porque tiene '
        . $vehiculo['ordenes'] . ' orden(es) de servicio. Elimina primero esas órdenes.');
    redirigir('vehiculos/index.php');
}

if (es_envio_post()) {
    if (!csrf_verificar()) {
        mensaje_flash('error', 'La sesión del formulario caducó. No se eliminó nada.');
    } else {
        try {
            $del = $pdo->prepare('DELETE FROM vehiculos WHERE id_vehiculo = :id');
            $del->execute([':id' => $id]);
            mensaje_flash('exito', 'El vehículo ' . $vehiculo['matricula'] . ' se eliminó de forma permanente.');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                mensaje_flash('error', 'No se pudo eliminar: el vehículo tiene registros relacionados.');
            } else {
                throw $ex;
            }
        }
    }
    redirigir('vehiculos/index.php');
}

$titulo      = 'Eliminar vehículo';
$menu_activo = 'vehiculos';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="tarjeta confirmacion">
      <h1>¿Eliminar el vehículo <?= e($vehiculo['matricula']) ?>?</h1>
      <p>
        Se eliminará de forma permanente el <strong><?= e($vehiculo['modelo'] . ' ' . $vehiculo['anio_modelo']) ?></strong>
        de <?= e($vehiculo['propietario']) ?>. Esta acción no se puede deshacer.
      </p>

      <form action="<?= e(url('vehiculos/eliminar.php')) ?>" method="post" class="acciones">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <button class="boton boton--peligro" type="submit">Sí, eliminar</button>
        <a class="boton" href="<?= e(url('vehiculos/index.php')) ?>">Cancelar</a>
      </form>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
