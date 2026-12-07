<?php
/**
 * ordenes/editar.php - UPDATE: modificar avance, estado y costo de una orden (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

// 1. Se busca la orden. Si no existe, se regresa a la lista.
$stmt = $pdo->prepare(
    'SELECT s.id_servicio, s.tipo_servicio, s.estado, s.costo_total, s.fecha,
            c.nombre AS cliente, c.contacto, v.modelo, v.anio_modelo, v.matricula
       FROM servicios s
       JOIN vehiculos v ON v.id_vehiculo = s.id_vehiculo
       JOIN clientes  c ON c.id_cliente  = v.id_cliente
      WHERE s.id_servicio = :id'
);
$stmt->execute([':id' => $id]);
$orden = $stmt->fetch();

if (!$orden) {
    mensaje_flash('error', 'La orden que intentas modificar no existe.');
    redirigir('ordenes/index.php');
}

// 2. Valores iniciales del formulario = los que ya están guardados.
$datos = [
    'tipo_servicio' => $orden['tipo_servicio'],
    'estado'        => $orden['estado'],
    'costo_total'   => $orden['costo_total'],
    'fecha'         => $orden['fecha'],
];
$errores = [];

// 3. Si se envió el formulario, se valida y se guarda.
if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'tipo_servicio' => post('tipo_servicio'),
            'estado'        => post('estado'),
            'costo_total'   => post('costo_total'),
            'fecha'         => post('fecha'),
        ];
        $errores = validar_orden($datos, $pdo, false);

        if (!$errores) {
            $stmt = $pdo->prepare(
                'UPDATE servicios
                    SET tipo_servicio = :tipo_servicio, estado = :estado,
                        costo_total = :costo_total, fecha = :fecha
                  WHERE id_servicio = :id'
            );
            $stmt->execute($datos + ['id' => $id]);

            mensaje_flash('exito', 'Los cambios de la orden ' . folio($id) . ' se guardaron correctamente.');
            redirigir('ordenes/index.php');
        }
    }
}

$accion      = url('ordenes/editar.php?id=' . $id);
$texto_boton = 'Guardar cambios';
$titulo      = 'Modificar orden ' . folio($id);
$menu_activo = 'ordenes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Modificar orden <?= e(folio($id)) ?></h1>
        <p class="principal__descripcion">Actualiza el avance, el estado y el costo del servicio.</p>
      </div>
    </section>

    <section class="tarjeta">
      <h2>Cliente y vehículo (solo lectura)</h2>
      <dl class="detalle">
        <div><dt>Cliente</dt><dd><?= e($orden['cliente']) ?></dd></div>
        <div><dt>Contacto</dt><dd><?= e($orden['contacto']) ?></dd></div>
        <div><dt>Vehículo</dt><dd><?= e($orden['modelo'] . ' ' . $orden['anio_modelo']) ?></dd></div>
        <div><dt>Placas</dt><dd><?= e($orden['matricula']) ?></dd></div>
      </dl>
    </section>

    <section class="tarjeta">
      <h2>Avance del servicio</h2>
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
