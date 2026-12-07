<?php
/**
 * usuarios/editar.php - UPDATE: modificar un usuario (solo administrador).
 * Si la contraseña se deja en blanco, se conserva la actual.
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT id_usuario, nombre, usuario, tipo_usuario, estado FROM usuarios WHERE id_usuario = :id'
);
$stmt->execute([':id' => $id]);
$fila = $stmt->fetch();

if (!$fila) {
    mensaje_flash('error', 'El usuario que intentas modificar no existe.');
    redirigir('usuarios/index.php');
}

// Un administrador no puede quitarse a sí mismo el acceso (tipo o estado).
$es_propio = ($id === (int) usuario_actual()['id_usuario']);

$datos = [
    'nombre'       => $fila['nombre'],
    'usuario'      => $fila['usuario'],
    'tipo_usuario' => $fila['tipo_usuario'],
    'estado'       => (string) $fila['estado'],
    'password'     => '',
    'password2'    => '',
];
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'nombre'       => post('nombre'),
            'usuario'      => post('usuario'),
            'tipo_usuario' => $es_propio ? $fila['tipo_usuario'] : post('tipo_usuario'),
            'estado'       => $es_propio ? (string) $fila['estado'] : post('estado'),
            'password'     => (string) ($_POST['password'] ?? ''),
            'password2'    => (string) ($_POST['password2'] ?? ''),
        ];
        $errores = validar_usuario($datos, $pdo, $id, false);

        if (!$errores) {
            $campos = [
                'nombre'       => $datos['nombre'],
                'usuario'      => $datos['usuario'],
                'tipo_usuario' => $datos['tipo_usuario'],
                'estado'       => (int) $datos['estado'],
                'id'           => $id,
            ];
            $sql = 'UPDATE usuarios
                       SET nombre = :nombre, usuario = :usuario,
                           tipo_usuario = :tipo_usuario, estado = :estado';
            if ($datos['password'] !== '') {
                $sql .= ', password = :password';
                $campos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id_usuario = :id';

            try {
                $pdo->prepare($sql)->execute($campos);

                mensaje_flash('exito', 'Los datos del usuario se actualizaron correctamente.');
                redirigir('usuarios/index.php');
            } catch (PDOException $ex) {
                if ($ex->getCode() !== '23000') {
                    throw $ex;
                }
                $errores['usuario'] = 'Ese nombre de usuario ya está en uso.';
            }
        }
    }
}

$es_edicion  = true;
$accion      = url('usuarios/editar.php?id=' . $id);
$texto_boton = 'Guardar cambios';
$titulo      = 'Modificar usuario';
$menu_activo = 'usuarios';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Modificar usuario</h1>
        <p class="principal__descripcion">Actualiza los datos del usuario. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
