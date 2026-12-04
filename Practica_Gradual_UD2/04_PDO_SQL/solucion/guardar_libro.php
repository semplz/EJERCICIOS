<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/LibroRepositorio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$titulo  = $_POST['titulo'] ?? '';
$anio    = $_POST['anio'] ?? '';
$autorId = $_POST['autor_id'] ?? '';
if (!is_string($titulo) || !is_string($anio) || !is_string($autorId)) {
    exit('Datos de libro no válidos.');
}

$titulo = trim($titulo);
$anioEntero = filter_var($anio, FILTER_VALIDATE_INT);
$autorEntero = filter_var($autorId, FILTER_VALIDATE_INT);

if ($titulo === '' || strlen($titulo) > 120
    || $anioEntero === false || $anioEntero < 1000 || $anioEntero > 2100
    || $autorEntero === false || $autorEntero < 1) {
    exit('Datos de libro no válidos.');
}

$repo = new LibroRepositorio(conectar());

// El autor tiene que existir (si no, MySQL rechazaría el INSERT por la clave foránea).
$autorExiste = false;
foreach ($repo->listarAutores() as $autor) {
    if ((int)$autor['id'] === $autorEntero) {
        $autorExiste = true;
        break;
    }
}
if (!$autorExiste) {
    exit('Datos de libro no válidos.');
}

$repo->guardarLibro($titulo, $anioEntero, $autorEntero);
header('Location: index.php');
exit;
