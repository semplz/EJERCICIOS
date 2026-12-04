<?php
declare(strict_types=1);

namespace Banco;

class CuentaCorriente extends Cuenta
{
    public function tipo(): string
    {
        return 'Cuenta corriente';
    }
}
