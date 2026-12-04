<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/datos.php';

$bebidaActual = leerBebida($bebidas);
$favoritas = leerFavoritas($tapas);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Preferencias</title></head>
<body>
    <h1>Mis preferencias</h1>
    <form action="guardar_preferencias.php" method="post">
        <p>
            <label>Bebida habitual
                <select name="bebida">
                    <?php foreach ($bebidas as $bebida): ?>
                        <option value="<?= e($bebida) ?>" <?= $bebida === $bebidaActual ? 'selected' : '' ?>><?= e($bebida) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>Tapas favoritas:</p>
        <?php foreach ($tapas as $id => $nombre): ?>
            <p>
                <label>
                    <input type="checkbox" name="favoritas[]" value="<?= $id ?>" <?= in_array($id, $favoritas, true) ? 'checked' : '' ?>>
                    <?= e($nombre) ?>
                </label>
            </p>
        <?php endforeach; ?>
        <button type="submit">Guardar</button>
    </form>
    <p><a href="index.php">Volver</a></p>
</body>
</html>
