<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Acceso</title></head>
<body>
    <h1>Acceso</h1>
    <!-- COMPLETAR: formulario POST hacia validar_login.php con
         correo (type="email") y clave (type="password"), ambos required, y un botón. -->
         <form action="validar_login.php" method="POST">
            <label for="email">email: 
                <input type="email" name="email" required>
            </label>
            <label for="password">password: 
                <input type="password" name="password" required>
            </label>
            <button type="submit">Enviar</button>
         </form>
</body>
</html>
