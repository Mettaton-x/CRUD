<?php
/**
 * encabezado.php
 * Estructura HTML5 común: <head>, encabezado con el nombre del sistema,
 * menú de navegación (según el tipo de usuario) y apertura del área principal.
 *
 * Variables que puede definir la página antes de incluir este archivo:
 *   $titulo       Título de la página
 *   $menu_activo  Clave de la opción del menú que se resalta
 *   $sin_menu     true en login y cierre de sesión
 */
$titulo      = $titulo ?? NOMBRE_SISTEMA;
$menu_activo = $menu_activo ?? '';
$sin_menu    = $sin_menu ?? false;
$usuario_sesion = $sin_menu ? null : usuario_actual();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> - <?= e(NOMBRE_SISTEMA) ?></title>
  <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
</head>
<body>

  <!-- ENCABEZADO -->
  <header class="encabezado">
    <div class="encabezado__marca">
      <div class="encabezado__logo">T</div>
      <div>
        <p class="encabezado__titulo"><?= e(NOMBRE_SISTEMA) ?></p>
        <p class="encabezado__subtitulo">Sistema de control de servicios</p>
      </div>
    </div>
    <?php if ($usuario_sesion): ?>
      <div class="encabezado__usuario">
        Usuario: <?= e($usuario_sesion['usuario']) ?>
        <small><?= e(TIPOS_USUARIO[$usuario_sesion['tipo_usuario']] ?? '') ?></small>
      </div>
    <?php endif; ?>
  </header>

  <?php if ($usuario_sesion): ?>
    <?php
      // Opciones del menú: la persona de consulta solo ve Inicio y Órdenes.
      $opciones = [
          'inicio'  => ['Inicio', 'index.php'],
          'ordenes' => ['Órdenes', 'ordenes/index.php'],
      ];
      if ($usuario_sesion['tipo_usuario'] === 'administrador') {
          $opciones['nueva']     = ['Nueva orden', 'ordenes/nueva.php'];
          $opciones['clientes']  = ['Clientes', 'clientes/index.php'];
          $opciones['vehiculos'] = ['Vehículos', 'vehiculos/index.php'];
          $opciones['usuarios']  = ['Usuarios', 'usuarios/index.php'];
      }
    ?>
    <!-- MENÚ DE NAVEGACIÓN -->
    <nav class="menu">
      <ul class="menu__lista">
        <?php foreach ($opciones as $clave => [$texto, $ruta]): ?>
          <li>
            <a class="menu__enlace<?= $clave === $menu_activo ? ' menu__enlace--activo' : '' ?>"
               href="<?= e(url($ruta)) ?>"><?= e($texto) ?></a>
          </li>
        <?php endforeach; ?>
        <li class="menu__salir"><a class="boton" href="<?= e(url('logout.php')) ?>">Cerrar sesión</a></li>
      </ul>
    </nav>
  <?php endif; ?>

  <!-- ÁREA PRINCIPAL -->
  <main class="principal">
    <?php mostrar_mensajes(); ?>
