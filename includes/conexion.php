<?php
/**
 * conexion.php
 * Conexión a MySQL/MariaDB usando PDO.
 *
 * Al publicar la aplicación en Internet (Etapa 9) solo se cambian
 * estas cuatro constantes por los datos que dé el servicio de hosting.
 */
const DB_HOST = 'db.fr-roub1.bengt.wasmernet.com';
const DB_NAME = 'taller_db';
const DB_USER = 'user_c8b6a1c4';
const DB_PASS = 'pw_DvMiyWQh2eUISsMvrWEBNuCf7JlfJcXg';          // XAMPP trae el usuario root sin contraseña
const DB_CHARSET = 'utf8mb4';
const DB_PORT = '20184';

/**
 * Devuelve la conexión PDO (se crea una sola vez por petición).
 */
function conectar(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // errores como excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglos asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas reales
        ]);
    } catch (PDOException $ex) {
        // El detalle técnico va al registro del servidor, no a la pantalla.
        error_log('Error de conexión: ' . $ex->getMessage());
        http_response_code(500);
        exit('No se pudo conectar con la base de datos. '
            . 'Verifica que MySQL esté encendido y los datos de includes/conexion.php.');
    }

    return $pdo;
}
