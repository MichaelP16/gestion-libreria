<?php
declare(strict_types=1);

/**
 * Modelo Titulo (libros): lógica de negocio de la tabla `titulos`.
 * Todas las consultas usan sentencias preparadas (PDO).
 */
class Titulo
{
    private PDO $db;

    // Propiedades privadas (encapsulamiento)
    private string $id_titulo    = '';
    private string $titulo       = '';
    private string $tipo         = '';
    private string $id_pub       = '';
    private string $precio       = '';
    private string $avance       = '';
    private string $total_ventas = '';
    private string $notas        = '';
    private string $fecha_pub    = '';
    private string $contrato     = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ---------- Getters ----------
    public function getIdTitulo(): string    { return $this->id_titulo; }
    public function getTitulo(): string      { return $this->titulo; }
    public function getTipo(): string        { return $this->tipo; }
    public function getIdPub(): string       { return $this->id_pub; }
    public function getPrecio(): string      { return $this->precio; }
    public function getAvance(): string      { return $this->avance; }
    public function getTotalVentas(): string { return $this->total_ventas; }
    public function getNotas(): string       { return $this->notas; }
    public function getFechaPub(): string    { return $this->fecha_pub; }
    public function getContrato(): string    { return $this->contrato; }

    public function fill(array $d): self
    {
        $this->id_titulo    = trim((string) ($d['id_titulo'] ?? $this->id_titulo));
        $this->titulo       = trim((string) ($d['titulo'] ?? ''));
        $this->tipo         = trim((string) ($d['tipo'] ?? ''));
        $this->id_pub       = trim((string) ($d['id_pub'] ?? ''));
        $this->precio       = trim((string) ($d['precio'] ?? ''));
        $this->avance       = trim((string) ($d['avance'] ?? ''));
        $this->total_ventas = trim((string) ($d['total_ventas'] ?? ''));
        $this->notas        = trim((string) ($d['notas'] ?? ''));
        $this->fecha_pub    = trim((string) ($d['fecha_pub'] ?? ''));
        $this->contrato     = trim((string) ($d['contrato'] ?? ''));
        return $this;
    }

    /**
     * Valida los datos cargados. Devuelve campo => mensaje (vacío si todo está bien).
     */
    public function validar(bool $esNuevo, Publicador $publicadores): array
    {
        $err = [];

        if ($esNuevo) {
            if ($this->id_titulo === '') {
                $err['id_titulo'] = 'El ID del título es obligatorio.';
            } elseif (mb_strlen($this->id_titulo) > 6) {
                $err['id_titulo'] = 'El ID admite máximo 6 caracteres.';
            } elseif ($this->getById($this->id_titulo) !== null) {
                $err['id_titulo'] = 'Ya existe un título con ese ID.';
            }
        }
        if ($this->titulo === '') {
            $err['titulo'] = 'El título no puede estar vacío.';
        } elseif (mb_strlen($this->titulo) > 60) {
            $err['titulo'] = 'El título admite máximo 60 caracteres.';
        }
        if ($this->tipo === '') {
            $err['tipo'] = 'El tipo/género es obligatorio.';
        } elseif (mb_strlen($this->tipo) > 15) {
            $err['tipo'] = 'El tipo admite máximo 15 caracteres.';
        }
        if ($this->id_pub === '' || !$publicadores->exists($this->id_pub)) {
            $err['id_pub'] = 'Selecciona una editorial válida.';
        }
        if ($this->precio !== '') {
            if (!is_numeric($this->precio)) {
                $err['precio'] = 'El precio debe ser un número.';
            } elseif ((float) $this->precio < 0) {
                $err['precio'] = 'El precio no puede ser negativo.';
            }
        }
        if ($this->avance !== '' && (!is_numeric($this->avance) || (float) $this->avance < 0)) {
            $err['avance'] = 'El avance debe ser un número no negativo.';
        }
        if ($this->total_ventas !== '' && !ctype_digit($this->total_ventas)) {
            $err['total_ventas'] = 'Las ventas deben ser un entero no negativo.';
        }
        if (mb_strlen($this->notas) > 255) {
            $err['notas'] = 'Las notas admiten máximo 255 caracteres.';
        }
        if ($this->fecha_pub === '') {
            $err['fecha_pub'] = 'La fecha de publicación es obligatoria.';
        } else {
            $f = DateTime::createFromFormat('Y-m-d', $this->fecha_pub);
            if (!$f || $f->format('Y-m-d') !== $this->fecha_pub) {
                $err['fecha_pub'] = 'La fecha no es válida (AAAA-MM-DD).';
            }
        }
        if (!in_array($this->contrato, ['0', '1'], true)) {
            $err['contrato'] = 'Indica si el título tiene contrato.';
        }
        return $err;
    }

    // ---------- CRUD ----------

    /** Listado con el nombre de la editorial (JOIN). */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              ORDER BY t.titulo'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              WHERE t.id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $datos): bool
    {
        $this->fill($datos);
        $stmt = $this->db->prepare(
            'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES (:id, :titulo, :tipo, :pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)'
        );
        return $stmt->execute($this->params());
    }

    public function update(string $id, array $datos): bool
    {
        $this->fill($datos);
        $this->id_titulo = $id; // el ID no se modifica
        $stmt = $this->db->prepare(
            'UPDATE titulos
                SET titulo = :titulo, tipo = :tipo, id_pub = :pub, precio = :precio,
                    avance = :avance, total_ventas = :ventas, notas = :notas,
                    fecha_pub = :fecha, contrato = :contrato
              WHERE id_titulo = :id'
        );
        return $stmt->execute($this->params());
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function precioPromedio(): float
    {
        $stmt = $this->db->prepare('SELECT AVG(precio) FROM titulos');
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    /** Últimos títulos publicados para el dashboard. */
    public function getRecientes(int $limite = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id_titulo, t.titulo, t.precio, p.nombre_pub
               FROM titulos t
               LEFT JOIN publicadores p ON p.id_pub = t.id_pub
              ORDER BY t.fecha_pub DESC
              LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function params(): array
    {
        $nul = static fn (string $v): ?string => $v === '' ? null : $v; // columnas que admiten NULL
        return [
            ':id'       => $this->id_titulo,
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':pub'      => $this->id_pub,
            ':precio'   => $nul($this->precio),
            ':avance'   => $nul($this->avance),
            ':ventas'   => $nul($this->total_ventas),
            ':notas'    => $this->notas,      // NOT NULL: cadena vacía si no hay notas
            ':fecha'    => $this->fecha_pub,  // NOT NULL
            ':contrato' => $this->contrato,   // NOT NULL ('0' / '1')
        ];
    }
}
