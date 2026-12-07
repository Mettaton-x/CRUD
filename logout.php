<?php
/**
 * logout.php - Cierra la sesión y muestra la confirmación.
 */
require_once __DIR__ . '/includes/inicio.php';

cerrar_sesion();

$titulo   = 'Sesión cerrada';
$sin_menu = true;
require __DIR__ . '/includes/encabezado.php';
?>

    <section class="tarjeta acceso acceso--centrado">
      <h1>Sesión cerrada correctamente</h1>
      <p class="principal__descripcion">
        Has salido del sistema. Gracias por usar <?= e(NOMBRE_SISTEMA) ?>.
      </p>
      <a class="boton boton--principal" href="<?= e(url('login.php')) ?>">Volver a iniciar sesión</a>
    </section>

<?php require __DIR__ . '/includes/pie.php'; ?>
