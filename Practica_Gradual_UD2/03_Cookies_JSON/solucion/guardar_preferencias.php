<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/datos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$bebida   = $_POST['bebida'] ?? '';
$marcadas = $_POST['favoritas'] ?? [];   // si no se marca ninguna casilla, no llega: por eso el []

// Validar la bebida y que "favoritas" sea un array.
if (!is_string($bebida) || !in_array($bebida, $bebidas, true) || !is_array($marcadas)) {
    exit('Preferencias no válidas.');
}

// Convertir cada valor a entero y comprobar que es una tapa real.
$ids = [];
foreach ($marcadas as $valor) {
    $id = is_string($valor) ? filter_var($valor, FILTER_VALIDATE_INT) : false;
    if ($id === false || !array_key_exists($id, $tapas)) {
        exit('Preferencias no válidas.');
    }
    $ids[] = $id;
}
// Sin duplicados.
if (count($ids) !== count(array_unique($ids))) {
    exit('Preferencias no válidas.');
}

// Las dos cookies, 7 días, para toda la web, no accesibles desde JavaScript.
$opciones = [
    'expires'  => time() + 7 * 24 * 60 * 60,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
];
setcookie('practica_bebida', $bebida, $opciones);
setcookie('practica_tapas', json_encode($ids), $opciones);   // [1,3]  o  []

// La cookie no estará en $_COOKIE hasta la SIGUIENTE petición: por eso se redirige.
header('Location: index.php');
exit;
