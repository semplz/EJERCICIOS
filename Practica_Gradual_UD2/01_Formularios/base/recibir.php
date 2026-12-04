<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/salsas.php';

// COMPLETAR, por este orden:
// 1. Si la petición no es POST: http_response_code(405) y exit('Método no permitido.').
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// 2. Leer cliente, cantidad y salsa de $_POST con ?? ''.
$cliente = $_POST['cliente'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$salsa = $_POST['salsa'] ?? '';

//    Si alguno no es texto (is_string), exit('Datos de pedido no válidos.').
if (!is_string($cliente) || !is_string($cantidad) || !is_string($salsa)) {
    exit('Datos de pedido no válidos.');
}

// 3. cliente: trim(); no vacío; strlen() <= 60.
$cliente = trim($cliente);
if ($cliente === '' || strlen($cliente) > 60) {
    exit('Datos de pedido no válidos.');
}

// 4. cantidad: entero entre 1 y 5 (filter_var con FILTER_VALIDATE_INT; compara con === false).
$cantidadEntera = filter_var($cantidad, FILTER_VALIDATE_INT);
if ($cantidadEntera === false || $cantidadEntera < 1 || $cantidadEntera > 5) {
    exit('Datos de pedido no válidos.');
}

// 5. salsa: exactamente una de $salsas (in_array con el tercer parámetro a true).
if (!in_array($salsa, $salsas, true)) {
    exit('Datos de pedido no válidos.');
}

// 6. Ante cualquier error: exit('Datos de pedido no válidos.').
// 7. Si todo es correcto, mostrar:
//    Pedido de X: N unidades con salsa S.   (escapando los textos del usuario con e())
echo '<p>Pedido de ' . e($cliente) . ': ' . e((string) $cantidadEntera) . ' unidades con salsa ' . e($salsa) . '.</p>';
echo '<p><a href="pedido.php">Hacer otro pedido</a></p>';
