<?php
/**
 * usuarios/nuevo.php - CREATE: registrar un usuario del sistema (solo administrador).
 * La contraseña nunca se guarda tal cual: se cifra con password_hash().
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$datos = [
    'nombre' => '', 'usuario' => '', 'tipo_usuario' => '', 'estado' => '1',
    'password' => '', 'password2' => '',
];
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'nombre'       => post('nombre'),
            'usuario'      => post('usuario'),
            'tipo_usuario' => post('tipo_usuario'),
            'estado'       => post('estado'),
            'password'     => (string) ($_POST['password'] ?? ''),
            'password2'    => (string) ($_POST['password2'] ?? ''),
        ];
        $errores = validar_usuario($datos, $pdo, 0, true);

        if (!$errores) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO usuarios (nombre, usuario, password, tipo_usuario, estado)
                     VALUES (:nombre, :usuario, :password, :tipo_usuario, :estado)'
                );
                $stmt->execute([
                    'nombre'       => $datos['nombre'],
                    'usuario'      => $datos['usuario'],
                    'password'     => password_hash($datos['password'], PASSWORD_DEFAULT),
                    'tipo_usuario' => $datos['tipo_usuario'],
                    'estado'       => (int) $datos['estado'],
                ]);

                mensaje_flash('exito', 'El usuario "' . $datos['usuario'] . '" se registró correctamente.');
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

$es_edicion  = false;
$es_propio   = false;
$accion      = url('usuarios/nuevo.php');
$texto_boton = 'Guardar usuario';
$titulo      = 'Registrar usuario';
$menu_activo = 'usuarios';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Registrar usuario</h1>
        <p class="principal__descripcion">Da de alta a una persona que podrá ingresar al sistema. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

    <section class="tarjeta">
      <h2>Permisos por tipo de usuario</h2>
      <div class="permisos">
        <div>
          <strong>Administrador</strong>
          <ul>
            <li>Registrar, consultar, modificar y eliminar</li>
            <li>Buscar registros</li>
            <li>Administrar usuarios</li>
          </ul>
        </div>
        <div>
          <strong>Consulta</strong>
          <ul>
            <li>Consultar y buscar registros</li>
            <li>Ver detalles y usar filtros</li>
            <li>No puede registrar, modificar ni eliminar</li>
          </ul>
        </div>
      </div>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
