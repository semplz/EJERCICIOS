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
    <form action="guardar_preferencias.php">
        <p>Bebida: </p>
        <select id="salsa" name="salsa" required>
        <?php foreach ($bebidas as $bebida): ?>
                <option value="<?= e($bebida) ?>"><?= e($bebida) ?></option>
            <?php endforeach; ?>
        </select>
        <p>Tapas favoritas:</p>
        <?php foreach ($tapas as $id => $nombre): ?>
            <p>
                <label>
                    <input type="checkbox" name="favoritas[]" value="<?= $id ?>" <?= in_array($id, $favoritas, true) ? 'checked' : '' ?>>
                    <?= e($nombre) ?>
                </label>
            </p>
        <?php endforeach; ?>
    </form>
    <!-- COMPLETAR: formulario POST hacia guardar_preferencias.php con:
         - select name="bebida": un option por bebida de $bebidas; selected en $bebidaActual
         - una casilla por tapa: name="favoritas[]" value=ID; checked si el ID está en $favoritas
         - botón Guardar -->
    <p><a href="index.php">Volver</a></p>
</body>
</html>
