<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/salsas.php';

// 1. Solo se aceptan peticiones POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// 2. Leer los datos. "?? ''" evita errores si el campo no llega.
$cliente  = $_POST['cliente']  ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$salsa    = $_POST['salsa']    ?? '';

// Si alguien envía un array (cliente[]=x) en lugar de texto, se rechaza.
if (!is_string($cliente) || !is_string($cantidad) || !is_string($salsa)) {
    exit('Datos de pedido no válidos.');
}

// 3. Limpiar y validar.
$cliente = trim($cliente);
if ($cliente === '' || strlen($cliente) > 60) {
    exit('Datos de pedido no válidos.');
}

// filter_var devuelve el entero, o false si no es un entero.
$cantidadEntera = filter_var($cantidad, FILTER_VALIDATE_INT);
if ($cantidadEntera === false || $cantidadEntera < 1 || $cantidadEntera > 5) {
    exit('Datos de pedido no válidos.');
}

// in_array con true = comparación estricta. La salsa debe ser exactamente una de la lista.
if (!in_array($salsa, $salsas, true)) {
    exit('Datos de pedido no válidos.');
}

// 4. Todo correcto: mostrar el resultado escapando lo que escribió el usuario.
echo '<p>Pedido de ' . e($cliente) . ': ' . $cantidadEntera . ' unidades con salsa ' . e($salsa) . '.</p>';
echo '<p><a href="pedido.php">Hacer otro pedido</a></p>';
