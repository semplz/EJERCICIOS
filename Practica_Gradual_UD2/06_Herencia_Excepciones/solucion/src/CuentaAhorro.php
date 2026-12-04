<?php
declare(strict_types=1);

namespace Banco;

class CuentaAhorro extends Cuenta
{
    // El constructor de la hija añade el interés y delega lo demás en el de la madre.
    public function __construct(string $titular, float $saldo, private float $interes)
    {
        parent::__construct($titular, $saldo);
    }

    public function tipo(): string
    {
        return 'Cuenta de ahorro';
    }

    public function aplicarInteres(): void
    {
        $intereses = $this->getSaldo() * $this->interes / 100;
        if ($intereses > 0) {          // ingresar() rechaza cantidades <= 0
            $this->ingresar($intereses);
        }
    }

    // Sobrescritura: reutiliza el método de la madre y le añade información.
    public function describir(): string
    {
        return parent::describir() . sprintf(' (interés %.1f%%)', $this->interes);
    }
}
