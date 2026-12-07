<?php
/**
 * clientes/editar.php - UPDATE: modificar un cliente (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo = conectar();
$id  = id_pedido();

$stmt = $pdo->prepare('SELECT nombre, contacto, metodo_pago FROM clientes WHERE id_cliente = :id');
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    mensaje_flash('error', 'El cliente que intentas modificar no existe.');
    redirigir('clientes/index.php');
}

$datos   = $cliente;
$errores = [];

if (es_envio_post()) {
    if (!csrf_verificar()) {
        $errores['general'] = 'La sesión del formulario caducó. Intenta de nuevo.';
    } else {
        $datos = [
            'nombre'      => post('nombre'),
            'contacto'    => post('contacto'),
            'metodo_pago' => post('metodo_pago'),
        ];
        $errores = validar_cliente($datos);

        if (!$errores) {
            $stmt = $pdo->prepare(
                'UPDATE clientes
                    SET nombre = :nombre, contacto = :contacto, metodo_pago = :metodo_pago
                  WHERE id_cliente = :id'
            );
            $stmt->execute($datos + ['id' => $id]);

            mensaje_flash('exito', 'Los datos del cliente se actualizaron correctamente.');
            redirigir('clientes/index.php');
        }
    }
}

$accion      = url('clientes/editar.php?id=' . $id);
$texto_boton = 'Guardar cambios';
$titulo      = 'Modificar cliente';
$menu_activo = 'clientes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Modificar cliente</h1>
        <p class="principal__descripcion">Actualiza los datos del cliente. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
