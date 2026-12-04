# Ejercicio 4 · PDO y SQL

**Objetivo.** Hablar con MySQL desde PHP con PDO y escribir las cuatro consultas que se repiten siempre: `SELECT` con `ORDER BY`, `SELECT` con `WHERE` y parámetro, `INSERT` y `INNER JOIN`. Es el bloque «Consultas SQL con PDO» del repaso del Kebab, con otro tema (libros y autores).

## Preparación

1. Abre phpMyAdmin → pestaña **Importar** → elige `schema.sql`. Se crea la base `ud2_practica_libros` con las tablas `autor(id, nombre)` y `libro(id, titulo, anio, autor_id)`: 4 autores y 4 libros. Un autor no tiene ningún libro (a propósito).
2. Copia `base/` a `htdocs/ej04/` y abre `http://localhost/ej04/index.php`.
3. Si tu MySQL tiene contraseña para `root`, ajústala en `config.php`.

| Archivo | Estado |
|---|---|
| `config.php`, `funciones.php`, `index.php`, `ver.php` | Ya hechos. Léelos: muestran cómo se usa el repositorio. |
| `LibroRepositorio.php` | **Completar solo el SQL** de cada método (el PDO ya está escrito). |
| `guardar_libro.php` | **Completar**: validar y guardar. |

## Requisitos

En `LibroRepositorio.php`, sustituye el texto de `$sql` en estos métodos:

1. `listarLibros()`: columnas `id`, `titulo`, `anio` de `libro`, ordenadas por título ascendente.
2. `buscarLibro(int $id)`: `id`, `titulo`, `anio`, `autor_id` del libro con ese `id`, usando el placeholder `:id`.
3. `guardarLibro(...)`: `INSERT` en `libro` de `titulo`, `anio` y `autor_id`, en ese orden, con tres placeholders `?`.
4. `listarLibrosConAutor()`: `INNER JOIN` entre `libro` y `autor`; devuelve `l.id`, `l.titulo`, `a.nombre AS autor` y `l.anio`, ordenado por año descendente.
5. **Reto** `contarLibrosPorAutor()`: todos los autores con el número de libros de cada uno, **incluido el que tiene 0** (`LEFT JOIN` + `COUNT` + `GROUP BY`).

En `guardar_libro.php`:

1. Solo POST.
2. Leer `titulo`, `anio` y `autor_id`; rechazar lo que no sea texto.
3. `titulo`: sin espacios exteriores, no vacío, máximo 120 bytes. `anio`: entero entre 1000 y 2100. `autor_id`: entero positivo **que exista** (compruébalo con `listarAutores()`).
4. Si algo falla: «Datos de libro no válidos.» sin insertar nada. Si todo es correcto, `guardarLibro()` y redirigir a `index.php`.

## Pistas

- Sin parámetros del usuario → `$pdo->query($sql)`. Con parámetros → `prepare()` + `execute()`.
- `fetchAll()` devuelve todas las filas; `fetch()` devuelve una fila o `false` si no hay.
- Alias: `a.nombre AS autor` hace que la columna se llame `autor` en el resultado.
- `INNER JOIN` solo devuelve filas con pareja en ambas tablas. `LEFT JOIN` conserva todas las de la tabla izquierda.

## Teoría exprés: inyección SQL

```php
// MAL: el usuario controla el SQL. Si id = "1 OR 1=1" devuelve todo.
$pdo->query("SELECT * FROM libro WHERE id = $id");

// BIEN: la consulta y los datos viajan por separado.
$stmt = $pdo->prepare('SELECT * FROM libro WHERE id = :id');
$stmt->execute(['id' => $id]);
```

Nunca concatenes datos del usuario dentro del SQL. Usa siempre placeholders.

## Pruebas

| Acción | Resultado esperado |
|---|---|
| Abrir `index.php` | 4 libros en la primera tabla, ordenados por título. |
| Tabla «con autor» | 4 filas con el nombre del autor, de 1985 a 1605. |
| Clic en «Cien años de soledad» | `ver.php?id=2` muestra título y año 1967. |
| Abrir `ver.php?id=999` | «Libro no encontrado.» |
| Abrir `ver.php?id=abc` | «Identificador no válido.» |
| Guardar un libro nuevo válido | Aparece en las dos tablas. |
| Año 5 o título vacío | «Datos de libro no válidos.» y no se inserta. |
| Reto | Aparece «Autor sin libros» con total 0. |
