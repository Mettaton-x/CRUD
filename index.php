<?php
/**
 * index.php - Panel principal: resumen de órdenes y las más recientes.
 */
require_once __DIR__ . '/includes/inicio.php';
requerir_login();

$pdo = conectar();

// Conteo de órdenes por estado.
$conteo = array_fill_keys(array_keys(ESTADOS), 0);
foreach ($pdo->query('SELECT estado, COUNT(*) AS total FROM servicios GROUP BY estado') as $fila) {
    $conteo[$fila['estado']] = (int) $fila['total'];
}

// Cinco órdenes más recientes.
$recientes = $pdo->query(
    'SELECT s.id_servicio, s.tipo_servicio, s.estado, s.costo_total,
            c.nombre AS cliente, v.modelo, v.anio_modelo
       FROM servicios s
       JOIN vehiculos v ON v.id_vehiculo = s.id_vehiculo
       JOIN clientes  c ON c.id_cliente  = v.id_cliente
      ORDER BY s.id_servicio DESC
      LIMIT 5'
)->fetchAll();

$usuario     = usuario_actual();
$titulo      = 'Panel principal';
$menu_activo = 'inicio';
require __DIR__ . '/includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Panel principal</h1>
        <p class="principal__descripcion">
          Bienvenido, <?= e($usuario['nombre']) ?>. Resumen de las órdenes de servicio del taller.
        </p>
      </div>
      <?php if (es_admin()): ?>
        <a class="boton boton--principal" href="<?= e(url('ordenes/nueva.php')) ?>">+ Nueva orden</a>
      <?php else: ?>
        <a class="boton boton--principal" href="<?= e(url('ordenes/index.php')) ?>">Consultar órdenes</a>
      <?php endif; ?>
    </section>

    <section class="resumen">
      <?php foreach (ESTADOS as $clave => $texto): ?>
        <a class="resumen__tarjeta resumen__tarjeta--<?= e($clave) ?>"
           href="<?= e(url('ordenes/index.php?estado=' . $clave)) ?>">
          <span class="resumen__numero"><?= $conteo[$clave] ?></span>
          <span class="resumen__texto"><?= e($texto) ?>s</span>
        </a>
      <?php endforeach; ?>
    </section>

    <h2>Órdenes recientes</h2>
    <section class="tabla-contenedor">
      <table class="tabla">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Cliente</th>
            <th>Vehículo</th>
            <th>Servicio</th>
            <th>Estado</th>
            <th>Costo</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$recientes): ?>
            <tr><td colspan="6">Todavía no hay órdenes registradas.</td></tr>
          <?php endif; ?>
          <?php foreach ($recientes as $o): ?>
            <tr>
              <td class="tabla__folio">
                <a href="<?= e(url('ordenes/ver.php?id=' . $o['id_servicio'])) ?>"><?= e(folio($o['id_servicio'])) ?></a>
              </td>
              <td><?= e($o['cliente']) ?></td>
              <td><?= e($o['modelo'] . ' ' . $o['anio_modelo']) ?></td>
              <td><?= e($o['tipo_servicio']) ?></td>
              <td><span class="estado estado--<?= e($o['estado']) ?>"><?= e(ESTADOS[$o['estado']] ?? $o['estado']) ?></span></td>
              <td><?= e(dinero($o['costo_total'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
