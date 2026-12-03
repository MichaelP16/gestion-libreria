<?php
declare(strict_types=1);

/**
 * Modelo Publicador (editoriales). Solo lectura: alimenta el <select> de Títulos.
 */
class Publicador
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Todas las editoriales ordenadas por nombre. */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function exists(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
