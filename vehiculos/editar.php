<?php
/**
 * vehiculos/editar.php - UPDATE: modificar un vehículo (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare(
    'SELECT modelo, anio_modelo, matricula, id_cliente FROM vehiculos WHERE id_vehiculo = :id'
);
$stmt->execute([':id' => $id]);
$vehiculo = $stmt->fetch();

if (!$vehiculo) {
    mensaje_flash('error', 'El vehículo que intentas modificar no existe.');
    redirigir('vehiculos/index.php');
}

$datos   = $vehiculo;
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'modelo'      => post('modelo'),
            'anio_modelo' => post('anio_modelo'),
            'matricula'   => strtoupper(post('matricula')),
            'id_cliente'  => post('id_cliente'),
        ];
        $errores = validar_vehiculo($datos, $pdo, $id);

        if (!$errores) {
            try {
                $stmt = $pdo->prepare(
                    'UPDATE vehiculos
                        SET modelo = :modelo, anio_modelo = :anio_modelo,
                            matricula = :matricula, id_cliente = :id_cliente
                      WHERE id_vehiculo = :id'
                );
                $stmt->execute($datos + ['id' => $id]);

                mensaje_flash('exito', 'Los datos del vehículo se actualizaron correctamente.');
                redirigir('vehiculos/index.php');
            } catch (PDOException $ex) {
                if ($ex->getCode() !== '23000') {
                    throw $ex;
                }
                $errores['matricula'] = 'Ya existe un vehículo con esas placas.';
            }
        }
    }
}

$clientes    = $pdo->query('SELECT id_cliente, nombre FROM clientes ORDER BY nombre')->fetchAll();
$accion      = url('vehiculos/editar.php?id=' . $id);
$texto_boton = 'Guardar cambios';
$titulo      = 'Modificar vehículo';
$menu_activo = 'vehiculos';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Modificar vehículo</h1>
        <p class="principal__descripcion">Actualiza los datos del vehículo. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
