<?php
/**
 * ordenes/nueva.php - CREATE: registrar una orden de servicio (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();

$datos = [
    'id_vehiculo'   => '',
    'tipo_servicio' => '',
    'estado'        => 'pendiente',
    'costo_total'   => '0.00',
    'fecha'         => date('Y-m-d'),
];
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'id_vehiculo'   => post('id_vehiculo'),
            'tipo_servicio' => post('tipo_servicio'),
            'estado'        => post('estado'),
            'costo_total'   => post('costo_total'),
            'fecha'         => post('fecha'),
        ];
        $errores = validar_orden($datos, $pdo, true);

        if (!$errores) {
            $stmt = $pdo->prepare(
                'INSERT INTO servicios (id_vehiculo, tipo_servicio, estado, costo_total, fecha)
                 VALUES (:id_vehiculo, :tipo_servicio, :estado, :costo_total, :fecha)'
            );
            $stmt->execute($datos);

            mensaje_flash('exito', 'Orden ' . folio($pdo->lastInsertId()) . ' registrada correctamente.');
            redirigir('ordenes/index.php');
        }
    }
}

// Vehículos disponibles para elegir (con el nombre del propietario).
$vehiculos = $pdo->query(
    'SELECT v.id_vehiculo, v.modelo, v.anio_modelo, v.matricula, c.nombre AS cliente
       FROM vehiculos v
       JOIN clientes c ON c.id_cliente = v.id_cliente
      ORDER BY c.nombre, v.modelo'
)->fetchAll();

$accion      = url('ordenes/nueva.php');
$texto_boton = 'Guardar orden';
$titulo      = 'Registrar orden de servicio';
$menu_activo = 'nueva';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Registrar orden de servicio</h1>
        <p class="principal__descripcion">Elige el vehículo y captura el servicio solicitado. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
