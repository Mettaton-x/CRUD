<?php
/**
 * vehiculos/nuevo.php - CREATE: registrar un vehículo (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo     = conectar();
$datos   = ['modelo' => '', 'anio_modelo' => '', 'matricula' => '', 'id_cliente' => ''];
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'modelo'      => post('modelo'),
            'anio_modelo' => post('anio_modelo'),
            'matricula'   => strtoupper(post('matricula')),   // las placas se guardan en mayúsculas
            'id_cliente'  => post('id_cliente'),
        ];
        $errores = validar_vehiculo($datos, $pdo);

        if (!$errores) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO vehiculos (modelo, anio_modelo, matricula, id_cliente)
                     VALUES (:modelo, :anio_modelo, :matricula, :id_cliente)'
                );
                $stmt->execute($datos);

                mensaje_flash('exito', 'El vehículo con placas ' . $datos['matricula'] . ' se registró correctamente.');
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
$accion      = url('vehiculos/nuevo.php');
$texto_boton = 'Guardar vehículo';
$titulo      = 'Registrar vehículo';
$menu_activo = 'vehiculos';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Registrar vehículo</h1>
        <p class="principal__descripcion">Captura los datos del vehículo. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
