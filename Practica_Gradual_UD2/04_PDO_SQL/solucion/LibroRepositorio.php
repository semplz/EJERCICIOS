<?php
declare(strict_types=1);

class LibroRepositorio
{
    public function __construct(private PDO $pdo) {}

    /** Ya hecho: lo usa el desplegable del formulario. */
    public function listarAutores(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM autor ORDER BY nombre')->fetchAll();
    }

    /** SQL 1: SELECT simple con ORDER BY (sin parámetros -> query()). */
    public function listarLibros(): array
    {
        $sql = 'SELECT id, titulo, anio
                FROM libro
                ORDER BY titulo ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** SQL 2: SELECT con WHERE y placeholder con nombre (con parámetros -> prepare + execute). */
    public function buscarLibro(int $id): ?array
    {
        $sql = 'SELECT id, titulo, anio, autor_id
                FROM libro
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $libro = $stmt->fetch();                 // false si no hay ninguna fila
        return $libro === false ? null : $libro;
    }

    /** SQL 3: INSERT con placeholders ? (el orden coincide con el de execute()). */
    public function guardarLibro(string $titulo, int $anio, int $autorId): void
    {
        $sql = 'INSERT INTO libro (titulo, anio, autor_id)
                VALUES (?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$titulo, $anio, $autorId]);
    }

    /** SQL 4: INNER JOIN entre libro y autor. */
    public function listarLibrosConAutor(): array
    {
        $sql = 'SELECT l.id, l.titulo, a.nombre AS autor, l.anio
                FROM libro l
                INNER JOIN autor a ON l.autor_id = a.id
                ORDER BY l.anio DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** RETO: LEFT JOIN + GROUP BY. Todos los autores, incluso los que no tienen libros (total = 0). */
    public function contarLibrosPorAutor(): array
    {
        $sql = 'SELECT a.id, a.nombre, COUNT(l.id) AS total
                FROM autor a
                LEFT JOIN libro l ON l.autor_id = a.id
                GROUP BY a.id, a.nombre
                ORDER BY a.nombre';
        return $this->pdo->query($sql)->fetchAll();
    }
}
