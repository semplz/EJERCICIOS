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

    public function listarLibros(): array
    {
        // COMPLETAR SOLO SQL 1: id, titulo y anio de todos los libros, ordenados por titulo ascendente.
        $sql = 'SELECT 1 WHERE 1 = 0';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarLibro(int $id): ?array
    {
        // COMPLETAR SOLO SQL 2: id, titulo, anio y autor_id del libro con ese id.
        // Debe usarse el placeholder :id.
        $sql = 'SELECT 1 WHERE 1 = 0';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $libro = $stmt->fetch();
        return $libro === false ? null : $libro;
    }

    public function guardarLibro(string $titulo, int $anio, int $autorId): void
    {
        // COMPLETAR SOLO SQL 3: INSERT en libro de titulo, anio y autor_id (en ese orden),
        // con tres placeholders ?.
        $sql = 'SELECT 1 WHERE 1 = 0';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$titulo, $anio, $autorId]);
    }

    public function listarLibrosConAutor(): array
    {
        // COMPLETAR SOLO SQL 4: l.id, l.titulo, a.nombre AS autor y l.anio.
        // INNER JOIN entre libro y autor; ordenar por l.anio descendente.
        $sql = 'SELECT 1 WHERE 1 = 0';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function contarLibrosPorAutor(): array
    {
        // RETO: a.id, a.nombre y COUNT(l.id) AS total de TODOS los autores, incluso
        // los que no tienen libros. Pista: LEFT JOIN + GROUP BY.
        $sql = 'SELECT 1 WHERE 1 = 0';
        return $this->pdo->query($sql)->fetchAll();
    }
}
