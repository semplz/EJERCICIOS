# Chuleta UD2: los patrones que se repiten

## 1. Recibir y validar un formulario

```php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido.'); }

$cliente = $_POST['cliente'] ?? '';
if (!is_string($cliente)) { exit('Datos no válidos.'); }
$cliente = trim($cliente);
if ($cliente === '' || strlen($cliente) > 60) { exit('Datos no válidos.'); }

$n = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT);   // int o false
if ($n === false || $n < 1 || $n > 5) { exit('Datos no válidos.'); }

if (!in_array($salsa, $salsas, true)) { exit('Datos no válidos.'); }   // valor dentro de una lista
```

Imprimir texto del usuario: `<?= e($texto) ?>`. Si es número, castea: `e((string)$n)`.
Redirigir: `header('Location: panel.php'); exit;`

## 2. Sesiones

```php
// Login (validar_login.php)
session_start();
if ($cuenta === null || !password_verify($clave, $cuenta['password_hash'])) { exit('Datos de acceso incorrectos.'); }
session_regenerate_id(true);
$_SESSION['usuario'] = ['correo' => $correo, 'nombre' => $cuenta['nombre']];
header('Location: panel.php'); exit;

// Página protegida (arriba del todo)
protegerPagina();            // session_start() + si no hay $_SESSION['usuario'] -> login.php

// Logout (solo POST)
session_start();
$_SESSION = [];
setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $params['path'], ...]);
session_destroy();
header('Location: login.php'); exit;
```

## 3. Cookies y JSON

```php
// Crear (antes de cualquier salida HTML)
$op = ['expires' => time() + 7*24*60*60, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
setcookie('salsa', $salsa, $op);
setcookie('favoritos', json_encode($ids), $op);       // [1,3]

// Leer (¡y validar! la cookie la controla el usuario)
$lista = json_decode($_COOKIE['favoritos'] ?? '[]', true);   // true => array
if (!is_array($lista)) { $lista = []; }

// Borrar: misma cookie, mismo path, caducidad pasada
setcookie('salsa', '', ['expires' => time() - 3600, 'path' => '/']);
```

Una cookie nueva **no está en `$_COOKIE` hasta la siguiente petición** → redirige tras crearla.
Casillas sin marcar no se envían → `$_POST['favoritos'] ?? []`.

## 4. PDO

```php
// Sin datos del usuario
$filas = $pdo->query('SELECT id, nombre FROM producto ORDER BY nombre')->fetchAll();

// Con datos del usuario: SIEMPRE prepare + execute
$stmt = $pdo->prepare('SELECT id, nombre FROM producto WHERE id = :id');
$stmt->execute(['id' => $id]);
$fila = $stmt->fetch();                      // fila o false

$stmt = $pdo->prepare('INSERT INTO pedido (cliente, producto_id) VALUES (?, ?)');
$stmt->execute([$cliente, $productoId]);

// JOIN
SELECT ped.id, prod.nombre AS producto
FROM pedido ped
INNER JOIN producto prod ON ped.producto_id = prod.id
ORDER BY ped.id DESC
```

Inyección SQL = meter datos del usuario dentro del texto del SQL. Se evita con placeholders (`:id` o `?`).

## 5. POO

```php
namespace Banco;                                  // primera sentencia del fichero
use Exception;                                    // clases globales: use o \Exception

interface Informable { public function describir(): string; }

abstract class Cuenta implements Informable {
    public function __construct(private string $titular, private float $saldo = 0.0) {}
    abstract public function tipo(): string;
}

class CuentaAhorro extends Cuenta {
    public function __construct(string $t, float $s, private float $interes) { parent::__construct($t, $s); }
    public function tipo(): string { return 'Cuenta de ahorro'; }
    public function describir(): string { return parent::describir() . ' ...'; }   // sobrescritura
}

class MiError extends Exception {}
throw new MiError('mensaje');
try { ... } catch (MiError $e) { echo $e->getMessage(); }
```

`private`: solo la propia clase. `protected`: la clase y sus hijas. `public`: todos.
`require_once` carga el fichero; `use` solo da un nombre corto.

## 6. Errores típicos

- Olvidar `exit;` después de `header('Location: ...')`.
- Usar `$_SESSION` sin `session_start()` (o llamarlo dos veces).
- Crear una cookie y leerla en la misma petición.
- Borrar una cookie con un `path` distinto al que se usó al crearla.
- `e()` con un número y `strict_types=1`: da error. Castea con `(string)`.
- Concatenar variables del usuario dentro del SQL.
- Fiarse del atributo `required` del HTML y no validar en PHP.
- En un namespace, escribir `Exception` sin `use Exception;`.

## 7. Cómo atacar un ejercicio tipo Kebab

1. Lee el enunciado entero y subraya los nombres exactos (archivos, cookies, mensajes de error).
2. Haz primero lo que desbloquea lo demás: SQL del repositorio → login → panel.
3. Un archivo cada vez; prueba en el navegador antes de pasar al siguiente.
4. Copia los mensajes de error **literalmente** del enunciado.
5. Deja para el final los detalles (favoritos, cierre completo de cookies).
