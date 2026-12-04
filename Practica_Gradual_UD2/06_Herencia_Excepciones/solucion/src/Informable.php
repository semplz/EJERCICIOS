<?php
declare(strict_types=1);

namespace Banco;

// Una interfaz es un contrato: dice QUÉ métodos debe tener una clase, no CÓMO.
interface Informable
{
    public function describir(): string;
}
