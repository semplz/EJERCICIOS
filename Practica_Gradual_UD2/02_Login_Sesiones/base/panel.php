<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
// COMPLETAR: llamar a protegerPagina() y contar las visitas en $_SESSION['visitas'].
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel</title></head>
<body>
    <h1>Panel privado</h1>
    <p>Hola, <?= e((string)$_SESSION['usuario']['nombre']) ?>.</p>
    <p>Has visitado el panel <?= (int)$_SESSION['visitas'] ?> veces en esta sesión.</p>
    <p><a href="secreto.php">Ir a la página secreta</a></p>
    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
    <!-- COMPLETAR:
         - «Hola, NOMBRE.» (el nombre está en $_SESSION['usuario']['nombre']; usa e())
         - «Has visitado el panel N veces en esta sesión.»
         - enlace a secreto.php
         - formulario POST hacia logout.php con un botón «Cerrar sesión» -->
</body>
</html>
