<?php
/**
 * inicio.php
 * Se incluye al principio de cada página: carga todo lo necesario.
 */
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/validaciones.php';

date_default_timezone_set('America/Mexico_City');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
