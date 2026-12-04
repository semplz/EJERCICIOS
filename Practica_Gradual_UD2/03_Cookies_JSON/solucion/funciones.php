<?php
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Devuelve la bebida de la cookie, o 'Agua' si falta o no es válida. */
function leerBebida(array $validas): string
{
    $valor = $_COOKIE['practica_bebida'] ?? '';
    if (is_string($valor) && in_array($valor, $validas, true)) {
        return $valor;
    }
    return 'Agua';
}

/**
 * Devuelve la lista de IDs de tapas favoritas guardada en la cookie (JSON).
 * Si el JSON no es una lista de IDs válidos, devuelve [].
 */
function leerFavoritas(array $tapas): array
{
    $json = $_COOKIE['practica_tapas'] ?? '[]';
    if (!is_string($json)) {
        return [];
    }
    $lista = json_decode($json, true);       // true => array asociativo/lista, no objeto
    if (!is_array($lista) || !array_is_list($lista)) {
        return [];
    }
    foreach ($lista as $id) {
        if (!is_int($id) || !array_key_exists($id, $tapas)) {
            return [];
        }
    }
    return $lista;
}
