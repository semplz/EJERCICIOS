<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/LibroRepositorio.php';

// Aquí el dato llega por GET (en la URL): ver.php?id=2
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    http_response_code(400);
    exit('Identificador no válido.');
}

$repo = new LibroRepositorio(conectar());
$libro = $repo->buscarLibro($id);

// Resultado vacío: buscarLibro() devuelve null si el ID no existe.
if ($libro === null) {
    http_response_code(404);
    exit('Libro no encontrado.');
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Libro</title></head>
<body>
    <h1><?= e((string)$libro['titulo']) ?></h1>
    <p>Año: <?= (int)$libro['anio'] ?></p>
    <p><a href="index.php">Volver</a></p>
</body>
</html>
