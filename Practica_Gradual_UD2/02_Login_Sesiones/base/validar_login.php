<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// COMPLETAR el proceso de inicio de sesión:
// 1. session_start() y cargar usuarios.php (require_once).
session_start();
require_once __DIR__ . '/usuarios.php';

// 2. Leer correo y clave de $_POST; rechazar datos que no sean texto.
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($email) || !is_string($password)) {
    exit('Datos de acceso no válidos.');
}
// 3. Correo: strtolower(trim(...)).
$email = strtolower(trim($email));

// 4. Buscar la cuenta en $usuarios y comprobar la clave con password_verify().
$cuenta = $usuarios[$email] ?? null;

// 5. Si falla: mostrar «Datos de acceso incorrectos.» y un enlace normal a login.php.
//    (Sin enviar errores por la URL.)
if ($cuenta === null) {
    exit('Fallo: el correo "' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '" no existe en $usuarios.');
}

if (!password_verify($password, $cuenta['password_hash'])) {
    exit('Fallo: la contraseña no coincide con el hash de $usuarios.');
}


// 6. Si acierta: session_regenerate_id(true); guardar correo y nombre en
//    $_SESSION['usuario']; redirigir a panel.php (y exit).
session_regenerate_id(true);
$_SESSION['usuario'] = [
    'correo' => $email,
    'nombre' => $cuenta['nombre'],
];
header('Location: panel.php');
exit;

