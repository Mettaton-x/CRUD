<?php
/**
 * ordenes/ver.php - READ: detalle de una orden de servicio.
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_login();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT s.id_servicio, s.tipo_servicio, s.estado, s.costo_total, s.fecha,
            c.nombre AS cliente, c.contacto, c.metodo_pago,
            v.modelo, v.anio_modelo, v.matricula
       FROM servicios s
       JOIN vehiculos v ON v.id_vehiculo = s.id_vehiculo
       JOIN clientes  c ON c.id_cliente  = v.id_cliente
      WHERE s.id_servicio = :id'
);
$stmt->execute([':id' => $id]);
$o = $stmt->fetch();

if (!$o) {
    mensaje_flash('error', 'La orden solicitada no existe.');
    redirigir('ordenes/index.php');
}

$titulo      = 'Orden ' . folio($o['id_servicio']);
$menu_activo = 'ordenes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Orden <?= e(folio($o['id_servicio'])) ?></h1>
        <p class="principal__descripcion">Detalle del servicio.</p>
      </div>
      <span class="estado estado--<?= e($o['estado']) ?>"><?= e(ESTADOS[$o['estado']] ?? $o['estado']) ?></span>
    </section>

    <section class="tarjeta">
      <h2>Cliente y vehículo</h2>
      <dl class="detalle">
        <div><dt>Cliente</dt><dd><?= e($o['cliente']) ?></dd></div>
        <div><dt>Contacto</dt><dd><?= e($o['contacto']) ?></dd></div>
        <div><dt>Método de pago</dt><dd><?= e($o['metodo_pago']) ?></dd></div>
        <div><dt>Vehículo</dt><dd><?= e($o['modelo'] . ' ' . $o['anio_modelo']) ?></dd></div>
        <div><dt>Placas</dt><dd><?= e($o['matricula']) ?></dd></div>
      </dl>
    </section>

    <section class="tarjeta">
      <h2>Servicio</h2>
      <dl class="detalle">
        <div><dt>Tipo de servicio</dt><dd><?= e($o['tipo_servicio']) ?></dd></div>
        <div><dt>Fecha de registro</dt><dd><?= e(fecha_mx($o['fecha'])) ?></dd></div>
        <div><dt>Costo total</dt><dd><?= e(dinero($o['costo_total'])) ?></dd></div>
      </dl>
    </section>

    <div class="acciones">
      <?php if (es_admin()): ?>
        <a class="boton boton--principal" href="<?= e(url('ordenes/editar.php?id=' . $o['id_servicio'])) ?>">Editar orden</a>
      <?php endif; ?>
      <a class="boton" href="<?= e(url('ordenes/index.php')) ?>">Volver a la lista</a>
    </div>

<?php require __DIR__ . '/../includes/pie.php'; ?>
