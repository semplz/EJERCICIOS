<?php
declare(strict_types=1);

namespace Banco;

use Exception; // dentro de un namespace, las clases globales de PHP se importan (o se escriben \Exception)

class SaldoInsuficienteException extends Exception
{
    public function __construct(float $saldo, float $cantidad)
    {
        parent::__construct(sprintf(
            'Saldo insuficiente: tienes %.2f € y intentas retirar %.2f €.',
            $saldo,
            $cantidad
        ));
    }
}
