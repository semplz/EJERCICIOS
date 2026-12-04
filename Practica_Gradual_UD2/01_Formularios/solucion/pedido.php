<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/salsas.php';
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Nuevo pedido</title></head>
<body>
    <h1>Nuevo pedido</h1>
    <form action="recibir.php" method="post">
        <p><label>Cliente <input type="text" name="cliente" required></label></p>
        <p><label>Cantidad <input type="number" name="cantidad" min="1" max="5" required></label></p>
        <p>
            <label>Salsa
                <select name="salsa">
                    <?php foreach ($salsas as $salsa): ?>
                        <option value="<?= e($salsa) ?>"><?= e($salsa) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <button type="submit">Enviar pedido</button>
    </form>
</body>
</html>
