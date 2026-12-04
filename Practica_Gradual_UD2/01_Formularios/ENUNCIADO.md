# Ejercicio 1 · Formularios y validación en el servidor

**Objetivo.** Aprender cómo viajan los datos de un formulario a otra página y comprobarlos en PHP antes de usarlos. Es la base de todo lo demás: login, pedidos y preferencias empiezan igual.

## Preparación

Copia la carpeta `base/` a `htdocs/ej01/` (XAMPP) y abre `http://localhost/ej01/pedido.php`. No necesitas base de datos.

| Archivo | Estado |
|---|---|
| `funciones.php` | Ya hecho. Contiene `e()`, que escapa texto para imprimirlo de forma segura. |
| `salsas.php` | Ya hecho. Define el array `$salsas`. |
| `pedido.php` | **Completar**: el formulario. |
| `recibir.php` | **Completar**: leer y validar los datos. |

## Requisitos

1. En `pedido.php`, crea un formulario `POST` hacia `recibir.php` con:
   - `cliente`: texto.
   - `cantidad`: número.
   - `salsa`: un `select` cuyas opciones se generan con `foreach` sobre `$salsas`.
   - Un botón de enviar.
2. En `recibir.php`, por este orden:
   1. Si la petición no es POST, responder 405 con «Método no permitido.» y parar.
   2. Leer los tres campos de `$_POST` con `?? ''`. Si alguno no es texto (`is_string`), rechazar.
   3. `cliente`: quitar espacios con `trim()`; no puede estar vacío ni pasar de 60 bytes (`strlen()`).
   4. `cantidad`: debe ser un entero entre 1 y 5, ambos incluidos.
   5. `salsa`: debe ser exactamente una de las de `$salsas`.
   6. Si algo falla, mostrar «Datos de pedido no válidos.» y parar.
   7. Si todo es correcto, mostrar «Pedido de X: N unidades con salsa S.», escapando con `e()` los textos del usuario.
3. Aunque el HTML tenga `required`, **valida igualmente en PHP**: el usuario puede saltarse el HTML.

## Pistas

- Los datos de un formulario POST están en `$_POST['nombre_del_campo']`.
- `filter_var($texto, FILTER_VALIDATE_INT)` devuelve el número entero, o `false` si no lo es. Compáralo con `=== false`.
- `in_array($valor, $lista, true)`: el `true` final hace la comparación estricta.
- `exit('mensaje');` imprime el mensaje y detiene el script.

## Pruebas

| Datos | Resultado esperado |
|---|---|
| Pepe, 3, Picante | «Pedido de Pepe: 3 unidades con salsa Picante.» |
| Cliente vacío o solo espacios | «Datos de pedido no válidos.» |
| Cliente de 61 letras | «Datos de pedido no válidos.» |
| Cantidad 0, 6 o 2.5 | «Datos de pedido no válidos.» |
| Cliente `<b>Pepe</b>` | Se ve el texto literal `<b>Pepe</b>`, sin negrita (por `e()`). |
| Abrir `recibir.php` escribiendo la URL | «Método no permitido.» |

**Truco para probar la validación del servidor:** abre las herramientas de desarrollador (F12), borra el atributo `required` del input y `value` de la salsa en el HTML, y envía. Tu PHP debe rechazar lo que el navegador ya no frena.
