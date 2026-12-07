<?php
/**
 * validaciones.php
 * Cada función recibe los datos ya limpios y devuelve un arreglo de errores
 * [campo => mensaje]. Si el arreglo está vacío, los datos son válidos.
 * La validación del servidor es la que cuenta: la del navegador se puede saltar.
 */

function longitud(string $texto): int
{
    return function_exists('mb_strlen') ? mb_strlen($texto, 'UTF-8') : strlen($texto);
}

// ---------------------------------------------------------------
// Clientes
// ---------------------------------------------------------------
function validar_cliente(array $d): array
{
    $errores = [];

    if ($d['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (longitud($d['nombre']) < 3 || longitud($d['nombre']) > 60) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 60 caracteres.';
    } elseif (!preg_match('/^[\p{L}\p{M}][\p{L}\p{M} .\'-]*$/u', $d['nombre'])) {
        $errores['nombre'] = 'El nombre solo puede llevar letras, espacios, punto, apóstrofo y guion.';
    }

    $digitos = preg_match_all('/\d/', $d['contacto']);
    if ($d['contacto'] === '') {
        $errores['contacto'] = 'El teléfono o correo es obligatorio.';
    } elseif (longitud($d['contacto']) > 100) {
        $errores['contacto'] = 'El contacto no puede pasar de 100 caracteres.';
    } elseif (!filter_var($d['contacto'], FILTER_VALIDATE_EMAIL)
        && !(preg_match('/^[0-9 +().\-]+$/', $d['contacto']) && $digitos >= 7 && $digitos <= 15)) {
        $errores['contacto'] = 'Escribe un teléfono (7 a 15 dígitos) o un correo válido.';
    }

    if (!in_array($d['metodo_pago'], METODOS_PAGO, true)) {
        $errores['metodo_pago'] = 'Selecciona un método de pago de la lista.';
    }

    return $errores;
}

// ---------------------------------------------------------------
// Vehículos
// ---------------------------------------------------------------
function validar_vehiculo(array $d, PDO $pdo, int $id_actual = 0): array
{
    $errores = [];

    if ($d['modelo'] === '') {
        $errores['modelo'] = 'La marca y el modelo son obligatorios.';
    } elseif (longitud($d['modelo']) < 2 || longitud($d['modelo']) > 50) {
        $errores['modelo'] = 'La marca y modelo deben tener entre 2 y 50 caracteres.';
    }

    $anio_max = (int) date('Y') + 1;
    if (!ctype_digit($d['anio_modelo']) || (int) $d['anio_modelo'] < 1950 || (int) $d['anio_modelo'] > $anio_max) {
        $errores['anio_modelo'] = 'El año debe estar entre 1950 y ' . $anio_max . '.';
    }

    if ($d['matricula'] === '') {
        $errores['matricula'] = 'Las placas son obligatorias.';
    } elseif (!preg_match('/^[A-Z0-9][A-Z0-9 \-]{3,14}$/', $d['matricula'])) {
        $errores['matricula'] = 'Las placas deben tener de 4 a 15 caracteres (letras, números, espacio o guion).';
    } else {
        $stmt = $pdo->prepare('SELECT 1 FROM vehiculos WHERE matricula = :matricula AND id_vehiculo <> :id');
        $stmt->execute([':matricula' => $d['matricula'], ':id' => $id_actual]);
        if ($stmt->fetchColumn()) {
            $errores['matricula'] = 'Ya existe un vehículo con esas placas.';
        }
    }

    if (!ctype_digit($d['id_cliente']) || $d['id_cliente'] === '0') {
        $errores['id_cliente'] = 'Selecciona al propietario del vehículo.';
    } else {
        $stmt = $pdo->prepare('SELECT 1 FROM clientes WHERE id_cliente = :id');
        $stmt->execute([':id' => $d['id_cliente']]);
        if (!$stmt->fetchColumn()) {
            $errores['id_cliente'] = 'El cliente seleccionado no existe.';
        }
    }

    return $errores;
}

// ---------------------------------------------------------------
// Órdenes de servicio
// ---------------------------------------------------------------
function validar_orden(array $d, PDO $pdo, bool $es_nueva): array
{
    $errores = [];

    if ($es_nueva) {
        if (!ctype_digit($d['id_vehiculo']) || $d['id_vehiculo'] === '0') {
            $errores['id_vehiculo'] = 'Selecciona el vehículo.';
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM vehiculos WHERE id_vehiculo = :id');
            $stmt->execute([':id' => $d['id_vehiculo']]);
            if (!$stmt->fetchColumn()) {
                $errores['id_vehiculo'] = 'El vehículo seleccionado no existe.';
            }
        }
    }

    if ($d['tipo_servicio'] === '') {
        $errores['tipo_servicio'] = 'El tipo de servicio es obligatorio.';
    } elseif (longitud($d['tipo_servicio']) < 3 || longitud($d['tipo_servicio']) > 60) {
        $errores['tipo_servicio'] = 'El tipo de servicio debe tener entre 3 y 60 caracteres.';
    }

    if (!isset(ESTADOS[$d['estado']])) {
        $errores['estado'] = 'Selecciona un estado válido.';
    }

    if ($d['costo_total'] === '') {
        $errores['costo_total'] = 'El costo es obligatorio (puede ser 0).';
    } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['costo_total'])) {
        $errores['costo_total'] = 'Escribe un costo válido, sin signos ni letras (máximo 2 decimales).';
    }

    if ($d['fecha'] === '') {
        $errores['fecha'] = 'La fecha es obligatoria.';
    } elseif (!fecha_valida($d['fecha'])) {
        $errores['fecha'] = 'La fecha no es válida.';
    }

    return $errores;
}

// ---------------------------------------------------------------
// Usuarios del sistema
// ---------------------------------------------------------------
function validar_usuario(array $d, PDO $pdo, int $id_actual, bool $password_obligatoria): array
{
    $errores = [];

    if ($d['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (longitud($d['nombre']) < 3 || longitud($d['nombre']) > 60) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 60 caracteres.';
    }

    if ($d['usuario'] === '') {
        $errores['usuario'] = 'El usuario es obligatorio.';
    } elseif (!preg_match('/^[A-Za-z0-9_.]{4,25}$/', $d['usuario'])) {
        $errores['usuario'] = 'El usuario debe tener de 4 a 25 caracteres: letras, números, punto o guion bajo.';
    } else {
        $stmt = $pdo->prepare('SELECT 1 FROM usuarios WHERE usuario = :usuario AND id_usuario <> :id');
        $stmt->execute([':usuario' => $d['usuario'], ':id' => $id_actual]);
        if ($stmt->fetchColumn()) {
            $errores['usuario'] = 'Ese nombre de usuario ya está en uso.';
        }
    }

    if (!isset(TIPOS_USUARIO[$d['tipo_usuario']])) {
        $errores['tipo_usuario'] = 'Selecciona el tipo de usuario.';
    }

    if (!in_array($d['estado'], ['0', '1'], true)) {
        $errores['estado'] = 'Selecciona el estado del usuario.';
    }

    if ($password_obligatoria || $d['password'] !== '') {
        if (strlen($d['password']) < 8 || strlen($d['password']) > 72) {
            $errores['password'] = 'La contraseña debe tener entre 8 y 72 caracteres.';
        } elseif ($d['password'] !== $d['password2']) {
            $errores['password2'] = 'Las contraseñas no coinciden.';
        }
    }

    return $errores;
}
