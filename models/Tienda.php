<?php
declare(strict_types=1);

/**
 * Modelo Tienda: encapsula los datos y la lógica de negocio de la tabla `tiendas`.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Tienda
{
    /** Términos de pago permitidos (columna `terminos`, varchar(6)). */
    public const TERMINOS = ['Net 30', 'Net 60', 'Net 90'];

    private PDO $db;

    // Propiedades privadas (encapsulamiento)
    private string $id_tienda     = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad        = '';
    private string $estado        = '';
    private string $pais          = '';
    private string $cod_postal    = '';
    private string $terminos      = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTienda(): string     { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDirecc(): string       { return $this->direcc_tienda; }
    public function getCiudad(): string       { return $this->ciudad; }
    public function getEstado(): string       { return $this->estado; }
    public function getPais(): string         { return $this->pais; }
    public function getCodPostal(): string    { return $this->cod_postal; }
    public function getTerminos(): string     { return $this->terminos; }

    /** Carga las propiedades desde un arreglo (p. ej. $_POST), limpiando espacios. */
    public function fill(array $d): self
    {
        $this->id_tienda     = trim((string) ($d['id_tienda'] ?? $this->id_tienda));
        $this->nombre_tienda = trim((string) ($d['nombre_tienda'] ?? ''));
        $this->direcc_tienda = trim((string) ($d['direcc_tienda'] ?? ''));
        $this->ciudad        = trim((string) ($d['ciudad'] ?? ''));
        $this->estado        = trim((string) ($d['estado'] ?? ''));
        $this->pais          = trim((string) ($d['pais'] ?? ''));
        $this->cod_postal    = trim((string) ($d['cod_postal'] ?? ''));
        $this->terminos      = trim((string) ($d['terminos'] ?? ''));
        return $this;
    }

    /**
     * Valida los datos cargados. Devuelve un arreglo campo => mensaje (vacío si todo está bien).
     * Todas las columnas de `tiendas` son NOT NULL, por lo que todos los campos son obligatorios.
     */
    public function validar(bool $esNuevo): array
    {
        $err = [];

        if ($esNuevo) {
            if ($this->id_tienda === '') {
                $err['id_tienda'] = 'El ID de la tienda es obligatorio.';
            } elseif (mb_strlen($this->id_tienda) > 4) {
                $err['id_tienda'] = 'El ID admite máximo 4 caracteres.';
            } elseif ($this->getById($this->id_tienda) !== null) {
                $err['id_tienda'] = 'Ya existe una tienda con ese ID.';
            }
        }

        $reglas = [
            'nombre_tienda' => [$this->nombre_tienda, 40, 'El nombre de la tienda no puede estar vacío.'],
            'direcc_tienda' => [$this->direcc_tienda, 40, 'La dirección es obligatoria.'],
            'ciudad'        => [$this->ciudad,        15, 'La ciudad es obligatoria.'],
            'estado'        => [$this->estado,         2, 'El estado es obligatorio (2 caracteres).'],
            'pais'          => [$this->pais,           3, 'El país es obligatorio (3 caracteres, ej. USA).'],
            'cod_postal'    => [$this->cod_postal,     5, 'El código postal es obligatorio.'],
        ];
        foreach ($reglas as $campo => [$valor, $max, $msgVacio]) {
            if ($valor === '') {
                $err[$campo] = $msgVacio;
            } elseif (mb_strlen($valor) > $max) {
                $err[$campo] = "Admite máximo {$max} caracteres.";
            }
        }
        if (!in_array($this->terminos, self::TERMINOS, true)) {
            $err['terminos'] = 'Selecciona unos términos de pago válidos.';
        }
        return $err;
    }

    // ---------- CRUD ----------

    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $datos): bool
    {
        $this->fill($datos);
        $stmt = $this->db->prepare(
            'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id, :nombre, :dir, :ciudad, :estado, :pais, :cp, :terminos)'
        );
        return $stmt->execute($this->params());
    }

    public function update(string $id, array $datos): bool
    {
        $this->fill($datos);
        $this->id_tienda = $id; // el ID no se modifica
        $stmt = $this->db->prepare(
            'UPDATE tiendas
                SET nombre_tienda = :nombre, direcc_tienda = :dir, ciudad = :ciudad,
                    estado = :estado, pais = :pais, cod_postal = :cp, terminos = :terminos
              WHERE id_tienda = :id'
        );
        return $stmt->execute($this->params());
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** Parámetros nombrados con los valores de las propiedades privadas. */
    private function params(): array
    {
        return [
            ':id'       => $this->id_tienda,
            ':nombre'   => $this->nombre_tienda,
            ':dir'      => $this->direcc_tienda,
            ':ciudad'   => $this->ciudad,
            ':estado'   => $this->estado,
            ':pais'     => $this->pais,
            ':cp'       => $this->cod_postal,
            ':terminos' => $this->terminos,
        ];
    }
}
