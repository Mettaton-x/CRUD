<?php
/**
 * clientes/nuevo.php - CREATE: registrar un cliente (solo administrador).
 */
require_once __DIR__ . '/../includes/inicio.php';
requerir_admin();

$pdo     = conectar();
$datos   = ['nombre' => '', 'contacto' => '', 'metodo_pago' => ''];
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
                'INSERT INTO clientes (nombre, contacto, metodo_pago)
                 VALUES (:nombre, :contacto, :metodo_pago)'
            );
            $stmt->execute($datos);

            mensaje_flash('exito', 'El cliente "' . $datos['nombre'] . '" se registró correctamente.');
            redirigir('clientes/index.php');
        }
    }
}

$accion      = url('clientes/nuevo.php');
$texto_boton = 'Guardar cliente';
$titulo      = 'Registrar cliente';
$menu_activo = 'clientes';
require __DIR__ . '/../includes/encabezado.php';
?>

    <section class="principal__cabecera">
      <div>
        <h1>Registrar cliente</h1>
        <p class="principal__descripcion">Captura los datos del cliente. * Campos obligatorios.</p>
      </div>
    </section>

    <section class="tarjeta">
      <?php require __DIR__ . '/_formulario.php'; ?>
    </section>

<?php require __DIR__ . '/../includes/pie.php'; ?>
