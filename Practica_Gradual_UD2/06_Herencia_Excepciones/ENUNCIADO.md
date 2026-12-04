# Ejercicio 6 · Herencia, interfaces, excepciones y namespaces

**Objetivo.** Reutilizar código con herencia, definir contratos con interfaces y clases abstractas, crear tus propias excepciones y organizar el código en namespaces. Son los apartados 2 y 3 del temario. Parte de la `Cuenta` del ejercicio 5, ahora abstracta y dividida en ficheros.

## Preparación

Copia `base/` a `htdocs/ej06/` y abre `http://localhost/ej06/index.php`. `index.php` y `src/Cuenta.php` ya están hechos: **léelos antes de empezar**.

| Archivo | Estado |
|---|---|
| `index.php` | Ya hecho. Usa las clases y comprueba el resultado. |
| `src/Cuenta.php` | Ya hecho. Clase **abstracta** que implementa `Informable`. |
| `src/Informable.php` | **Completar**: la interfaz. |
| `src/SaldoInsuficienteException.php` | **Completar**: la excepción propia. |
| `src/CuentaCorriente.php` | **Completar**: clase hija. |
| `src/CuentaAhorro.php` | **Completar**: clase hija con interés. |

Todas las clases viven en el namespace `Banco`.

## Requisitos

1. `Informable` (interfaz): declara un único método público `describir(): string`.
2. `SaldoInsuficienteException`: extiende `Exception`. Su constructor recibe `float $saldo` y `float $cantidad` y llama a `parent::__construct()` con el mensaje `Saldo insuficiente: tienes 200.00 € y intentas retirar 500.00 €.` (usa `sprintf` con `%.2f`).
3. `CuentaCorriente` extiende `Cuenta` e implementa `tipo()` devolviendo `'Cuenta corriente'`.
4. `CuentaAhorro` extiende `Cuenta`:
   - constructor con `titular`, `saldo` y un `interes` privado (porcentaje), que llama a `parent::__construct()`;
   - `tipo()` devuelve `'Cuenta de ahorro'`;
   - `aplicarInteres(): void` ingresa `saldo * interes / 100` usando los métodos de la madre (el saldo es `private` en `Cuenta`, así que no se toca directamente);
   - **sobrescribe** `describir()`: llama a `parent::describir()` y añade ` (interés 2.5%)` (usa `%.1f%%`).

## Pistas

- `class B extends A`: B hereda todo lo público y protegido de A.
- `parent::metodo()` llama a la versión de la clase madre.
- Una clase abstracta no se puede instanciar y puede obligar a sus hijas a implementar métodos (`abstract public function tipo(): string;`).
- `interface` + `implements`: la clase promete tener esos métodos. Una clase puede implementar varias interfaces, pero heredar de una sola.
- **Dentro de un namespace, las clases globales de PHP** (`Exception`, `InvalidArgumentException`) hay que importarlas con `use Exception;` o escribirlas `\Exception`. Si no, PHP las busca en `Banco\Exception` y falla.
- `require_once` carga el fichero una sola vez. `use` solo da un nombre corto: no carga nada.
- `try { ... } catch (SaldoInsuficienteException $e) { ... }` captura el error; `$e->getMessage()` da el texto.

## Salida esperada de `index.php`

```
Cuenta corriente de Ana: 200.00 €
Cuenta de ahorro de Luis: 1000.00 € (interés 2.5%)
Cuenta de ahorro de Luis: 1025.00 € (interés 2.5%)
Saldo insuficiente: tienes 200.00 € y intentas retirar 500.00 €.
¿Ana es Informable? Sí
```

Descomenta la última línea y comprueba el error al intentar instanciar una clase abstracta.
