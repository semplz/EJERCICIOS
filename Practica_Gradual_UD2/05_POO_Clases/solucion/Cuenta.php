<?php
declare(strict_types=1);

class Cuenta
{
    // Promoción de propiedades en el constructor: declara y asigna a la vez.
    // "private" => solo se pueden tocar desde dentro de la clase.
    public function __construct(
        private string $titular,
        private float $saldo = 0.0
    ) {}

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

    /** Devuelve true si pudo retirar; false si no hay saldo suficiente. */
    public function retirar(float $cantidad): bool
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser positiva.');
        }
        if ($cantidad > $this->saldo) {
            return false;
        }
        $this->saldo -= $cantidad;
        return true;
    }

    public function describir(): string
    {
        return sprintf('Cuenta de %s: %.2f €', $this->titular, $this->saldo);
    }
}
