<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Secreto</title></head>
<body>
    <h1>Página secreta</h1>
    <p>Solo la ve <?= e((string)$_SESSION['usuario']['correo']) ?>.</p>
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
