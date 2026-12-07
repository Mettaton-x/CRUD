<?php
/**
 * funciones.php
 * Constantes y funciones de apoyo que se usan en todas las páginas.
 */

// ---------------------------------------------------------------
// Constantes del sistema
// ---------------------------------------------------------------
const NOMBRE_SISTEMA = 'Taller automotriz';
const EQUIPO = 'Emmanuel Godoy · Carlos Gaytan · Iker Gutierrez · Zaid Gonzalez';
const POR_PAGINA = 10;

// Si se agrega un estado nuevo en la base de datos (por ejemplo 'en proceso'),
// basta con agregarlo aquí.
const ESTADOS = [
    'pendiente' => 'Pendiente',
    'listo'     => 'Listo',
    'cancelado' => 'Cancelado',
];

const TIPOS_USUARIO = [
    'administrador' => 'Administrador',
    'consulta'      => 'Consulta',
];

const TIPOS_SERVICIO = [
    'Cambio de aceite',
    'Cambio de frenos',
    'Afinación mayor',
    'Revisión eléctrica',
    'Alineación y balanceo',
    'Cambio de batería',
];

const METODOS_PAGO = ['Efectivo', 'Tarjeta', 'Transferencia'];

// ---------------------------------------------------------------
// Rutas
// ---------------------------------------------------------------

/**
 * Calcula la carpeta donde está instalada la aplicación respecto a la raíz
 * del servidor. En XAMPP puede ser "/CRUD"; en public_html será "".
 */
function calcular_base_url(): string
{
    $raiz = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $doc  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));

    if ($doc !== '' && strpos($raiz, $doc) === 0) {
        return rtrim((string) substr($raiz, strlen($doc)), '/');
    }
    return '';
}

define('BASE_URL', calcular_base_url());

function url(string $ruta = ''): string
{
    return BASE_URL . '/' . ltrim($ruta, '/');
}

function redirigir(string $ruta): void
{
    header('Location: ' . url($ruta));
    exit;
}

// ---------------------------------------------------------------
// Salida y entrada de datos
// ---------------------------------------------------------------

/** Escapa texto para mostrarlo en HTML (evita XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Lee un campo de $_POST como texto sin espacios sobrantes. */
function post(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

/** Lee un parámetro de $_GET como texto sin espacios sobrantes. */
function valor_get(string $campo): string
{
    $valor = $_GET[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

/** Lee el parámetro "id" (de la URL o del formulario); 0 si no es válido. */
function id_pedido(): int
{
    $valor = $_GET['id'] ?? $_POST['id'] ?? 0;
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : (int) $id;
}

function es_envio_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

// ---------------------------------------------------------------
// Formato
// ---------------------------------------------------------------

function folio($id): string
{
    return 'OS-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

function dinero($cantidad): string
{
    return '$' . number_format((float) $cantidad, 2);
}

function fecha_mx(string $fecha): string
{
    $f = DateTime::createFromFormat('Y-m-d', $fecha);
    return $f ? $f->format('d/m/Y') : $fecha;
}

function fecha_valida(string $fecha): bool
{
    $f = DateTime::createFromFormat('Y-m-d', $fecha);
    return $f !== false && $f->format('Y-m-d') === $fecha;
}

/** Genera las etiquetas <option> de un <select>. $lista = [valor => texto]. */
function opciones_select(array $lista, string $actual = ''): string
{
    $html = '';
    foreach ($lista as $valor => $texto) {
        $valor = (string) $valor;
        $marca = ($valor === $actual) ? ' selected' : '';
        $html .= '<option value="' . e($valor) . '"' . $marca . '>' . e($texto) . '</option>';
    }
    return $html;
}

// ---------------------------------------------------------------
// Mensajes de confirmación y error (se guardan en la sesión)
// ---------------------------------------------------------------

function mensaje_flash(string $tipo, string $texto): void
{
    $_SESSION['mensajes'][] = [$tipo, $texto];
}

function mostrar_mensajes(): void
{
    foreach ($_SESSION['mensajes'] ?? [] as [$tipo, $texto]) {
        echo '<div class="mensaje mensaje--' . e($tipo) . '" role="alert">' . e($texto) . '</div>';
    }
    unset($_SESSION['mensajes']);
}

/** Muestra el aviso general de un formulario con errores. */
function mostrar_errores_formulario(array $errores): void
{
    if (isset($errores['general'])) {
        echo '<div class="mensaje mensaje--error" role="alert">' . e($errores['general']) . '</div>';
    } elseif ($errores) {
        echo '<div class="mensaje mensaje--error" role="alert">'
            . 'Revisa los campos marcados en rojo; no se guardó nada.</div>';
    }
}

/** Texto de error debajo de un campo. */
function campo_error(array $errores, string $campo): string
{
    return isset($errores[$campo])
        ? '<p class="campo__error">' . e($errores[$campo]) . '</p>'
        : '';
}

// ---------------------------------------------------------------
// Protección CSRF (impide que otro sitio envíe formularios por el usuario)
// ---------------------------------------------------------------

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verificar(): bool
{
    $enviado = $_POST['csrf'] ?? '';
    return is_string($enviado)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $enviado);
}

// ---------------------------------------------------------------
// Paginación
// ---------------------------------------------------------------

/** Dibuja los enlaces de página conservando los filtros de la búsqueda. */
function mostrar_paginacion(int $total, int $pagina, array $filtros): void
{
    $paginas = (int) ceil($total / POR_PAGINA);
    if ($paginas <= 1) {
        return;
    }

    $filtros = array_filter($filtros, static function ($v) {
        return $v !== '';
    });

    $enlace = static function (int $n, string $texto) use ($filtros): string {
        $query = http_build_query(array_merge($filtros, ['pagina' => $n]));
        return '<a href="?' . e($query) . '">' . $texto . '</a>';
    };

    echo '<nav class="paginacion" aria-label="Paginación">';
    if ($pagina > 1) {
        echo $enlace($pagina - 1, '‹');
    }
    for ($i = 1; $i <= $paginas; $i++) {
        echo $i === $pagina
            ? '<span class="paginacion__actual">' . $i . '</span>'
            : $enlace($i, (string) $i);
    }
    if ($pagina < $paginas) {
        echo $enlace($pagina + 1, '›');
    }
    echo '</nav>';
}
