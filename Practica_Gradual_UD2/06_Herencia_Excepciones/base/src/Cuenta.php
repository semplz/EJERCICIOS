<?php
declare(strict_types=1);

namespace Banco;

use InvalidArgumentException;

// Clase ABSTRACTA: no se puede instanciar con new; sirve de base para otras.
abstract class Cuenta implements Informable
{
    public function __construct(
        private string $titular,
        private float $saldo = 0.0
    ) {}

    // Método abstracto: cada hija DEBE implementarlo.
    abstract public function tipo(): string;

    public function getTitular(): string
    {
        return $this->titular;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function ingresar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        $this->saldo += $cantidad;
    }

    public function retirar(float $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        if ($cantidad > $this->saldo) {
            throw new SaldoInsuficienteException($this->saldo, $cantidad);
        }
        $this->saldo -= $cantidad;
    }

    public function describir(): string
    {
        return sprintf('%s de %s: %.2f €', $this->tipo(), $this->titular, $this->saldo);
    }
}
