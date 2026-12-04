<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/datos.php';

// COMPLETAR:
// 1. Solo POST (405 si no).
// 2. Leer $_POST['bebida'] ?? '' y $_POST['favoritas'] ?? [].
// 3. Validar: bebida en $bebidas; favoritas es array; cada valor es un entero que existe
//    en $tapas (filter_var + array_key_exists); sin duplicados (count vs array_unique).
//    Si algo falla: exit('Preferencias no válidas.') SIN tocar cookies.
// 4. setcookie('practica_bebida', $bebida, $opciones) y
//    setcookie('practica_tapas', json_encode($ids), $opciones)
//    con $opciones = expires (7 días), path '/', httponly true, samesite 'Lax'.
// 5. Redirigir a index.php (y exit).
