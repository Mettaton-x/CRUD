<?php
/**
 * vehiculos/index.php - READ: lista y búsqueda de vehículos (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo    = conectar();
$buscar = valor_get('buscar');

$sql = 'SELECT v.id_vehiculo, v.modelo, v.anio_modelo, v.matricula, c.nombre AS propietario
          FROM vehiculos v
          JOIN clientes c ON c.id_cliente = v.id_cliente';
$params = [];

if ($buscar !== '') {
    $sql .= ' WHERE v.modelo LIKE :b_modelo OR v.matricula LIKE :b_placas OR c.nombre LIKE :b_cliente';
    $like = '%' . addcslashes($buscar, '%_\\') . '%';
    $params = [':b_modelo' => $like, ':b_placas' => $like, ':b_cliente' => $like];
}
$sql .= ' ORDER BY c.nombre, v.modelo';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehiculos = $stmt->fetchAll();

$titulo      = 'Vehículos';
$menu_activo = 'vehiculos';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Vehículos</h1>
        <p class="principal__descripcion">Consulta, edita o elimina los vehículos registrados.</p>
      </div>
      <a class="boton boton--principal" href="<?= e(url('vehiculos/nuevo.php')) ?>">+ Nuevo vehículo</a>
    </section>

    <section class="tarjeta">
      <form class="filtros" action="" method="get">
        <div class="campo">
          <label for="buscar">Buscar</label>
          <input type="text" id="buscar" name="buscar" maxlength="60"
                 value="<?= e($buscar) ?>" placeholder="Modelo, placas o propietario">
        </div>
        <button class="boton boton--principal" type="submit">Buscar</button>
        <a class="boton" href="<?= e(url('vehiculos/index.php')) ?>">Limpiar</a>
      </form>
    </section>

    <section class="tabla-contenedor">
      <table class="tabla">
        <thead>
          <tr>
            <th>ID</th>
            <th>Vehículo</th>
            <th>Año</th>
            <th>Placas</th>
            <th>Propietario</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$vehiculos): ?>
            <tr><td colspan="6">No se encontraron vehículos.</td></tr>
          <?php endif; ?>
          <?php foreach ($vehiculos as $v): ?>
            <tr>
              <td><?= e($v['id_vehiculo']) ?></td>
              <td><?= e($v['modelo']) ?></td>
              <td><?= e($v['anio_modelo']) ?></td>
              <td><?= e($v['matricula']) ?></td>
              <td><?= e($v['propietario']) ?></td>
              <td>
                <div class="tabla__acciones">
                  <a class="boton boton--chico" href="<?= e(url('vehiculos/editar.php?id=' . $v['id_vehiculo'])) ?>">Editar</a>
                  <a class="boton boton--chico boton--peligro" href="<?= e(url('vehiculos/eliminar.php?id=' . $v['id_vehiculo'])) ?>">Eliminar</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
