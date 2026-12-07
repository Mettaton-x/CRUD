<?php
/**
 * usuarios/index.php - READ: lista y búsqueda de usuarios del sistema (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo    = conectar();
$buscar = valor_get('buscar');
$tipo   = valor_get('tipo');
$estado = valor_get('estado');

if ($tipo !== '' && !isset(TIPOS_USUARIO[$tipo])) {
    $tipo = '';
}
if (!in_array($estado, ['', '0', '1'], true)) {
    $estado = '';
}

$condiciones = [];
$params      = [];

if ($buscar !== '') {
    $condiciones[] = '(nombre LIKE :b_nombre OR usuario LIKE :b_usuario)';
    $like = '%' . addcslashes($buscar, '%_\\') . '%';
    $params[':b_nombre']  = $like;
    $params[':b_usuario'] = $like;
}
if ($tipo !== '') {
    $condiciones[]   = 'tipo_usuario = :tipo';
    $params[':tipo'] = $tipo;
}
if ($estado !== '') {
    $condiciones[]     = 'estado = :estado';
    $params[':estado'] = $estado;
}

$sql = 'SELECT id_usuario, nombre, usuario, tipo_usuario, estado FROM usuarios'
     . ($condiciones ? ' WHERE ' . implode(' AND ', $condiciones) : '')
     . ' ORDER BY id_usuario';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$usuarios = $stmt->fetchAll();

$id_propio   = (int) usuario_actual()['id_usuario'];
$titulo      = 'Usuarios del sistema';
$menu_activo = 'usuarios';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Usuarios del sistema</h1>
        <p class="principal__descripcion">Consulta, edita o elimina a los usuarios registrados.</p>
      </div>
      <a class="boton boton--principal" href="<?= e(url('usuarios/nuevo.php')) ?>">+ Nuevo usuario</a>
    </section>

    <section class="tarjeta">
      <form class="filtros" action="" method="get">
        <div class="campo">
          <label for="buscar">Buscar</label>
          <input type="text" id="buscar" name="buscar" maxlength="60"
                 value="<?= e($buscar) ?>" placeholder="Nombre o usuario">
        </div>
        <div class="campo">
          <label for="tipo">Tipo de usuario</label>
          <select id="tipo" name="tipo">
            <option value="">Todos</option>
            <?= opciones_select(TIPOS_USUARIO, $tipo) ?>
          </select>
        </div>
        <div class="campo">
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            <?= opciones_select(['1' => 'Activo', '0' => 'Inactivo'], $estado) ?>
          </select>
        </div>
        <button class="boton boton--principal" type="submit">Buscar</button>
        <a class="boton" href="<?= e(url('usuarios/index.php')) ?>">Limpiar</a>
      </form>
    </section>

    <section class="tabla-contenedor">
      <table class="tabla">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Tipo de usuario</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$usuarios): ?>
            <tr><td colspan="6">No se encontraron usuarios.</td></tr>
          <?php endif; ?>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td><?= e($u['id_usuario']) ?></td>
              <td><?= e($u['nombre']) ?></td>
              <td><?= e($u['usuario']) ?></td>
              <td><?= e(TIPOS_USUARIO[$u['tipo_usuario']] ?? $u['tipo_usuario']) ?></td>
              <td>
                <?php if ((int) $u['estado'] === 1): ?>
                  <span class="estado estado--listo">Activo</span>
                <?php else: ?>
                  <span class="estado estado--cancelado">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="tabla__acciones">
                  <a class="boton boton--chico" href="<?= e(url('usuarios/editar.php?id=' . $u['id_usuario'])) ?>">Editar</a>
                  <?php if ((int) $u['id_usuario'] !== $id_propio): ?>
                    <a class="boton boton--chico boton--peligro" href="<?= e(url('usuarios/eliminar.php?id=' . $u['id_usuario'])) ?>">Eliminar</a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
