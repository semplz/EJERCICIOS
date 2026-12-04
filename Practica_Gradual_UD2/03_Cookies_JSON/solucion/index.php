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
    <p>Bebida habitual: <strong><?= e($bebida) ?></strong></p>
    <table border="1">
        <thead><tr><th>ID</th><th>Tapa</th><th>Favorita</th></tr></thead>
        <tbody>
            <?php foreach ($tapas as $id => $nombre): ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><?= e($nombre) ?></td>
                    <td><?= in_array($id, $favoritas, true) ? 'Sí' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="preferencias.php">Cambiar preferencias</a></p>
    <form action="borrar.php" method="post">
        <button type="submit">Borrar preferencias</button>
    </form>
</body>
</html>
