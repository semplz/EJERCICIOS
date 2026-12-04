<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Informable.php';
require_once __DIR__ . '/src/SaldoInsuficienteException.php';
require_once __DIR__ . '/src/Cuenta.php';
require_once __DIR__ . '/src/CuentaCorriente.php';
require_once __DIR__ . '/src/CuentaAhorro.php';

use Banco\CuentaAhorro;
use Banco\CuentaCorriente;
use Banco\Informable;
use Banco\SaldoInsuficienteException;

function linea(string $texto): void
{
    echo '<p>' . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . '</p>';
}

$ana = new CuentaCorriente('Ana', 200.0);
$luis = new CuentaAhorro('Luis', 1000.0, 2.5);

// Polimorfismo: misma llamada, comportamiento distinto según la clase real.
foreach ([$ana, $luis] as $cuenta) {
    linea($cuenta->describir());
}

$luis->aplicarInteres();
linea($luis->describir());

try {
    $ana->retirar(500.0);
} catch (SaldoInsuficienteException $e) {
    linea($e->getMessage());
}

linea('¿Ana es Informable? ' . ($ana instanceof Informable ? 'Sí' : 'No'));

// PRUEBA: descomenta y comprueba que PHP no deja instanciar una clase abstracta.
// $x = new \Banco\Cuenta('X');
