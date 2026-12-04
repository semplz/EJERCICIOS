<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/LibroRepositorio.php';

// COMPLETAR:
// 1. Solo POST (405 si no).
// 2. Leer titulo, anio y autor_id de $_POST; rechazar lo que no sea texto.
// 3. titulo: trim, no vacío, strlen <= 120.
//    anio: entero entre 1000 y 2100.
//    autor_id: entero positivo que EXISTA (compruébalo recorriendo listarAutores()).
// 4. Si algo falla: exit('Datos de libro no válidos.') sin insertar.
// 5. Si es correcto: guardarLibro() y redirigir a index.php (y exit).
