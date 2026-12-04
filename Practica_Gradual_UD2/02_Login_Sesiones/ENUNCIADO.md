# Ejercicio 2 · Login con sesiones

**Objetivo.** Controlar el acceso a páginas privadas: comprobar credenciales, recordar al usuario entre páginas con `$_SESSION` y cerrar la sesión correctamente. Es el bloque de «Inicio de sesión» y «Cierre de sesión» del repaso del Kebab.

## Preparación

Copia `base/` a `htdocs/ej02/` y abre `http://localhost/ej02/login.php`. Sin base de datos. Cuenta de prueba: `empleado@kebab.test` / `Kebab2026!`.

| Archivo | Estado |
|---|---|
| `usuarios.php` | Ya hecho. Array `$usuarios` con el hash de la contraseña (nunca se guarda en claro). |
| `funciones.php` | Ya hecho. `e()` y `protegerPagina()`. |
| `login.php` | **Completar**: formulario. |
| `validar_login.php` | **Completar**: comprobar credenciales y abrir sesión. |
| `panel.php`, `secreto.php` | **Completar**: páginas protegidas. |
| `logout.php` | **Completar**: cierre de sesión completo. |

## Requisitos

1. `login.php`: formulario POST hacia `validar_login.php` con `correo` (tipo email) y `clave` (tipo password).
2. `validar_login.php`:
   1. Solo POST (405 si no).
   2. `session_start()` y cargar `usuarios.php`.
   3. Leer `correo` y `clave`; rechazar lo que no sea texto.
   4. Normalizar el correo con `strtolower(trim(...))`.
   5. Buscar la cuenta en `$usuarios` y comprobar con `password_verify($clave, $hash)`.
   6. Si falla: mostrar «Datos de acceso incorrectos.» y un enlace normal a `login.php`.
   7. Si acierta: `session_regenerate_id(true)`, guardar `correo` y `nombre` en `$_SESSION['usuario']` y redirigir a `panel.php`.
3. `panel.php` y `secreto.php`: llamar a `protegerPagina()` antes de nada. El panel muestra el nombre del usuario, **cuántas veces ha visitado el panel en esta sesión** (guárdalo en `$_SESSION['visitas']`), un enlace a `secreto.php` y un formulario POST con botón «Cerrar sesión».
4. `logout.php`: solo POST; vaciar `$_SESSION`; borrar la cookie de sesión con sus parámetros originales; `session_destroy()`; redirigir a `login.php`.

## Pistas

- `$_SESSION` es un array que PHP conserva entre peticiones del mismo usuario. Siempre hay que llamar antes a `session_start()`.
- `$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;` suma 1 aunque aún no exista.
- Tras `header('Location: ...')` escribe siempre `exit;`.
- Borrar una cookie = enviarla con fecha de caducidad en el pasado (`time() - 3600`).

## Pruebas

| Acción | Resultado esperado |
|---|---|
| Abrir `panel.php` sin haber entrado | Te redirige a `login.php`. |
| Contraseña incorrecta | «Datos de acceso incorrectos.» |
| Correo con mayúsculas y espacios (` EMPLEADO@Kebab.test `) y clave correcta | Entra (por el `strtolower(trim())`). |
| Entrar y recargar el panel 3 veces | El contador sube: 1, 2, 3. |
| Cerrar sesión y pulsar «Atrás» o abrir `panel.php` | Vuelve a `login.php`. |
| Abrir `logout.php` escribiendo la URL | «Método no permitido.» |
