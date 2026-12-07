<?php
/**
 * clientes/eliminar.php - DELETE: eliminar un cliente con confirmación (solo administrador).
 * Un cliente con vehículos registrados no se puede eliminar (la llave foránea lo impide).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT c.id_cliente, c.nombre, c.contacto, COUNT(v.id_vehiculo) AS vehiculos
       FROM clientes c
       LEFT JOIN vehiculos v ON v.id_cliente = c.id_cliente
      WHERE c.id_cliente = :id
      GROUP BY c.id_cliente, c.nombre, c.contacto'
);
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    mensaje_flash('error', 'El cliente que intentas eliminar no existe.');
    redirigir('clientes/index.php');
}

if ((int) $cliente['vehiculos'] > 0) {
    mensaje_flash('error', 'No se puede eliminar a "' . $cliente['nombre'] . '" porque tiene '
        . $cliente['vehiculos'] . ' vehículo(s) registrado(s). Elimina o reasigna primero sus vehículos.');
    redirigir('clientes/index.php');
}

if (es_envio_post()) {
    if (!csrf_verificar()) {
        mensaje_flash('error', 'La sesión del formulario caducó. No se eliminó nada.');
    } else {
        try {
            $del = $pdo->prepare('DELETE FROM clientes WHERE id_cliente = :id');
            $del->execute([':id' => $id]);
            mensaje_flash('exito', 'El cliente "' . $cliente['nombre'] . '" se eliminó de forma permanente.');
        } catch (PDOException $ex) {
            // 23000 = restricción de llave foránea (alguien le registró un vehículo justo ahora).
            if ($ex->getCode() === '23000') {
                mensaje_flash('error', 'No se pudo eliminar: el cliente tiene registros relacionados.');
            } else {
                throw $ex;
            }
        }
    }
    redirigir('clientes/index.php');
}

$titulo      = 'Eliminar cliente';
$menu_activo = 'clientes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="tarjeta confirmacion">
      <h1>¿Eliminar a <?= e($cliente['nombre']) ?>?</h1>
      <p>
        Se eliminará de forma permanente al cliente <strong><?= e($cliente['nombre']) ?></strong>
        (<?= e($cliente['contacto']) ?>). Esta acción no se puede deshacer.
      </p>

      <form action="<?= e(url('clientes/eliminar.php')) ?>" method="post" class="acciones">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <button class="boton boton--peligro" type="submit">Sí, eliminar</button>
        <a class="boton" href="<?= e(url('clientes/index.php')) ?>">Cancelar</a>
      </form>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
