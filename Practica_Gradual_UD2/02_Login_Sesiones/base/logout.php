<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
// COMPLETAR el cierre de sesión completo:
// 1. Solo POST (405 y «Método no permitido.» si no).
// 2. session_start().
// 3. Vaciar $_SESSION ( $_SESSION = []; ).
$_SESSION = [];
// 4. Borrar la cookie de sesión: setcookie(session_name(), '', [...]) con caducidad pasada y
//    los parámetros de session_get_cookie_params() (path, domain, secure, httponly).
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?: 'Lax'
    ]);
}
// 5. session_destroy().
session_destroy();
// 6. Redirigir a login.php (y exit).
header('Location: login.php');
exit;
