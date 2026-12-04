<?php
declare(strict_types=1);
require_once __DIR__ . '/Cuenta.php';

function linea(string $texto): void
{
    echo '<p>' . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . '</p>';
}

$ana = new Cuenta('Ana', 100.0);
$ana->ingresar(50.0);
linea($ana->describir());

linea($ana->retirar(30.0) ? 'Retirada correcta' : 'Saldo insuficiente');
linea($ana->describir());

linea($ana->retirar(500.0) ? 'Retirada correcta' : 'Saldo insuficiente');
linea($ana->describir());

try {
    $ana->ingresar(-5.0);
} catch (InvalidArgumentException $e) {
    linea('Error: ' . $e->getMessage());
}

// Cada objeto tiene su propio estado:
$luis = new Cuenta('Luis');
linea($luis->describir());

// PRUEBA DE VISIBILIDAD: descomenta la línea y comprueba que PHP da un error (saldo es private).
// $ana->saldo = 1000000.0;
