<?php
/**
 * ordenes/index.php - READ: consulta de órdenes con búsqueda, filtros y paginación.
 * La pueden ver el administrador y el usuario de consulta.
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_login();

$pdo = conectar();

// --- Filtros recibidos por GET (se validan antes de usarlos) ---
$buscar = valor_get('buscar');
$estado = valor_get('estado');
$fecha  = valor_get('fecha');
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

if ($estado !== '' && !isset(ESTADOS[$estado])) {
    $estado = '';
}
if ($fecha !== '' && !fecha_valida($fecha)) {
    $fecha = '';
}

// --- Armado de la consulta con parámetros (nunca se concatena lo que escribe el usuario) ---
$condiciones = [];
$params      = [];

if ($buscar !== '') {
    $condiciones[] = '(c.nombre LIKE :b_cliente OR v.matricula LIKE :b_placas OR v.modelo LIKE :b_modelo
                       OR s.tipo_servicio LIKE :b_servicio OR s.id_servicio = :b_folio)';
    $like = '%' . addcslashes($buscar, '%_\\') . '%';   // los comodines escritos por el usuario se vuelven texto
    $params[':b_cliente']  = $like;
    $params[':b_placas']   = $like;
    $params[':b_modelo']   = $like;
    $params[':b_servicio'] = $like;
    // "OS-0048", "os48" o "48" buscan por folio.
    $params[':b_folio']    = preg_match('/^(?:OS-?)?0*(\d+)$/i', $buscar, $m) ? (int) $m[1] : 0;
}
if ($estado !== '') {
    $condiciones[]    = 's.estado = :estado';
    $params[':estado'] = $estado;
}
if ($fecha !== '') {
    $condiciones[]   = 's.fecha = :fecha';
    $params[':fecha'] = $fecha;
}

$donde = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';
$desde = 'FROM servicios s
          JOIN vehiculos v ON v.id_vehiculo = s.id_vehiculo
          JOIN clientes  c ON c.id_cliente  = v.id_cliente ' . $donde;

// Total de registros (para la paginación)
$stmt = $pdo->prepare('SELECT COUNT(*) ' . $desde);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();

$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($pagina, $paginas);
$inicio  = ($pagina - 1) * POR_PAGINA;

// Registros de la página actual
$stmt = $pdo->prepare(
    'SELECT s.id_servicio, s.tipo_servicio, s.estado, s.costo_total, s.fecha,
            c.nombre AS cliente, v.modelo, v.anio_modelo, v.matricula '
    . $desde . ' ORDER BY s.id_servicio DESC LIMIT :limite OFFSET :inicio'
);
foreach ($params as $nombre => $valor) {
    $stmt->bindValue($nombre, $valor);
}
$stmt->bindValue(':limite', POR_PAGINA, PDO::PARAM_INT);
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->execute();
$ordenes = $stmt->fetchAll();

$titulo      = 'Consulta de órdenes de servicio';
$menu_activo = 'ordenes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Consulta de órdenes de servicio</h1>
        <p class="principal__descripcion">Busca por folio, cliente o placas, y filtra por estado.</p>
      </div>
      <?php if (es_admin()): ?>
        <a class="boton boton--principal" href="<?= e(url('ordenes/nueva.php')) ?>">+ Nueva orden</a>
      <?php endif; ?>
    </section>

    <!-- Búsqueda y filtros -->
    <section class="tarjeta">
      <form class="filtros" action="" method="get">
        <div class="campo">
          <label for="buscar">Buscar</label>
          <input type="text" id="buscar" name="buscar" maxlength="60"
                 value="<?= e($buscar) ?>" placeholder="Folio, cliente o placas">
        </div>
        <div class="campo">
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            <?= opciones_select(ESTADOS, $estado) ?>
          </select>
        </div>
        <div class="campo">
          <label for="fecha">Fecha de ingreso</label>
          <input type="date" id="fecha" name="fecha" value="<?= e($fecha) ?>">
        </div>
        <button class="boton boton--principal" type="submit">Buscar</button>
        <a class="boton" href="<?= e(url('ordenes/index.php')) ?>">Limpiar</a>
      </form>
    </section>

    <!-- Tabla de órdenes -->
    <section class="tabla-contenedor">
      <table class="tabla">
        <thead>
          <tr>
            <th>Folio</th>
            <th>Cliente</th>
            <th>Vehículo</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Costo</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$ordenes): ?>
            <tr><td colspan="8">No se encontraron órdenes con esos datos.</td></tr>
          <?php endif; ?>
          <?php foreach ($ordenes as $o): ?>
            <tr>
              <td class="tabla__folio"><?= e(folio($o['id_servicio'])) ?></td>
              <td><?= e($o['cliente']) ?></td>
              <td>
                <?= e($o['modelo'] . ' ' . $o['anio_modelo']) ?>
                <small class="nota"><?= e($o['matricula']) ?></small>
              </td>
              <td><?= e($o['tipo_servicio']) ?></td>
              <td><?= e(fecha_mx($o['fecha'])) ?></td>
              <td><span class="estado estado--<?= e($o['estado']) ?>"><?= e(ESTADOS[$o['estado']] ?? $o['estado']) ?></span></td>
              <td><?= e(dinero($o['costo_total'])) ?></td>
              <td>
                <div class="tabla__acciones">
                  <a class="boton boton--chico" href="<?= e(url('ordenes/ver.php?id=' . $o['id_servicio'])) ?>">Ver</a>
                  <?php if (es_admin()): ?>
                    <a class="boton boton--chico" href="<?= e(url('ordenes/editar.php?id=' . $o['id_servicio'])) ?>">Editar</a>
                    <?php if ($o['estado'] === 'cancelado'): ?>
                      <a class="boton boton--chico boton--peligro" href="<?= e(url('ordenes/eliminar.php?id=' . $o['id_servicio'])) ?>">Eliminar</a>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <p class="nota">
      <?php if ($total > 0): ?>
        Mostrando <?= $inicio + 1 ?>–<?= $inicio + count($ordenes) ?> de <?= $total ?> órdenes.
      <?php endif; ?>
      <?php if (es_admin()): ?>
        Solo se pueden eliminar las órdenes con estado Cancelado.
      <?php endif; ?>
    </p>

    <?php mostrar_paginacion($total, $pagina, ['buscar' => $buscar, 'estado' => $estado, 'fecha' => $fecha]); ?>

<?php require __DIR__ . '/../includes/pie.php'; ?>
