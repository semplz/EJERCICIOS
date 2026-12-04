<?php
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

// Borrar = enviar la cookie con caducidad en el pasado y el MISMO path con el que se creó.
foreach (['practica_bebida', 'practica_tapas'] as $nombre) {
    setcookie($nombre, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
header('Location: index.php');
exit;
