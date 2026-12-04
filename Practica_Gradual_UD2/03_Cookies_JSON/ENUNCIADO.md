# Ejercicio 3 · Cookies y JSON

**Objetivo.** Guardar preferencias en el navegador del usuario con cookies: un valor simple (texto) y una lista (como JSON). Es el bloque de «Preferencias: dos cookies» del repaso del Kebab, sin sesión ni base de datos.

## Preparación

Copia `base/` a `htdocs/ej03/` y abre `http://localhost/ej03/index.php`.

| Archivo | Estado |
|---|---|
| `datos.php` | Ya hecho. `$tapas` (id => nombre) y `$bebidas`. |
| `funciones.php` | `e()` hecha. **Completar** `leerBebida()` y `leerFavoritas()`. |
| `index.php` | **Completar**: mostrar la bebida y la tabla con la columna Favorita. |
| `preferencias.php` | **Completar**: formulario que recuerda lo ya guardado. |
| `guardar_preferencias.php` | **Completar**: validar y crear las cookies. |
| `borrar.php` | **Completar**: eliminar las cookies. |

## Requisitos

1. `leerBebida(array $validas): string`: devuelve la cookie `practica_bebida` si es una bebida válida; si falta o no es válida, `'Agua'`.
2. `leerFavoritas(array $tapas): array`: lee la cookie `practica_tapas`, la decodifica con `json_decode(..., true)` y devuelve la lista de IDs. Si no es una lista de enteros que existan en `$tapas`, devuelve `[]`.
3. `preferencias.php`: formulario POST hacia `guardar_preferencias.php` con:
   - un `select name="bebida"` con la bebida actual seleccionada (`selected`);
   - una casilla por tapa, `name="favoritas[]"` y `value` = ID de la tapa, marcada (`checked`) si ya es favorita.
4. `guardar_preferencias.php`:
   1. Solo POST.
   2. Validar que la bebida está en `$bebidas`, que `favoritas` es un array, que cada valor es un entero que existe en `$tapas` y que no hay duplicados. Si algo falla: «Preferencias no válidas.» sin tocar ninguna cookie.
   3. Crear `practica_bebida` (texto) y `practica_tapas` (`json_encode($ids)`, por ejemplo `[1,3]`; si no se marca ninguna, `[]`), con caducidad de 7 días, `path=/`, `httponly=true` y `samesite=Lax`.
   4. Redirigir a `index.php`.
5. `index.php`: mostrar la bebida habitual y la tabla de tapas con Favorita = Sí/No (con `foreach`, escapando con `e()`). Incluye un formulario POST «Borrar preferencias» hacia `borrar.php`.
6. `borrar.php`: solo POST; eliminar las dos cookies (caducidad pasada y el mismo `path=/`); redirigir a `index.php`.

## Pistas

- Las cookies llegan en `$_COOKIE['nombre']`. Una cookie recién creada con `setcookie()` **no aparece en `$_COOKIE` hasta la siguiente petición**; por eso después se redirige.
- `setcookie('nombre', 'valor', ['expires' => ..., 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);`
- `json_encode([1,3])` da el texto `[1,3]`. `json_decode('[1,3]', true)` da el array `[1, 3]`.
- Las casillas **sin marcar no se envían**: si no marcas ninguna, `$_POST['favoritas']` no existe (de ahí el `?? []`).
- Una cookie es texto que controla el usuario: **valida siempre lo que lees de ella**, igual que `$_POST`.

## Pruebas

| Acción | Resultado esperado |
|---|---|
| Primera visita | Bebida «Agua», todas las tapas con «No». |
| Guardar Cerveza + tapas 1 y 3 | Vuelve a `index.php`: bebida Cerveza, Tortilla y Ensaladilla con «Sí». |
| F12 → Application → Cookies | `practica_tapas` vale `[1,3]`, caduca en 7 días. |
| Volver a `preferencias.php` | La cerveza aparece seleccionada y las casillas 1 y 3 marcadas. |
| No marcar ninguna casilla y guardar | La cookie `practica_tapas` vale `[]`. |
| Editar a mano la cookie a `hola` o `[99]` | La página no falla y muestra todo «No». |
| «Borrar preferencias» | Las dos cookies desaparecen; vuelves a «Agua». |
