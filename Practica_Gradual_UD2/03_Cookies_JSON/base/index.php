<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/datos.php';

$bebida = leerBebida($bebidas);
$favoritas = leerFavoritas($tapas);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Bar de tapas</title></head>
<body>
    <h1>Bar de tapas</h1>
    <!-- COMPLETAR: «Bebida habitual: X» (con e()) -->
    <table border="1">
        <thead><tr><th>ID</th><th>Tapa</th><th>Favorita</th></tr></thead>
        <tbody>
            <!-- COMPLETAR: foreach sobre $tapas (id => nombre). Columna Favorita: Sí/No (in_array con true). -->
             
        </tbody>
    </table>
    <p><a href="preferencias.php">Cambiar preferencias</a></p>
    <!-- COMPLETAR: formulario POST hacia borrar.php con botón «Borrar preferencias» -->
</body>
</html>
