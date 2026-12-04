<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/LibroRepositorio.php';

$repo = new LibroRepositorio(conectar());
$libros = $repo->listarLibros();
$librosConAutor = $repo->listarLibrosConAutor();
$autores = $repo->listarAutores();
$conteo = $repo->contarLibrosPorAutor();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Libros</title></head>
<body>
    <h1>Libros</h1>

    <h2>Solo libros (SQL 1)</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Título</th><th>Año</th></tr></thead>
        <tbody>
            <?php foreach ($libros as $libro): ?>
                <tr>
                    <td><?= (int)$libro['id'] ?></td>
                    <td><a href="ver.php?id=<?= (int)$libro['id'] ?>"><?= e((string)$libro['titulo']) ?></a></td>
                    <td><?= (int)$libro['anio'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Libros con autor (SQL 4)</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Año</th></tr></thead>
        <tbody>
            <?php foreach ($librosConAutor as $fila): ?>
                <tr>
                    <td><?= (int)$fila['id'] ?></td>
                    <td><?= e((string)$fila['titulo']) ?></td>
                    <td><?= e((string)$fila['autor']) ?></td>
                    <td><?= (int)$fila['anio'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Nuevo libro (SQL 3)</h2>
    <form action="guardar_libro.php" method="post">
        <p><label>Título <input type="text" name="titulo" required></label></p>
        <p><label>Año <input type="number" name="anio" required></label></p>
        <p>
            <label>Autor
                <select name="autor_id">
                    <?php foreach ($autores as $autor): ?>
                        <option value="<?= (int)$autor['id'] ?>"><?= e((string)$autor['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <button type="submit">Guardar libro</button>
    </form>

    <h2>Libros por autor (reto)</h2>
    <table border="1">
        <thead><tr><th>Autor</th><th>Total</th></tr></thead>
        <tbody>
            <?php foreach ($conteo as $fila): ?>
                <tr>
                    <td><?= e((string)$fila['nombre']) ?></td>
                    <td><?= (int)$fila['total'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
