<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/salsas.php';
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Nuevo pedido</title>
</head>

<body>
    <h1>Nuevo pedido</h1>
    <form action="recibir.php" method="post">
        <label for="cliente">Cliente</label>
        <input id="cliente" name="cliente" type="text" required>

        <label for="cantidad">Cantidad</label>
        <input id="cantidad" name="cantidad" type="number" required>

        <label for="salsa">Salsa</label>
        <select id="salsa" name="salsa" required>
            <option value="">Selecciona una salsa</option>
            <?php foreach ($salsas as $salsa): ?>
                <option value="<?= e($salsa) ?>"><?= e($salsa) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enviar</button>
    </form>
    <!-- COMPLETAR: formulario POST hacia recibir.php con:
         - cliente: texto (required)
         - cantidad: número (required)
         - salsa: select; crea los <option> con un foreach sobre $salsas (usa e() al imprimir)
         - botón de enviar -->
</body>

</html>