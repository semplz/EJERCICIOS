<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// 1. Iniciar sesión y cargar los usuarios.
session_start();
require_once __DIR__ . '/usuarios.php';

// 2. Leer los datos; rechazar lo que no sea texto.
$correo = $_POST['correo'] ?? '';
$clave  = $_POST['clave'] ?? '';
if (!is_string($correo) || !is_string($clave)) {
    exit('Datos de acceso incorrectos. <a href="login.php">Volver al acceso</a>');
}

// 3. Normalizar el correo.
$correo = strtolower(trim($correo));

// 4. Buscar la cuenta y comprobar la contraseña contra el hash.
$cuenta = $usuarios[$correo] ?? null;
if ($cuenta === null || !password_verify($clave, $cuenta['password_hash'])) {
    // 5. Fallo: mensaje y enlace normal (sin enviar nada por la URL).
    exit('Datos de acceso incorrectos. <a href="login.php">Volver al acceso</a>');
}

// 6. Acierto: nuevo ID de sesión (evita fijación de sesión), guardar datos y redirigir.
session_regenerate_id(true);
$_SESSION['usuario'] = [
    'correo' => $correo,
    'nombre' => $cuenta['nombre']
];
header('Location: panel.php');
exit;
