# Ejercicio 5 · Clases y objetos

**Objetivo.** Entender qué es una clase, cómo se crean objetos, para qué sirve el constructor y por qué las propiedades son `private`. Es el apartado 1 del temario y la base del repositorio PDO del ejercicio anterior.

## Preparación

Copia `base/` a `htdocs/ej05/` y abre `http://localhost/ej05/index.php`. `index.php` ya está hecho: es el «programa de prueba» que usa tu clase.

| Archivo | Estado |
|---|---|
| `index.php` | Ya hecho. Crea objetos y llama a tus métodos. |
| `Cuenta.php` | **Completar**: la clase. |

## Requisitos

Escribe la clase `Cuenta` en `Cuenta.php`:

1. Propiedades **privadas**: `$titular` (string) y `$saldo` (float).
2. Constructor con `titular` y `saldo`; el saldo vale `0.0` por defecto.
3. Métodos para leerlas: `getTitular()` y `getSaldo()`.
4. `ingresar(float $cantidad): void`: suma al saldo. Si la cantidad es 0 o negativa, lanza `InvalidArgumentException` con el mensaje «La cantidad debe ser positiva.».
5. `retirar(float $cantidad): bool`: si hay saldo suficiente, lo resta y devuelve `true`; si no, no cambia nada y devuelve `false`. Con cantidad 0 o negativa lanza la misma excepción que `ingresar`.
6. `describir(): string`: devuelve `Cuenta de Ana: 150.00 €` (usa `sprintf('%.2f', ...)` para los dos decimales).

## Pistas

- `$this` es «este objeto». Dentro de la clase: `$this->saldo`. Fuera: `$ana->getSaldo()`.
- `new Cuenta('Ana', 100.0)` ejecuta automáticamente `__construct`.
- `private` impide `$ana->saldo = 1000000.0;` desde fuera. Eso es **encapsulación**: el saldo solo cambia por `ingresar()`/`retirar()`, que controlan las reglas.
- Constructor abreviado de PHP 8: `public function __construct(private string $titular, private float $saldo = 0.0) {}` declara y asigna las propiedades a la vez.
- `throw new InvalidArgumentException('mensaje');` lanza la excepción; `index.php` la captura con `try/catch`.

## Salida esperada de `index.php`

```
Cuenta de Ana: 150.00 €
Retirada correcta
Cuenta de Ana: 120.00 €
Saldo insuficiente
Cuenta de Ana: 120.00 €
Error: La cantidad debe ser positiva.
Cuenta de Luis: 0.00 €
```

Descomenta la última línea de `index.php` y comprueba que da un error de acceso a una propiedad privada. Vuelve a comentarla.
