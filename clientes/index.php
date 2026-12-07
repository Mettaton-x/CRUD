<?php
/**
 * clientes/index.php - READ: lista y búsqueda de clientes (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo    = conectar();
$buscar = valor_get('buscar');

$sql    = 'SELECT c.id_cliente, c.nombre, c.contacto, c.metodo_pago,
                  COUNT(v.id_vehiculo) AS vehiculos
             FROM clientes c
             LEFT JOIN vehiculos v ON v.id_cliente = c.id_cliente';
$params = [];

if ($buscar !== '') {
    $sql .= ' WHERE c.nombre LIKE :b_nombre OR c.contacto LIKE :b_contacto';
    $like = '%' . addcslashes($buscar, '%_\\') . '%';
    $params = [':b_nombre' => $like, ':b_contacto' => $like];
}
$sql .= ' GROUP BY c.id_cliente, c.nombre, c.contacto, c.metodo_pago ORDER BY c.nombre';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clientes = $stmt->fetchAll();

$titulo      = 'Clientes';
$menu_activo = 'clientes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Clientes</h1>
        <p class="principal__descripcion">Consulta, edita o elimina a los clientes registrados.</p>
      </div>
      <a class="boton boton--principal" href="<?= e(url('clientes/nuevo.php')) ?>">+ Nuevo cliente</a>
    </section>

    <section class="tarjeta">
      <form class="filtros" action="" method="get">
        <div class="campo">
          <label for="buscar">Buscar</label>
          <input type="text" id="buscar" name="buscar" maxlength="60"
                 value="<?= e($buscar) ?>" placeholder="Nombre o contacto">
        </div>
        <button class="boton boton--principal" type="submit">Buscar</button>
        <a class="boton" href="<?= e(url('clientes/index.php')) ?>">Limpiar</a>
      </form>
    </section>

    <section class="tabla-contenedor">
      <table class="tabla">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Contacto</th>
            <th>Método de pago</th>
            <th>Vehículos</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$clientes): ?>
            <tr><td colspan="6">No se encontraron clientes.</td></tr>
          <?php endif; ?>
          <?php foreach ($clientes as $c): ?>
            <tr>
              <td><?= e($c['id_cliente']) ?></td>
              <td><?= e($c['nombre']) ?></td>
              <td><?= e($c['contacto']) ?></td>
              <td><?= e($c['metodo_pago']) ?></td>
              <td><?= e($c['vehiculos']) ?></td>
              <td>
                <div class="tabla__acciones">
                  <a class="boton boton--chico" href="<?= e(url('clientes/editar.php?id=' . $c['id_cliente'])) ?>">Editar</a>
                  <a class="boton boton--chico boton--peligro" href="<?= e(url('clientes/eliminar.php?id=' . $c['id_cliente'])) ?>">Eliminar</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
